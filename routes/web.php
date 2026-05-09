<?php

use Illuminate\Support\Facades\Route;
use App\Models\Pesanan;
use App\Models\Berita; 
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Manajemen Kunci Sumekar
|--------------------------------------------------------------------------
*/

// --- 1. HALAMAN UMUM & BERITA ---
Route::get('/', function () {
    $berita_terbaru = Berita::latest()->take(3)->get();
    return view('home', compact('berita_terbaru')); 
})->name('home');

Route::get('/info', function () { return view('info'); })->name('info');

// Diubah: Mengarah ke file baru tentang_kami.blade.php
Route::get('/tentang-kami', function () { 
    return view('tentang_kami'); 
})->name('tentang.kami');

Route::get('/berita', function () {
    $semua_berita = Berita::latest()->get();
    return view('berita_index', compact('semua_berita')); 
})->name('berita');

Route::get('/berita/{id}', function ($id) {
    $berita = Berita::findOrFail($id);
    return view('berita_detail', compact('berita'));
})->name('berita.detail');


// --- 2. SISTEM AUTENTIKASI ---
Route::get('/login', function () {
    if (Auth::check()) {
        return auth()->user()->role === 'admin' ? redirect()->route('admin.dashboard') : redirect()->route('home');
    }
    return view('auth.login'); 
})->name('login');

Route::post('/login', function (Request $request) {
    $request->validate(['username' => 'required', 'password' => 'required']);
    $loginField = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
    
    if (Auth::attempt([$loginField => $request->username, 'password' => $request->password], $request->remember)) {
        $request->session()->regenerate();
        // Menggunakan intended agar user kembali ke halaman /pesan jika sebelumnya mencoba memesan
        return auth()->user()->role === 'admin' ? redirect()->intended(route('admin.dashboard')) : redirect()->intended(route('home'));
    }
    return back()->withErrors(['username' => 'Login gagal, periksa kembali akun Anda.'])->onlyInput('username');
});

Route::get('/register', function () {
    if (Auth::check()) return redirect()->route('home');
    return view('auth.register');
})->name('register');

Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required|string|max:255',
        'username' => 'required|string|max:255|unique:users',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:8|confirmed',
    ]);

    $user = User::create([
        'name' => $request->name,
        'username' => $request->username,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'mahasiswa', // Nanti tampil sebagai 'Pelanggan' di UI sesuai permintaanmu
    ]);

    Auth::login($user);
    return redirect()->route('home')->with('success', 'Akun berhasil dibuat!');
})->name('register.simpan');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');


// --- 3. AREA TERPROTEKSI (WAJIB LOGIN) ---
Route::middleware(['auth'])->group(function () {
    
    // Pemesanan sekarang WAJIB LOGIN agar user_id selalu terisi
    Route::get('/pesan', function () {
        return view('pesan'); 
    })->name('pesan');

    Route::post('/pesan/kirim', function (Request $request) {
        $request->validate([
            'nama' => 'required',
            'alamat' => 'required',
        ]);

        Pesanan::create([
            'user_id' => Auth::id(), // Pasti ada ID karena sudah lewat middleware auth
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'status' => 'pending',
        ]);
        
        return redirect()->route('pesanan.user')->with('success', 'Pesanan Anda berhasil dikirim!');
    })->name('pesan.kirim');

    // Melihat Riwayat Pesanan Sendiri
    Route::get('/pesanan-saya', function () {
        $user_pesanan = Pesanan::where('user_id', auth()->id())->latest()->get();
        return view('pesanan_saya', compact('user_pesanan'));
    })->name('pesanan.user');


    // --- 4. AREA KHUSUS ADMIN ---
    Route::prefix('admin')->middleware(['can:admin-access'])->group(function () {
        // Tips: Untuk keamanan lebih baik, gunakan middleware custom atau gate untuk cek role admin
        
        Route::get('/dashboard', function () {
            if (auth()->user()->role !== 'admin') abort(403);
            $all_pesanan = Pesanan::latest()->get();
            $all_berita = Berita::latest()->get();
            return view('admin.dashboard', compact('all_pesanan', 'all_berita'));
        })->name('admin.dashboard');

        Route::post('/berita/simpan', function (Request $request) {
            if (auth()->user()->role !== 'admin') abort(403);
            $request->validate([
                'judul' => 'required', 'isi' => 'required',
                'foto' => 'nullable|image|max:2048',
            ]);
            $nama_file = null;
            if ($request->hasFile('foto')) {
                $file = $request->file('foto');
                $nama_file = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/berita'), $nama_file);
            }
            Berita::create(['judul' => $request->judul, 'isi' => $request->isi, 'foto' => $nama_file]);
            return back()->with('success', 'Berita berhasil diterbitkan!');
        })->name('admin.berita.simpan');

        Route::delete('/berita/{id}', function ($id) {
            if (auth()->user()->role !== 'admin') abort(403);
            $berita = Berita::findOrFail($id);
            if ($berita->foto) File::delete(public_path('uploads/berita/' . $berita->foto));
            $berita->delete();
            return back()->with('success', 'Berita dihapus!');
        })->name('admin.berita.hapus');

        Route::patch('/pesanan/{id}/{status}', function ($id, $status) {
            if (auth()->user()->role !== 'admin') abort(403);
            Pesanan::findOrFail($id)->update(['status' => $status]);
            return back()->with('success', 'Status pesanan diperbarui!');
        })->name('admin.pesanan.update');
    });
});