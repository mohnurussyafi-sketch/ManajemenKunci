<?

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pesanan;

class PesananAdminController extends Controller
{
    // Menentukan nominal harga untuk pelanggan
    public function tentukanNominal(Request $request, $id)
    {
        $request->validate([
            'nominal_pembayaran' => 'required|numeric|min:0'
        ]);

        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update([
            'nominal_pembayaran' => $request->nominal_pembayaran,
            'status_pembayaran' => 'Menunggu Pembayaran'
        ]);

        return redirect()->back()->with('success', 'Nominal tagihan berhasil dikirim ke pelanggan!');
    }

    // Konfirmasi bahwa uang sudah diterima (Lunas)
    public function konfirmasiLunas($id)
    {
        $pesanan = Pesanan::findOrFail($id);
        $pesanan->update(['status_pembayaran' => 'Lunas']);

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui menjadi Lunas!');
    }
}