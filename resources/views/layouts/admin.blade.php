<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin - @yield('title', 'Sumekar Kunci')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-100 font-sans min-h-screen flex" x-data="{ mobileSidebar: false }">

    <aside :class="mobileSidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" 
           class="fixed inset-y-0 left-0 w-64 bg-slate-950 text-slate-400 z-50 flex flex-col justify-between transition-transform duration-300 border-r border-slate-800 shadow-xl lg:static lg:h-screen">
        
        <div>
            <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-900 bg-slate-900/50">
                <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white text-sm">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <div>
                    <h1 class="text-white font-black tracking-tight text-sm leading-none">Sumekar<span class="text-blue-500">Kunci</span></h1>
                    <span class="text-[10px] text-slate-500 font-semibold tracking-wider uppercase">Panel Administrator</span>
                </div>
            </div>

            <nav class="p-4 space-y-1.5 overflow-y-auto max-h-[calc(100vh-140px)]">
                <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest pl-3 mb-2">Utama</p>
                
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold rounded-xl transition 
                   {{ Route::is('admin.dashboard') ? 'text-white bg-blue-600 shadow-sm' : 'hover:bg-slate-900 hover:text-white' }}">
                    <i class="fas fa-chart-pie w-4 text-sm"></i> Ringkasan Utama
                </a>

                <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest pl-3 pt-4 mb-2">Manajemen Transaksi</p>
                
                <a href="{{ route('admin.pesanan.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold rounded-xl transition 
                   {{ Route::is('admin.pesanan.index') ? 'text-white bg-blue-600 shadow-sm' : 'hover:bg-slate-900 hover:text-white' }}">
                    <i class="fas fa-shopping-cart w-4"></i> Pesanan Masuk
                    <span class="ml-auto bg-amber-500/20 text-amber-400 text-[10px] px-2 py-0.5 rounded-md font-black">Baru</span>
                </a>
                
                <a href="{{ route('admin.riwayat.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold rounded-xl transition 
                   {{ Route::is('admin.riwayat.index') ? 'text-white bg-blue-600 shadow-sm' : 'hover:bg-slate-900 hover:text-white' }}">
                    <i class="fas fa-check-double w-4"></i> Riwayat Layanan
                </a>

                {{-- BARU: Menu Laporan Keuangan dimasukkan di sini --}}
                <a href="{{ route('admin.laporan.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold rounded-xl transition 
                   {{ Route::is('admin.laporan.index') ? 'text-white bg-blue-600 shadow-sm' : 'hover:bg-slate-900 hover:text-white' }}">
                    <i class="fas fa-chart-bar w-4 text-sm"></i> Laporan Keuangan
                </a>

                <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest pl-3 pt-4 mb-2">Logistik & Produk</p>
                
                <a href="{{ route('admin.stok.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold rounded-xl transition 
                   {{ Route::is('admin.stok.index') ? 'text-white bg-blue-600 shadow-sm' : 'hover:bg-slate-900 hover:text-white' }}">
                    <i class="fas fa-boxes w-4"></i> Stok Material Kunci
                </a>
                
                <a href="{{ route('admin.kategori.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold rounded-xl transition 
                   {{ Route::is('admin.kategori.index') ? 'text-white bg-blue-600 shadow-sm' : 'hover:bg-slate-900 hover:text-white' }}">
                    <i class="fas fa-tags w-4"></i> Kategori & Jasa
                </a>

                <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest pl-3 pt-4 mb-2">Konten Edukasi</p>
                
                <a href="{{ route('admin.berita.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold rounded-xl transition 
                   {{ Route::is('admin.berita.index') ? 'text-white bg-blue-600 shadow-sm' : 'hover:bg-slate-900 hover:text-white' }}">
                    <i class="fas fa-newspaper w-4"></i> Kelola Berita & Tips
                </a>

                <p class="text-[10px] font-bold text-slate-600 uppercase tracking-widest pl-3 pt-4 mb-2">Sistem</p>
                
                <a href="{{ route('admin.pelanggan.index') }}" 
                   class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold rounded-xl transition 
                   {{ Route::is('admin.pelanggan.index') ? 'text-white bg-blue-600 shadow-sm' : 'hover:bg-slate-900 hover:text-white' }}">
                    <i class="fas fa-users w-4"></i> Data Pelanggan
                </a>
                
                <a href="/" target="_blank" class="flex items-center gap-3 px-4 py-2.5 text-xs font-bold text-blue-400 hover:bg-slate-900 rounded-xl transition">
                    <i class="fas fa-external-link-alt w-4"></i> Lihat Web Utama
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-slate-900 bg-slate-900/20">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center justify-center gap-2 w-full px-4 py-2.5 text-xs font-bold text-rose-400 hover:text-white bg-rose-500/10 hover:bg-rose-600 rounded-xl transition cursor-pointer">
                    <i class="fas fa-sign-out-alt"></i> Keluar Panel
                </button>
            </form>
        </div>
    </aside>

    <div x-show="mobileSidebar" @click="mobileSidebar = false" class="fixed inset-0 bg-black/50 z-40 lg:hidden" x-cloak></div>

    <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
        
        <header class="h-16 bg-white border-b border-slate-200 shrink-0 sticky top-0 z-30 flex items-center justify-between px-6 shadow-sm">
            <div class="flex items-center gap-4">
                <button @click="mobileSidebar = !mobileSidebar" class="p-2 bg-slate-50 rounded-lg text-slate-600 lg:hidden hover:bg-slate-100">
                    <i class="fas fa-bars"></i>
                </button>
                <h2 class="text-sm font-bold text-slate-700 hidden sm:block">Selamat Datang Kembali, Administrator 👋</h2>
            </div>
            
            <div class="flex items-center gap-3">
                <div class="text-right hidden md:block">
                    <p class="text-xs font-black text-slate-800 leading-none">Admin SK</p>
                    <span class="text-[10px] text-blue-600 font-bold">Super Admin</span>
                </div>
                <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-black text-sm border border-blue-200">
                    AS
                </div>
            </div>
        </header>

        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full mx-auto">
            
            @if(session('success'))
                <div class="mb-5 p-3 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-xl text-xs font-bold flex items-center gap-2 shadow-sm animate-fade-in">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-3 bg-rose-50 border border-rose-200 text-rose-600 rounded-xl text-xs font-bold flex items-center gap-2 shadow-sm animate-fade-in">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @yield('admin_content')
        </main>

        <footer class="h-12 bg-white border-t border-slate-200 flex items-center justify-between px-6 text-[10px] font-bold text-slate-400 shrink-0">
            <p>© 2026 ICB25 | AnggaSyafiq</p>
            <p>v1.0.2 Stable</p>
        </footer>
    </div>

</body>
</html>