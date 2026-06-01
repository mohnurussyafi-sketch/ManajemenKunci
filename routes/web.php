<?php

use Illuminate\Support\Facades\Route;
use App\Models\{Pesanan, Berita, User, MaterialKunci};
use Illuminate\Support\Facades\{Auth, File, Hash, Artisan};
use Illuminate\Http\Request;
use App\Http\Controllers\PesananController; 

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Manajemen Kunci Sumekar
|--------------------------------------------------------------------------
*/

// Bantuan Pembersih Cache Otomatis Jika Terjadi Kendala Sesi Browser
Route::get('/clear-cache', function() {
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    return "Semua cache rute, view, dan konfigurasi berhasil dibersihkan! Silakan muat ulang halaman riwayat.";
});

// ==========================================
// 1. HALAMAN UMUM & KONTEN EDUKASI (BERITA)
// ==========================================
Route::get('/', function () {
    $berita_terbaru = Berita::latest()->take(3)->get();
    return view('home', compact('berita_terbaru')); 
})->name('home');

Route::view('/info', 'info')->name('info');
Route::view('/tentang-kami', 'tentang_kami')->name('tentang.kami');

Route::get('/berita', function () {
    $semua_berita = Berita::latest()->get();
    return view('berita_index', compact('semua_berita')); 
})->name('berita');

Route::get('/berita/{id}', function ($id) {
    $berita = Berita::findOrFail($id);
    return view('berita_detail', compact('berita'));
})->name('berita.detail');


// ==========================================
// 2. SISTEM AUTENTIKASI (LOGIN & REGISTER)
// ==========================================
Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::view('/register', 'auth.register')->name('register');

    Route::post('/login', function (Request $request) {
        $request->validate(['username' => 'required', 'password' => 'required']);
        $field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        
        if (Auth::attempt([$field => $request->username, 'password' => $request->password], $request->remember)) {
            $request->session()->regenerate();
            return auth()->user()->role === 'admin' ? redirect()->intended('/admin/dashboard') : redirect()->intended('/');
        }
        return back()->withErrors(['username' => 'Kredensial tidak ditemukan.'])->onlyInput('username');
    })->name('login.proses');

    Route::post('/register', function (Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'pelanggan', 
        ]);

        Auth::login($user);
        return redirect('/');
    })->name('register.simpan');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');


// ==========================================
// 3. AREA TERPROTEKSI (PELANGGAN)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Form Kirim Pesanan Jasa Kunci
    Route::view('/pesan', 'pesan')->name('pesan');
    Route::post('/pesan/kirim', function (Request $request) {
        $request->validate([
            'nama' => 'required',
            'tipe_kunci' => 'required',
            'keluhan' => 'required',
            'alamat' => 'required',
            'wa' => 'required',
        ]);

        Pesanan::create([
            'user_id' => Auth::id(),
            'nama' => $request->nama,
            'tipe_kunci' => $request->tipe_kunci,
            'keluhan' => $request->keluhan,
            'alamat' => $request->alamat,
            'latitude' => $request->latitude,   
            'longitude' => $request->longitude, 
            'wa' => '62' . ltrim($request->wa, '0'), 
            'status' => 'pending',
        ]);
        
        return redirect()->route('pesanan.user')->with('success', 'Pesanan Anda berhasil dikirim!');
    })->name('pesan.kirim');

    Route::get('/pesanan-saya', function () {
        $user_pesanan = Pesanan::where('user_id', Auth::id())->latest()->get();
        return view('pesanan_saya', compact('user_pesanan'));
    })->name('pesanan.user');

    Route::post('/pesanan/{id}/upload-bukti', function (Request $request, $id) {
        $request->validate([
            'bukti_pembayaran' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $pesanan = Pesanan::where('user_id', Auth::id())->findOrFail($id);

        if ($request->hasFile('bukti_pembayaran')) {
            if ($pesanan->bukti_pembayaran && file_exists(public_path('storage/bukti_transfer/' . $pesanan->bukti_pembayaran))) {
                unlink(public_path('storage/bukti_transfer/' . $pesanan->bukti_pembayaran));
            }

            $file = $request->file('bukti_pembayaran');
            $nama_file = 'bukti_' . $pesanan->id . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('storage/bukti_transfer'), $nama_file);

            $pesanan->update([
                'bukti_pembayaran' => $nama_file,
                'status_pembayaran' => 'Menunggu Konfirmasi'
            ]);
        }

        return redirect()->route('pesanan.user')->with('success', 'Bukti pembayaran berhasil dikirim! Menunggu konfirmasi admin.');
    })->name('pesanan.upload_bukti');

    Route::post('/pesanan/{id}/respon-harga', function (Request $request, $id) {
        $request->validate([
            'aksi' => 'required|in:setuju,tolak'
        ]);

        $pesanan = Pesanan::where('user_id', Auth::id())->findOrFail($id);

        if ($request->aksi === 'setuju') {
            $pesanan->update([
                'status' => 'diterima', 
                'status_pembayaran' => 'Menunggu Pembayaran'
            ]);
            return redirect()->route('pesanan.user')->with('success', 'Harga disetujui! Silakan pilih metode pembayaran atau tunggu teknisi pengerjaan.');
        } else {
            $pesanan->update([
                'status' => 'ditolak',
                'status_pembayaran' => 'Dibatalkan Pelanggan'
            ]);
            return redirect()->route('pesanan.user')->with('error', 'Pesanan berhasil dibatalkan.');
        }
    })->name('pesanan.respon_harga');

    Route::match(['get', 'post'], '/pesanan/{id}/bayar', function (Request $request, $id) {
        $pesanan = Pesanan::where('user_id', Auth::id())->findOrFail($id);
        
        if ($request->isMethod('get')) {
            $metode = $request->query('metode_pembayaran');
            if (in_array(strtolower($metode), ['transfer bank', 'tunai di toko', 'qris'])) {
                
                $metode_db = strtolower($metode) == 'qris' ? 'QRIS' : (strtolower($metode) == 'transfer bank' ? 'Transfer Bank' : 'Tunai di Toko');
                $status_pembayaran = strtolower($metode) == 'qris' ? 'Menunggu Pembayaran' : (strtolower($metode) == 'transfer bank' ? 'Menunggu Konfirmasi' : 'Bayar di Toko');

                $pesanan->update([
                    'metode_pembayaran' => $metode_db,
                    'status_pembayaran' => $status_pembayaran
                ]);
                return redirect()->route('pesanan.user')->with('success', 'Metode pembayaran berhasil diperbarui!');
            }
            return redirect()->route('pesanan.user')->with('error', 'Silakan tentukan metode pembayaran.');
        }

        $request->validate(['metode_pembayaran' => 'required|in:Transfer Bank,Tunai di Toko,QRIS,qris']);
        $metode_input = $request->metode_pembayaran;
        
        $metode_db = strtolower($metode_input) == 'qris' ? 'QRIS' : (strtolower($metode_input) == 'transfer bank' ? 'Transfer Bank' : 'Tunai di Toko');
        $status_pembayaran = strtolower($metode_input) == 'qris' ? 'Menunggu Pembayaran' : (strtolower($metode_input) == 'transfer bank' ? 'Menunggu Konfirmasi' : 'Bayar di Toko');

        $pesanan->update([
            'metode_pembayaran' => $metode_db,
            'status_pembayaran' => $status_pembayaran
        ]);

        return redirect()->route('pesanan.user')->with('success', 'Metode pembayaran berhasil dipilih!');
    })->name('pesanan.bayar'); 
});


