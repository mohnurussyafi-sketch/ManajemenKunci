<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; // Pastikan Model Order sudah dibuat
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Mendapatkan data user yang sedang login
        $user = Auth::user();

        // Mengambil data pesanan aktif dari database
        $activeOrder = Order::where('user_id', $user->id)
                            ->where('status', '!=', 'Selesai')
                            ->first();

        // Mengirim data ke view dashboard
        return view('dashboard', compact('user', 'activeOrder'));
    }
}