<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\MaterialKunci; 
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; 
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PesananController extends Controller
{
    /**
     * TAMPILAN 1: Menampilkan Halaman Antrean Admin (Pesanan Masuk / Aktif)
     */
    public function index(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        // Menampilkan antrean pesanan aktif yang belum selesai
        $pesanan = Pesanan::whereNotIn('status', ['selesai', 'ditolak'])->latest()->get();
        
        // Ambil semua material kunci yang tersedia untuk pilihan bahan di modal view
        $stok_bahan = MaterialKunci::where('stok', '>', 0)->get();

        return view('admin.pesanan_index', compact('pesanan', 'stok_bahan'));
    }

    /**
     * TAMPILAN 2: Menampilkan Halaman Laporan Ringkasan Keuangan Bulanan
     */
    public function laporanIndex(Request $request)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $bulanDipilih = $request->get('bulan', Carbon::now()->month);
        $tahunDipilih = $request->get('tahun', Carbon::now()->year);

        // 1. Data Pesanan Selesai Bulan Ini
        $pesanan = Pesanan::whereMonth('created_at', $bulanDipilih)
                        ->whereYear('created_at', $tahunDipilih)
                        ->where('status_pembayaran', 'Lunas')
                        ->latest()
                        ->get();

        $totalPendapatan = $pesanan->sum('nominal_pembayaran');

        // 2. Total Pengeluaran Bahan (Memastikan hanya dari pesanan yang sukses/selesai)
        $totalPengeluaran = DB::table('pesanan_bahan')
                            ->join('pesanans', 'pesanan_bahan.pesanan_id', '=', 'pesanans.id')
                            ->where('pesanans.status', 'selesai')
                            ->whereMonth('pesanan_bahan.created_at', $bulanDipilih)
                            ->whereYear('pesanan_bahan.created_at', $tahunDipilih)
                            ->select(DB::raw('SUM(pesanan_bahan.jumlah * pesanan_bahan.harga_beli_saat_ini) as total'))
                            ->first()->total ?? 0;

        // 3. Ambil data pendapatan harian untuk grafik chart
        $pendapatanHarianRaw = Pesanan::whereMonth('created_at', $bulanDipilih)
                                    ->whereYear('created_at', $tahunDipilih)
                                    ->where('status_pembayaran', 'Lunas')
                                    ->select(
                                        DB::raw('DAY(created_at) as hari'),
                                        DB::raw('SUM(nominal_pembayaran) as total')
                                    )
                                    ->groupBy(DB::raw('DAY(created_at)'))
                                    ->pluck('total', 'hari')
                                    ->toArray();

        // Mapping agar semua tanggal dalam bulan tersebut terisi (jika tidak ada transaksi isi 0)
        $jumlahHari = Carbon::createFromDate($tahunDipilih, $bulanDipilih)->daysInMonth;
        $chartLabels = [];
        $chartData = [];

        for ($i = 1; $i <= $jumlahHari; $i++) {
            $chartLabels[] = "Tgl " . $i;
            $chartData[] = $pendapatanHarianRaw[$i] ?? 0;
        }

        $daftarBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return view('admin.laporan_index', compact(
            'pesanan', 'totalPendapatan', 'totalPengeluaran', 
            'bulanDipilih', 'tahunDipilih', 'daftarBulan',
            'chartLabels', 'chartData'
        ));
    }

    /**
     * PROSES AKSI: Proses Pelayanan Admin, Pengurangan Stok, dan Catat Riwayat Pengeluaran
     */
    public function prosesPelayananAdmin(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'bahan_id'   => 'required|array',
            'bahan_id.*' => 'exists:material_kuncis,id', 
            'jumlah'     => 'required|array',
            'jumlah.*'   => 'integer|min:1',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        // Validasi ketersediaan tagihan sebelum diselesaikan
        if (!$pesanan->nominal_pembayaran) {
            return redirect()->route('admin.pesanan.index')->with('error', 'Gagal! Tentukan nominal harga pesanan terlebih dahulu sebelum menyelesaikannya.');
        }

        DB::beginTransaction();

        try {
            // 1. Perbarui status pesanan menjadi selesai & lunas
            $pesanan->update([
                'status' => 'selesai',
                'status_pembayaran' => 'Lunas'
            ]);

            // 2. Lakukan perulangan untuk bahan material kunci yang digunakan
            foreach ($request->bahan_id as $index => $bahanId) {
                $jumlahDibutuhkan = $request->jumlah[$index];
                $material = MaterialKunci::findOrFail($bahanId);

                // Cek ketersediaan stok fisik di database
                if ($material->stok < $jumlahDibutuhkan) {
                    DB::rollBack();
                    return redirect()->route('admin.pesanan.index')->with('error', "Stok material '{$material->nama_bahan}' tidak mencukupi! Sisa stok: {$material->stok}");
                }

                // A. Kurangi stok bahan asli di gudang
                $material->decrement('stok', $jumlahDibutuhkan);

                // B. Catat histori pengeluaran bahan ke tabel pivot relasi
                $pesanan->bahanTerpakai()->attach($bahanId, [
                    'jumlah' => $jumlahDibutuhkan,
                    'harga_beli_saat_ini' => $material->harga_modal ?? 0
                ]);
            }

            DB::commit();
            return redirect()->route('admin.pesanan.index')->with('success', 'Pekerjaan selesai, pembayaran tersimpan, dan pengeluaran bahan berhasil dibukukan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.pesanan.index')->with('error', 'Gagal memproses pelayanan: ' . $e->getMessage());
        }
    }

    /**
     * Update Nominal Pembayaran (Oleh Admin)
     */
    public function updateNominal(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        $request->validate([
            'nominal_pembayaran' => 'required|numeric|min:0'
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update([
            'nominal_pembayaran' => $request->nominal_pembayaran
        ]);

        return redirect()->route('admin.pesanan.index')->with('success', 'Nominal tagihan pesanan berhasil diperbarui!');
    }

    /**
     * Proses pilihan metode pembayaran dari sisi Pelanggan
     */
    public function bayar(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required|string'
        ]);

        // Proteksi: Pastikan pesanan ini memang milik user yang sedang login
        $pesanan = Pesanan::where('user_id', Auth::id())->findOrFail($id);
        $metode_input = strtolower($request->metode_pembayaran);
        
        if ($metode_input === 'qris') {
            $metode_db = 'QRIS';
            $status_pembayaran = 'Menunggu Pembayaran';
        } elseif ($metode_input === 'transfer bank') {
            $metode_db = 'Transfer Bank';
            $status_pembayaran = 'Menunggu Pembayaran'; 
        } else {
            $metode_db = 'Tunai di Toko';
            $status_pembayaran = 'Bayar di Toko';
        }

        $pesanan->update([
            'metode_pembayaran' => $metode_db,
            'status_pembayaran' => $status_pembayaran
        ]);

        // PERBAIKAN: Dikunci langsung ke route pesanan_saya agar tidak merusak session redirect halaman Admin
        return redirect()->route('pesanan_saya')->with('success', 'Metode pembayaran berhasil dipilih! Silakan lakukan penyelesaian.');
    }

    /**
     * Memproses file upload bukti transfer QRIS / Bank dari pelanggan
     */
    public function upload_bukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        if ($request->hasFile('bukti_pembayaran')) {
            // Ambil file bukti
            $file = $request->file('bukti_pembayaran');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            
            // Pindahkan ke folder public/images
            $file->move(public_path('images'), $nama_file);

            // Update database pelanggan
            $pesanan->bukti_pembayaran = $nama_file;
            
            // PASTIKAN status_pembayaran berubah menjadi teks yang sinkron dengan badge Anda
            $pesanan->status_pembayaran = 'Menunggu Verifikasi'; 
            $pesanan->save();

            // KUNCI AMAN: Redirect langsung ditembak ke nama route halaman pesanan pelanggan
            return redirect()->route('pesanan_saya')->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi admin.');
        }

        return redirect()->route('pesanan_saya')->with('error', 'Gagal mengunggah bukti pembayaran.');
    }
}