// ==========================================
// 4. AREA KHUSUS ADMIN (MANAJEMEN & LOGISTIK)
// ==========================================
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    Route::get('/', function() {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        return redirect()->route('admin.dashboard');
    });

    // --- A. DASHBOARD UTAMA ADMIN ---
    Route::get('/dashboard', function () {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        $pesanan_terbaru = Pesanan::whereIn('status', ['pending', 'diterima', 'menunggu_persetujuan'])->latest()->get();
        $total_order_hari_ini = Pesanan::whereDate('created_at', today())->count();
        
        $total_pendapatan = Pesanan::whereIn('status', ['diterima', 'selesai'])
                                    ->whereNotNull('nominal_pembayaran')
                                    ->sum('nominal_pembayaran');
        
        $pendapatan_format = 'Rp ' . number_format($total_pendapatan, 0, ',', '.');
        $stok_menipis = MaterialKunci::where('stok', '<', 10)->count();
        $total_pelanggan = User::where('role', 'pelanggan')->count();
        $all_berita = Berita::latest()->get();

        return view('admin.dashboard', compact(
            'pesanan_terbaru', 'all_berita', 'total_order_hari_ini', 
            'pendapatan_format', 'stok_menipis', 'total_pelanggan'
        ));
    })->name('admin.dashboard');

    // --- B. MANAJEMEN ANTRIAN PESANAN MASUK ---
    Route::get('/pesanan', function () {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        $pesanan = Pesanan::whereNotIn('status', ['selesai', 'ditolak'])->latest()->get();
        $stok_bahan = MaterialKunci::where('stok', '>', 0)->get();
        return view('admin.pesanan_index', compact('pesanan', 'stok_bahan'));
    })->name('admin.pesanan.index');

    // --- C. RIWAYAT TRANSAKSI ---
    Route::get('/riwayat', function () {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        $riwayat = Pesanan::where('status', 'selesai')->orWhere('status_pembayaran', 'Lunas')->latest()->get();
        return view('admin.riwayat_index', compact('riwayat'));
    })->name('admin.riwayat.index');

    // --- LAPORAN INDEX ---
    Route::get('/laporan', [PesananController::class, 'laporanIndex'])->name('admin.laporan.index');

    // --- D. LOGISTIK & STOK MATERIAL KUNCI ---
    Route::get('/stok-material', function () {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        $materials = MaterialKunci::latest()->get();
        return view('admin.stok_index', compact('materials'));
    })->name('admin.stok.index');

    Route::post('/stok-material/simpan', function (Request $request) {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'stok' => 'required|numeric|min:0',
            'satuan' => 'required|string',
            'harga_modal' => 'nullable|numeric|min:0'
        ]);
        MaterialKunci::create($request->all());
        return back()->with('success', 'Bahan material baru berhasil ditambahkan!');
    })->name('admin.stok.simpan');

    Route::put('/stok-material/{id}/update', function (Request $request, $id) {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        $request->validate([
            'nama_bahan' => 'required|string|max:255',
            'stok' => 'required|numeric|min:0',
            'satuan' => 'required|string',
            'harga_modal' => 'nullable|numeric|min:0'
        ]);
        $material = MaterialKunci::findOrFail($id);
        $material->update($request->all());
        return back()->with('success', 'Data material berhasil diperbarui!');
    })->name('admin.stok.update');

    Route::delete('/stok-material/{id}/hapus', function ($id) {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        MaterialKunci::findOrFail($id)->delete();
        return back()->with('success', 'Material berhasil dihapus dari stok.');
    })->name('admin.stok.hapus');

    // --- E. KATEGORI BENGKEL ---
    Route::get('/kategori-jasa', function () {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        return view('admin.kategori_index');
    })->name('admin.kategori.index');

    // --- F. KELOLA INFORMASI BERITA ---
    Route::get('/kelola-berita', function () {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        $all_berita = Berita::latest()->get();
        return view('admin.berita_index', compact('all_berita'));
    })->name('admin.berita.index');

    Route::post('/berita/simpan', function (Request $request) {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        $request->validate(['judul' => 'required', 'isi' => 'required', 'foto' => 'nullable|image|max:2048']);
        
        $nama_file = null;
        if ($request->hasFile('foto')) {
            $nama_file = time() . '_' . $request->file('foto')->getClientOriginalName();
            $request->file('foto')->move(public_path('uploads/berita'), $nama_file);
        }
        Berita::create(['judul' => $request->judul, 'isi' => $request->isi, 'foto' => $nama_file]);
        return back()->with('success', 'Berita berhasil diterbitkan!');
    })->name('admin.berita.simpan');

    // Rute Hapus Berita (Ditambahkan untuk memperbaiki error)
    Route::delete('/berita/{id}/hapus', function ($id) {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
        
        $berita = Berita::findOrFail($id);
        if ($berita->foto && file_exists(public_path('uploads/berita/' . $berita->foto))) {
            unlink(public_path('uploads/berita/' . $berita->foto));
        }
        $berita->delete();
        
        return back()->with('success', 'Berita berhasil dihapus!');
    })->name('admin.berita.hapus');

    // --- G. DATA MASTER AKUN PELANGGAN ---
    Route::get('/pelanggan', function () {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        $users = User::whereIn('role', ['pelanggan', 'Pelanggan', 'PELANGGAN'])->latest()->get();
        return view('admin.pelanggan_index', compact('users'));
    })->name('admin.pelanggan.index');

    // --- H. PROSES AKSI PENGELOLAAN DATA ANTRIAN ADMIN ---
    Route::post('/pesanan/{id}/tentukan-nominal', function (Request $request, $id) {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        $request->validate(['nominal_pembayaran' => 'required|numeric|min:0']);
        
        Pesanan::findOrFail($id)->update([
            'nominal_pembayaran' => $request->nominal_pembayaran,
            'status' => 'menunggu_persetujuan',
            'status_pembayaran' => 'Menunggu Konfirmasi Pelanggan'
        ]);
        return redirect()->route('admin.pesanan.index')->with('success', 'Nominal tagihan berhasil dikirim! Menunggu persetujuan pelanggan.');
    })->name('admin.pesanan.nominal');

    Route::post('/pesanan/{id}/selesai', [PesananController::class, 'prosesPelayananAdmin'])->name('admin.pesanan.selesai');

    Route::post('/pesanan/{id}/konfirmasi-lunas', function ($id) {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        Pesanan::findOrFail($id)->update(['status_pembayaran' => 'Lunas']);
        return redirect()->back()->with('success', 'Pembayaran terverifikasi lunas!');
    })->name('admin.pesanan.lunas');

    Route::patch('/pesanan/{id}/{status}', function ($id, $status) {
        if (auth()->user()->role !== 'admin') abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');

        $allowed = ['pending', 'diterima', 'ditolak', 'selesai', 'menunggu_persetujuan'];
        if (!in_array($status, $allowed)) {
            return back()->with('error', 'Status tidak valid!');
        }
        Pesanan::findOrFail($id)->update(['status' => $status]);
        return back()->with('success', "Pesanan #$id telah diperbarui menjadi: $status");
    })->name('admin.pesanan.update');
});

// ==========================================
// 5. GLOBAL FALLBACK ROUTE (Paling Bawah)
// ==========================================
Route::fallback(function () {
    if (auth()->check() && auth()->user()->role === 'admin') {
        return response()->view('errors.404', [], 404);
    }
    return redirect()->route('home')->with('error', 'Halaman tidak ditemukan.');
});