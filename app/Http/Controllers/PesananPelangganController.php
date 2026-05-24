<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use Illuminate\Support\Facades\Auth;

class PesananPelangganController extends Controller
{
    /**
     * Menampilkan riwayat dan status pesanan khusus milik user yang sedang login
     */
    public function index()
    {
        // Menyaring data pesanan agar hanya menampilkan milik akun yang login
        $user_pesanan = Pesanan::where('user_id', Auth::id())
                               ->orderBy('created_at', 'desc')
                               ->get();

        // PERBAIKAN: Nama view disamakan dengan routes/web.php Anda ('pesanan_saya')
        return view('pesanan_saya', compact('user_pesanan'));
    }

    /**
     * Memproses pemilihan metode pembayaran dari sisi pelanggan
     */
    public function pilihMetodePembayaran(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required|in:Transfer Bank,Tunai di Toko,qris,QRIS'
        ]);

        // Memastikan pelanggan hanya bisa mengubah pesanannya sendiri
        $pesanan = Pesanan::where('user_id', Auth::id())->findOrFail($id);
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
     * Memproses upload file bukti transfer / QRIS dari sisi pelanggan
     */
    public function uploadBuktiPelanggan(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Proteksi: pastikan order yang diupload benar-benar milik user yang login
        $pesanan = Pesanan::where('user_id', Auth::id())->findOrFail($id);

        if ($request->hasFile('bukti_pembayaran')) {
            // Hapus file lama jika ada di direktori public
            if ($pesanan->bukti_pembayaran && file_exists(public_path('storage/bukti_transfer/' . $pesanan->bukti_pembayaran))) {
                unlink(public_path('storage/bukti_transfer/' . $pesanan->bukti_pembayaran));
            }

            $file = $request->file('bukti_pembayaran');
            $nama_file = 'bukti_' . $pesanan->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/bukti_transfer'), $nama_file);

            $pesanan->bukti_pembayaran = $nama_file;
            $pesanan->save();
        }

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil dikirim! Menunggu konfirmasi admin.');
    }
}