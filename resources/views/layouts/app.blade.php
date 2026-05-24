<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sumekar Kunci')</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 font-sans min-h-screen flex flex-col" x-data="{ sidebarOpen: false }">

    <nav class="bg-white/80 backdrop-blur-md border-b border-slate-100 fixed top-0 w-full z-40 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="w-10 h-10 rounded-xl bg-slate-50 text-slate-600 flex items-center justify-center hover:bg-slate-100 hover:text-blue-600 transition cursor-pointer">
                        <i class="fas fa-bars text-lg" x-show="!sidebarOpen"></i>
                        <i class="fas fa-times text-lg" x-show="sidebarOpen" x-cloak></i>
                    </button>

                    <a href="/" class="flex items-center gap-2 font-black text-slate-800 tracking-tight text-lg">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white text-sm">
                            <i class="fas fa-key"></i>
                        </div>
                        Sumekar<span class="text-blue-600">Kunci</span>
                    </a>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <span class="text-xs font-bold text-slate-500 bg-slate-100 px-3 py-1.5 rounded-lg hidden sm:inline">
                            {{ auth()->user()->role === 'admin' ? '🛡️ Admin' : '👤 Pelanggan' }}
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-xs font-bold text-rose-500 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 px-4 py-2 rounded-xl transition cursor-pointer">
                                <i class="fas fa-sign-out-alt mr-1"></i> Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-xs font-bold text-slate-600 hover:text-blue-600 px-3 py-2 transition">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-xl transition shadow-sm shadow-blue-100">
                            Daftar
                        </a>
                    @endauth
                </div>

            </div>
        </div>
    </nav>

    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/40 z-40 backdrop-blur-sm" x-cloak></div>

    <aside x-show="sidebarOpen" class="fixed inset-y-0 left-0 w-72 bg-white shadow-2xl z-50 border-r border-slate-100 flex flex-col p-6" x-cloak>
        <div class="flex justify-between items-center mb-8 pb-4 border-b border-slate-100">
            <div class="flex items-center gap-2 font-black text-slate-800 tracking-tight text-base">
                <div class="w-7 h-7 bg-blue-600 rounded-lg flex items-center justify-center text-white text-xs">
                    <i class="fas fa-key"></i>
                </div>
                Sumekar<span class="text-blue-600">Kunci</span>
            </div>
            <button @click="sidebarOpen = false" class="w-8 h-8 rounded-lg bg-slate-50 text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition flex items-center justify-center cursor-pointer">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <nav class="flex-1 space-y-2">
            @auth
                @if(auth()->user()->role === 'admin')
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-3 mb-2">Panel Admin</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition">
                        <i class="fas fa-chart-pie w-5"></i> Dashboard Admin
                    </a>
                    <a href="#" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition">
                        <i class="fas fa-boxes w-5"></i> Stok Material
                    </a>
                @else
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-3 mb-2">Menu Pelanggan</p>
                    <a href="{{ route('pesan') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition">
                        <i class="fas fa-key w-5"></i> Pesan Layanan
                    </a>
                    <a href="{{ route('pesanan.user') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition">
                        <i class="fas fa-list-alt w-5"></i> Pesanan Saya
                    </a>
                @endif
                <hr class="border-slate-100 my-4">
            @endauth

            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest pl-3 mb-2">Informasi</p>
            <a href="/" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition">
                <i class="fas fa-home w-5"></i> Beranda Utama
            </a>
            <a href="{{ route('info') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition">
                <i class="fas fa-info-circle w-5"></i> Info Jenis Kunci
            </a>
            <a href="{{ route('tentang.kami') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition">
                <i class="fas fa-map-marked-alt w-5 text-blue-500"></i> Tentang Kami & Lokasi
            </a>
            <a href="{{ route('berita') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-bold text-slate-700 hover:bg-blue-50 hover:text-blue-600 rounded-xl transition">
                <i class="fas fa-newspaper w-5"></i> Berita & Info Kunci
            </a>
        </nav>
    </aside>

    <main class="pt-16 flex-1 w-full">
        @if(session('success'))
            <div class="max-w-5xl mx-auto px-4 mt-6">
                <div class="bg-emerald-500 text-white px-5 py-3.5 rounded-xl font-bold text-xs uppercase tracking-wider flex items-center gap-3">
                    <i class="fas fa-check-circle text-sm"></i> <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="max-w-5xl mx-auto px-4 mt-6">
                <div class="bg-rose-500 text-white px-5 py-3.5 rounded-xl font-bold text-xs uppercase tracking-wider flex items-center gap-3">
                    <i class="fas fa-exclamation-triangle text-sm"></i> <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @include('layouts.footer')

    {{-- Penampung script halaman anak diletakkan di sini agar fungsi klik terbaca sempurna --}}
    @stack('scripts')
</body>
</html>