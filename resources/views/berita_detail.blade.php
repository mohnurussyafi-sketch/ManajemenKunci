@extends('layouts.app')

@section('title', $berita->judul) {{-- Diubah agar judul tab mengikuti judul berita --}}

@section('content')
<article class="max-w-3xl mx-auto px-4 py-16">
    <a href="{{ route('home') }}" class="inline-flex items-center text-blue-600 font-semibold mb-8 hover:gap-2 transition-all">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Beranda
    </a>

    <header class="mb-8">
        <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs font-bold uppercase">Tips & Keamanan</span>
        <h1 class="text-3xl md:text-5xl font-bold mt-4 leading-tight text-slate-900">
            {{-- Diubah: Mengambil judul langsung dari database --}}
            {{ $berita->judul }}
        </h1>
        <div class="flex items-center gap-4 mt-6 text-slate-500 text-sm border-y border-slate-100 py-4">
            <div class="flex items-center gap-2">
                <i class="fas fa-calendar-alt"></i> {{ $berita->created_at->format('d M Y') }} {{-- Otomatis mengikuti tanggal buat --}}
            </div>
            <div class="flex items-center gap-2">
                <i class="fas fa-user"></i> Admin KunciMaster
            </div>
        </div>
    </header>

    <div class="rounded-[2rem] overflow-hidden mb-10 shadow-2xl">
        {{-- Diubah: Menampilkan foto dari database jika ada, jika tidak pakai gambar default --}}
        @if($berita->foto)
            <img src="{{ asset('uploads/berita/' . $berita->foto) }}" alt="{{ $berita->judul }}" class="w-full h-auto">
        @else
            <img src="https://images.unsplash.com/photo-1558002038-1055907df827?q=80&w=1200" alt="Detail Berita" class="w-full h-auto">
        @endif
    </div>

    <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed space-y-6">
        {{-- Diubah: Menampilkan isi berita dari database --}}
        {!! nl2br(e($berita->isi)) !!}
    </div>

    <div class="mt-12 pt-8 border-t border-slate-100 flex items-center justify-between">
        <p class="font-bold text-slate-800">Bagikan artikel ini:</p>
        <div class="flex gap-4">
            {{-- Tombol TikTok (Menggantikan Facebook) --}}
            <a href="https://www.tiktok.com/@username_kamu" target="_blank" class="w-10 h-10 rounded-full bg-black text-white flex items-center justify-center hover:bg-slate-800 transition">
                <i class="fab fa-tiktok"></i>
            </a>
            
            {{-- Link WhatsApp --}}
            <a href="https://api.whatsapp.com/send?text={{ urlencode($berita->judul) }}%20{{ url()->current() }}" target="_blank" class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center hover:bg-green-600 transition">
                <i class="fab fa-whatsapp"></i>
            </a>
            
            {{-- Tombol Instagram --}}
            <a href="https://instagram.com/AnggaSyafiq" target="_blank" class="w-10 h-10 rounded-full bg-gradient-to-tr from-yellow-400 via-red-500 to-purple-600 text-white flex items-center justify-center hover:opacity-80 transition shadow-md">
                <i class="fab fa-instagram"></i>
            </a>
        </div>
    </div>
</article>
@endsection