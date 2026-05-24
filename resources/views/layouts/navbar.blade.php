<nav class="fixed w-full z-50 transition-all duration-300 px-4 py-3">
    <div class="max-w-7xl mx-auto flex items-center justify-between bg-white/70 backdrop-blur-lg border border-white/20 px-6 py-3 rounded-2xl shadow-sm">
        
        {{-- Sisi Kiri: Logo --}}
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                <i class="fas fa-key"></i>
            </div>
            <span class="font-bold text-xl tracking-tight text-slate-800">Sumekar<span class="text-blue-600">Kunci</span></span>
        </div>

        {{-- Sisi Tengah: Semua Menu Navigasi Berjejer --}}
        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}" class="text-sm font-semibold {{ request()->routeIs('home') ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600' }} transition">Beranda</a>
            <a href="{{ route('info') }}" class="text-sm font-semibold {{ request()->routeIs('info') ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600' }} transition">Layanan</a>
            <a href="{{ route('tentang.kami') }}" class="text-sm font-semibold {{ request()->routeIs('tentang.kami') ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600' }} transition">Tentang Kami</a>
            <a href="{{ route('berita') }}" class="text-sm font-semibold {{ request()->routeIs('berita*') ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600' }} transition">Berita</a>
            
            {{-- Menu khusus jika sudah login (Pesanan Saya / Panel Admin) --}}
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600' }} transition">Panel Admin</a>
                @else
                    <a href="{{ route('pesanan.user') }}" class="text-sm font-semibold {{ request()->routeIs('pesanan.user') ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600' }} transition">Pesanan Saya</a>
                @endif
            @endauth
        </div>

        {{-- Sisi Kanan: Akun / Tombol Masuk --}}
        <div class="hidden md:flex items-center gap-4 border-l pl-6 border-slate-200">
            @auth
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-xs font-bold text-slate-900 leading-none">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-slate-500 uppercase tracking-widest mt-1">
                            {{ auth()->user()->role === 'mahasiswa' ? 'Pelanggan' : auth()->user()->role }}
                        </p>
                    </div>
                    
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-10 h-10 flex items-center justify-center rounded-xl bg-red-50 text-red-600 hover:bg-red-600 hover:text-white transition-all duration-300">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="text-sm font-bold text-slate-700 hover:text-blue-600 transition">Masuk</a>
                <a href="{{ route('pesan') }}" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-200 transition-all active:scale-95">
                    Pesan Sekarang
                </a>
            @endauth
        </div>

        {{-- Tombol Mobile (Hanya muncul di HP) --}}
        <button onclick="toggleMobileMenu()" class="md:hidden w-10 h-10 flex items-center justify-center text-slate-600">
            <i class="fas fa-bars text-xl"></i>
        </button>
    </div>
</nav>