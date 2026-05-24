@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-slate-50 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-[400px] bg-gradient-to-br from-blue-600/20 via-blue-400/5 to-transparent -z-10"></div>
    
    <div class="max-w-5xl mx-auto px-4 pt-16 pb-24">
        
        {{-- Header & Back Button --}}
        <div class="flex items-center justify-between mb-6">
            <a href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('pesanan.user') }}" class="group flex items-center text-slate-500 hover:text-blue-600 transition-all">
                <div class="w-9 h-9 flex items-center justify-center rounded-xl bg-white shadow-sm group-hover:bg-blue-600 group-hover:text-white transition-all border border-slate-100">
                    <i class="fas fa-arrow-left text-xs"></i>
                </div>
                <span class="font-bold ml-3 text-xs tracking-widest uppercase">Kembali ke Dashboard</span>
            </a>
            <div class="px-4 py-2 bg-white/80 backdrop-blur-md rounded-xl border border-white shadow-sm">
                <span class="text-[10px] font-black text-blue-600 uppercase">Order ID: #{{ $pesanan->id }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            
            <div class="lg:col-span-8 space-y-6">
                
                {{-- Status Card --}}
                <div class="bg-white rounded-[2rem] shadow-xl shadow-blue-900/5 border border-white p-8 relative">
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                        <div>
                            <h1 class="text-3xl font-black text-slate-900 leading-tight">Detail Pesanan</h1>
                            <p class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-widest">{{ $pesanan->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                        </div>

                        {{-- Tampilan Status --}}
                        <div>
                            @if($pesanan->status == 'pending')
                                <div class="bg-amber-50 text-amber-600 px-5 py-2.5 rounded-xl border border-amber-100 flex items-center gap-3">
                                    <span class="relative flex h-2 w-2">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2 w-2 bg-amber-500"></span>
                                    </span>
                                    <span class="font-black uppercase text-[10px] tracking-widest">Menunggu Konfirmasi</span>
                                </div>
                            @elseif($pesanan->status == 'menunggu_persetujuan')
                                <div class="bg-indigo-50 text-indigo-600 px-5 py-2.5 rounded-xl border border-indigo-100 flex items-center gap-2 animate-pulse">
                                    <i class="fas fa-handshake text-xs"></i>
                                    <span class="font-black uppercase text-[10px] tracking-widest">Menunggu Persetujuan Tarif</span>
                                </div>
                            @elseif($pesanan->status == 'diterima')
                                <div class="bg-blue-600 text-white px-5 py-2.5 rounded-xl shadow-lg flex items-center gap-2">
                                    <i class="fas fa-tools text-xs"></i>
                                    <span class="font-black uppercase text-[10px] tracking-widest">Sedang Diproses</span>
                                </div>
                            @elseif($pesanan->status == 'selesai')
                                <div class="bg-slate-900 text-white px-5 py-2.5 rounded-xl shadow-lg flex items-center gap-2">
                                    <i class="fas fa-check-double text-xs text-emerald-400"></i>
                                    <span class="font-black uppercase text-[10px] tracking-widest">Pesanan Selesai</span>
                                </div>
                            @else
                                <div class="bg-red-50 text-red-600 px-5 py-2.5 rounded-xl border border-red-100 flex items-center gap-2">
                                    <i class="fas fa-times-circle text-xs"></i>
                                    <span class="font-black uppercase text-[10px] tracking-widest">Pesanan Ditolak</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- KHUSUS ADMIN: Tombol Aksi --}}
                    @if(auth()->user()->role === 'admin')
                    <div class="mt-8 pt-8 border-t border-slate-100 flex flex-wrap gap-3">
                        @if($pesanan->status === 'pending')
                            <form action="{{ route('admin.pesanan.update', [$pesanan->id, 'diterima']) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-blue-700 transition shadow-lg shadow-blue-200 cursor-pointer">
                                    <i class="fas fa-check mr-2"></i> Terima Pesanan
                                </button>
                            </form>

                            <form action="{{ route('admin.pesanan.update', [$pesanan->id, 'ditolak']) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="bg-white text-red-600 border border-red-100 px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-red-50 transition cursor-pointer">
                                    <i class="fas fa-times mr-2"></i> Tolak Pesanan
                                </button>
                            </form>
                        @elseif($pesanan->status === 'diterima')
                            <form action="{{ route('admin.pesanan.update', [$pesanan->id, 'selesai']) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="bg-emerald-600 text-white px-6 py-3 rounded-xl font-bold text-xs uppercase tracking-widest hover:bg-emerald-700 transition shadow-lg shadow-emerald-200 cursor-pointer">
                                    <i class="fas fa-flag-checkered mr-2"></i> Selesaikan Pesanan
                                </button>
                            </form>
                        @endif
                    </div>
                    @endif
                </div>

                {{-- FITUR: PANEL PEMBAYARAN QRIS --}}
                @if(strtolower($pesanan->metode_pembayaran) == 'qris')
                <div class="bg-white rounded-[2rem] p-8 shadow-xl shadow-blue-900/5 border border-white">
                    <div class="flex flex-col md:flex-row gap-8 items-center">
                        <div class="text-center md:text-left flex-1">
                            <h3 class="text-lg font-black text-slate-800 mb-2">Metode Pembayaran QRIS</h3>
                            <p class="text-xs text-slate-500 mb-4 leading-relaxed">Silakan lakukan scan barcode di samping menggunakan aplikasi e-wallet atau m-banking Anda sebesar <strong class="text-slate-900">Rp {{ number_format($pesanan->nominal_pembayaran, 0, ',', '.') }}</strong>.</p>
                            
                            {{-- Jika login sebagai Pelanggan --}}
                            @if(auth()->user()->role !== 'admin')
                                @if(!$pesanan->bukti_pembayaran)
                                    <form action="{{ route('pesanan.upload_bukti', $pesanan->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                        @csrf
                                        <input type="file" name="bukti_pembayaran" accept="image/*" required class="block w-full text-xs text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                                        <button type="submit" class="bg-blue-600 text-white text-xs px-5 py-3 rounded-xl font-bold uppercase tracking-wider hover:bg-blue-700 transition-all shadow-md cursor-pointer">
                                            <i class="fas fa-upload mr-2"></i> Kirim Bukti Transfer
                                        </button>
                                    </form>
                                @else
                                    <div class="inline-flex items-center gap-2 bg-orange-50 text-orange-600 px-4 py-2 rounded-xl border border-orange-100 text-xs font-bold">
                                        <i class="fas fa-clock"></i> Bukti Menunggu Konfirmasi Admin
                                    </div>
                                @endif
                            {{-- Jika login sebagai Admin --}}
                            @else
                                @if($pesanan->bukti_pembayaran)
                                    <a href="{{ asset('storage/bukti_transfer/' . $pesanan->bukti_pembayaran) }}" target="_blank" class="inline-flex items-center gap-2 bg-blue-50 text-blue-600 hover:bg-blue-100 px-4 py-2.5 rounded-xl border border-blue-100 text-xs font-bold transition">
                                        <i class="fas fa-image"></i> Lihat Bukti Pembayaran Customer
                                    </a>
                                @else
                                    <div class="inline-flex items-center gap-2 bg-slate-50 text-slate-500 px-4 py-2 rounded-xl text-xs font-bold">
                                        <i class="fas fa-exclamation-circle"></i> Customer Belum Mengunggah Bukti
                                    </div>
                                @endif
                            @endif
                        </div>
                        {{-- Sinkronisasi pemanggilan gambar qris.jpeg --}}
                        <div class="flex-shrink-0 bg-slate-50 p-4 rounded-2xl border border-slate-100 shadow-inner">
                            <img src="{{ asset('images/qris.jpeg') }}" alt="Barcode QRIS Toko" class="w-44 h-44 object-contain rounded-lg border bg-white">
                        </div>
                    </div>
                </div>
                @endif

                {{-- Detail Masalah & Lokasi --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="bg-white rounded-[2rem] p-7 shadow-sm border border-slate-100 group transition-all hover:shadow-md">
                        <div class="w-11 h-11 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-5 group-hover:bg-blue-600 group-hover:text-white transition-all">
                            <i class="fas fa-exclamation-circle"></i>
                        </div>
                        <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Tipe Kunci</h3>
                        <p class="text-slate-900 font-bold mb-4 text-sm">{{ $pesanan->tipe_kunci }}</p>

                        <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Detail Keluhan</h3>
                        <p class="text-slate-700 font-semibold leading-relaxed text-sm">{{ $pesanan->keluhan }}</p>
                    </div>

                    <div class="bg-white rounded-[2rem] p-7 shadow-sm border border-slate-100 group transition-all hover:shadow-md">
                        <div class="w-11 h-11 bg-indigo-50 text-indigo-600 rounded-xl flex items-center justify-center mb-5 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Lokasi Pengerjaan</h3>
                        <p class="text-slate-700 font-semibold leading-relaxed text-sm">{{ $pesanan->alamat }}</p>
                    </div>
                </div>
            </div>

            {{-- Sidebar Info Customer --}}
            <div class="lg:col-span-4 space-y-6">
                <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden shadow-2xl">
                    <div class="relative z-10">
                        <div class="flex items-center gap-4 mb-8">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-700 rounded-2xl flex items-center justify-center text-2xl font-black shadow-inner">
                                {{ strtoupper(substr($pesanan->nama, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-blue-400 text-[9px] font-black uppercase tracking-[0.2em]">Customer</p>
                                <h3 class="text-xl font-bold tracking-tight">{{ $pesanan->nama }}</h3>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center gap-3 p-3.5 bg-white/5 rounded-xl border border-white/10 text-xs text-slate-300">
                                <i class="fas fa-phone-alt text-blue-400 w-4"></i>
                                <span>{{ $pesanan->wa }}</span>
                            </div>
                        </div>

                        @php
                            // Bersihkan nomor WA dari karakter non-digit untuk link API WA
                            $clean_wa = preg_replace('/[^0-0]/', '', $pesanan->wa);
                            // Jika nomor dimulai dengan '0', ganti dengan kode negara '62'
                            if (str_starts_with($clean_wa, '0')) {
                                $clean_wa = '62' . substr($clean_wa, 1);
                            }
                        @endphp

                        <a href="https://api.whatsapp.com/send?phone={{ $clean_wa }}&text=Halo%20{{ urlencode($pesanan->nama) }},%20terkait%20pesanan%20kunci%20ID%20%23{{ $pesanan->id }}" target="_blank" class="flex items-center justify-center gap-3 w-full py-4 bg-green-600 hover:bg-green-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-[0.2em] transition-all mt-8 shadow-lg shadow-green-900/20">
                            <i class="fab fa-whatsapp text-base"></i> Hubungi Customer
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection