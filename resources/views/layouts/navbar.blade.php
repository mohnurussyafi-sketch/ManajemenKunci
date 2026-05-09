<nav class="fixed w-full z-50 transition-all duration-300 px-4 py-3">
    <div class="max-w-7xl mx-auto flex items-center justify-between bg-white/70 backdrop-blur-lg border border-white/20 px-6 py-3 rounded-2xl shadow-sm">
        
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                <i class="fas fa-key"></i>
            </div>
            <span class="font-bold text-xl tracking-tight text-slate-800">Sumekar<span class="text-blue-600">Kunci</span></span>
        </div>

        <div class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}" class="text-sm font-semibold {{ request()->routeIs('home') ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600' }} transition">Beranda</a>
            <a href="{{ route('info') }}" class="text-sm font-semibold {{ request()->routeIs('info') ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600' }} transition">Layanan</a>
            <a href="{{ route('berita') }}" class="text-sm font-semibold {{ request()->routeIs('berita*') ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600' }} transition">Berita</a>
            
            @auth
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="text-sm font-semibold {{ request()->routeIs('admin.dashboard') ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600' }} transition">Panel Admin</a>
                @else
                    <a href="{{ route('pesanan.user') }}" class="text-sm font-semibold {{ request()->routeIs('pesanan.user') ? 'text-blue-600' : 'text-slate-600 hover:text-blue-600' }} transition">Pesanan Saya</a>
                @endif
            @endauth
        </div>

        <div class="hidden md:flex items-center gap-4 border-l pl-6 border-slate-200">
            @auth
                <div class="flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-xs font-bold text-slate-900 leading-none">{{ auth()->user()->name }}</p>
                        {{-- Update: Menampilkan Pelanggan sebagai ganti mahasiswa --}}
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
                {{-- Update: Link tetap ke route 'pesan', middleware auth di web.php yang akan handle redirect ke login --}}
                <a href="{{ route('pesan') }}" class="bg-blue-600 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-blue-700 hover:shadow-lg hover:shadow-blue-200 transition-all active:scale-95">
                    Pesan Sekarang
                </a>
            @endauth
        </div>

        <button onclick="toggleMobileMenu()" class="md:hidden w-10 h-10 flex items-center justify-center text-slate-600">
            <i class="fas fa-bars text-xl"></i>
        </button>
    </div>

    <div id="mobileMenu" class="hidden md:hidden mt-2 bg-white rounded-2xl shadow-xl border border-slate-100 p-4 absolute left-4 right-4 animate-fadeIn">
        <div class="flex flex-col gap-4">
            <a href="{{ route('home') }}" class="p-3 rounded-xl hover:bg-slate-50 font-semibold text-slate-700">Beranda</a>
            <a href="{{ route('info') }}" class="p-3 rounded-xl hover:bg-slate-50 font-semibold text-slate-700">Layanan</a>
            
            @auth
                <hr class="border-slate-100">
                <div class="p-3">
                    <p class="text-xs text-slate-900 font-bold mb-1">{{ auth()->user()->name }}</p>
                    {{-- Update: Konsistensi label Pelanggan di mobile --}}
                    <p class="text-[10px] text-blue-600 uppercase tracking-widest mb-3">
                        {{ auth()->user()->role === 'mahasiswa' ? 'Pelanggan' : auth()->user()->role }}
                    </p>
                    
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full text-left p-3 rounded-xl bg-red-50 text-red-600 font-bold">
                            <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                        </button>
                    </form>
                </div>
            @else
                <a href="{{ route('login') }}" class="p-3 rounded-xl bg-blue-600 text-white text-center font-bold">Masuk</a>
                <a href="{{ route('pesan') }}" class="p-3 rounded-xl border border-blue-600 text-blue-600 text-center font-bold">Pesan Sekarang</a>
            @endauth
        </div>
    </div>
</nav>