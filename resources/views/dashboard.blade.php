@extends('layouts.app')

@section('title', 'Dashboard Pengguna')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8 flex flex-col md:flex-row gap-8">
    <!-- SIDEBAR NAVIGATION -->
    <aside class="md:w-64 space-y-2">
        <div class="p-4 mb-2">
            <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Menu Utama</p>
        </div>
        <a href="{{ route('dashboard') }}" class="w-full flex items-center gap-3 p-4 rounded-xl bg-blue-50 text-blue-600 border-r-4 border-blue-600 font-bold transition">
            <i class="fas fa-th-large"></i> <span>Dashboard</span>
        </a>
        <button class="w-full flex items-center gap-3 p-4 rounded-xl text-slate-500 hover:bg-slate-100 transition">
            <i class="fas fa-plus-circle"></i> <span>Pesan Jasa</span>
        </button>
        <button class="w-full flex items-center gap-3 p-4 rounded-xl text-slate-500 hover:bg-slate-100 transition">
            <i class="fas fa-history"></i> <span>Riwayat</span>
        </button>
        
        <hr class="my-4 border-slate-200">
        
        <!-- LOGOUT BUTTON (Laravel Style) -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-3 p-4 rounded-xl text-red-500 hover:bg-red-50 transition">
                <i class="fas fa-sign-out-alt"></i> <span>Keluar</span>
            </button>
        </form>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 space-y-8">
        <!-- WELCOME CARD -->
        <div class="bg-blue-600 rounded-3xl p-8 text-white flex flex-col md:flex-row justify-between items-center gap-6 shadow-lg shadow-blue-200">
            <div>
                <h2 class="text-3xl font-bold mb-2">Halo, {{ $user->name }}!</h2>
                <p class="opacity-80">Ada masalah dengan kunci Anda hari ini? Kami siap membantu dengan presisi tinggi.</p>
            </div>
            <button class="bg-white text-blue-600 px-8 py-3 rounded-xl font-bold shadow-xl hover:bg-slate-50 transition">
                Buat Pesanan Baru
            </button>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <!-- ACTIVE ORDER CARD -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <i class="fas fa-tools text-blue-600"></i> Pesanan Berjalan
                </h3>
                
                @if($activeOrder)
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                        <div>
                            <p class="font-bold text-slate-800">{{ $activeOrder->jenis_kunci }}</p>
                            <p class="text-xs text-slate-400 uppercase tracking-tighter">ID: #{{ $activeOrder->order_id_trx }}</p>
                        </div>
                        <span class="bg-yellow-100 text-yellow-700 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-tighter border border-yellow-200">
                            {{ $activeOrder->status }}
                        </span>
                    </div>
                    <div class="flex items-center gap-2 text-xs text-slate-500 italic">
                        <i class="far fa-clock"></i>
                        <span>Estimasi selesai: {{ \Carbon\Carbon::parse($activeOrder->estimasi_selesai)->format('d M, H:i') }} WIB</span>
                    </div>
                @else
                    <div class="py-8 text-center">
                        <div class="bg-slate-50 w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-clipboard-list text-slate-300"></i>
                        </div>
                        <p class="text-sm text-slate-400">Tidak ada pesanan aktif saat ini.</p>
                    </div>
                @endif
            </div>

            <!-- QUICK HELP CARD -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200 shadow-sm">
                <h3 class="font-bold text-lg mb-4 flex items-center gap-2">
                    <i class="fas fa-headset text-blue-600"></i> Bantuan Cepat
                </h3>
                <div class="space-y-4">
                    <a href="https://wa.me/6285953827558" class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl hover:bg-green-50 hover:border-green-200 border border-transparent transition group">
                        <div class="bg-green-100 w-10 h-10 rounded-xl flex items-center justify-center text-green-600 group-hover:scale-110 transition">
                            <i class="fab fa-whatsapp text-xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold">Chat Admin</p>
                            <p class="text-xs text-slate-500">Konsultasi via WhatsApp</p>
                        </div>
                    </a>
                    <a href="#" class="flex items-center gap-4 p-4 bg-slate-50 rounded-2xl hover:bg-blue-50 hover:border-blue-200 border border-transparent transition group">
                        <div class="bg-blue-100 w-10 h-10 rounded-xl flex items-center justify-center text-blue-600 group-hover:scale-110 transition">
                            <i class="fas fa-map-marked-alt text-lg"></i>
                        </div>
                        <div>
                            <p class="text-sm font-bold">Lokasi Toko</p>
                            <p class="text-xs text-slate-500">Petunjuk arah ke workshop</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection