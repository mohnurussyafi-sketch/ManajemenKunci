<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\MaterialKunci; 
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB; 

class PesananController extends Controller
{
    /**
     * Proses pembayaran dari sisi user (Mendukung QRIS)
     * CATATAN: Method ini sekarang menjadi cadangan karena fungsi utamanya 
     * sudah ditangani langsung secara aman lewat rute Closure di web.php
     */
    public function bayar(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required|in:Transfer Bank,Tunai di Toko,QRIS,qris'
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $metode_input = $request->metode_pembayaran;
        
        if (strtolower($metode_input) == 'qris') {
            $metode_db = 'QRIS';
            $status_pembayaran = 'Menunggu Pembayaran';
        } elseif (strtolower($metode_input) == 'transfer bank') {
            $metode_db = 'Transfer Bank';
            $status_pembayaran = 'Menunggu Konfirmasi';
        } else {
            $metode_db = 'Tunai di Toko';
            $status_pembayaran = 'Bayar di Toko';
        }

        $pesanan->update([
            'metode_pembayaran' => $metode_db,
            'status_pembayaran' => $status_pembayaran
        ]);

        return redirect()->back()->with('success', 'Metode pembayaran berhasil dipilih! Silakan lakukan penyelesaian.');
    }

    /**
     * Memproses file upload bukti transfer QRIS dari pelanggan
     * CATATAN: Method ini sekarang menjadi cadangan karena fungsi utamanya 
     * sudah ditangani langsung secara aman lewat rute Closure di web.php
     */
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        if ($request->hasFile('bukti_pembayaran')) {
            if ($pesanan->bukti_pembayaran && file_exists(public_path('storage/bukti_transfer/' . $pesanan->bukti_pembayaran))) {
                unlink(public_path('storage/bukti_transfer/' . $pesanan->bukti_pembayaran));
            }

            $file = $request->file('bukti_pembayaran');
            $nama_file = 'bukti_' . $pesanan->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/bukti_transfer'), $nama_file);

            $pesanan->update(['bukti_pembayaran' => $nama_file]);
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil dikirim! Menunggu konfirmasi admin.');
    }

    /**
     * FIX UTAMA: Proses Pelayanan Admin & Pengurangan Stok Real-time
     */
    public function prosesPelayananAdmin(Request $request, $id)
    {
        if (auth()->user()->role !== 'admin') abort(403);

        // Validasi input disesuaikan dengan tabel material_kuncis bawaan sistem
        $request->validate([
            'bahan_id'   => 'required|array',
            'bahan_id.*' => 'exists:material_kuncis,id', 
            'jumlah'     => 'required|array',
            'jumlah.*'   => 'integer|min:1',
        ]);

        $pesanan = Pesanan::findOrFail($id);

        DB::beginTransaction();

        try {
            // 1. Perbarui status pesanan menjadi selesai & lunas sesuai sistem utama Anda
            $pesanan->update([
                'status' => 'selesai',
                'status_pembayaran' => 'Lunas'
            ]);

            // 2. Lakukan pengurangan stok material kunci yang dipakai
            foreach ($request->bahan_id as $index => $bahanId) {
                $jumlahDibutuhkan = $request->jumlah[$index];
                $material = MaterialKunci::findOrFail($bahanId);

                // Cek ketersediaan stok fisik di database
                if ($material->stok < $jumlahDibutuhkan) {
                    DB::rollBack();
                    // PERBAIKAN rute redirect kembali ke halaman antrian admin yang tepat
                    return redirect()->route('admin.pesanan.index')->with('error', "Stok material '{$material->nama_bahan}' tidak mencukupi! Sisa stok gudang saat ini: {$material->stok} {$material->satuan}");
                }

                // Kurangi stok menggunakan fungsi decrement bawaan Laravel
                $material->decrement('stok', $jumlahDibutuhkan);
            }

            DB::commit();
            return redirect()->route('admin.pesanan.index')->with('success', 'Pekerjaan dinyatakan selesai, terverifikasi lunas, dan stok bahan otomatis dikurangi!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.pesanan.index')->with('error', 'Gagal memproses pelayanan: ' . $e->getMessage());
        }
    }
}