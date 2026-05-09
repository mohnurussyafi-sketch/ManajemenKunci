@extends('layouts.app')

@section('title', 'Berita & Tips Keamanan - Sumekar Kunci')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-slate-900">Berita & Tips Keamanan</h1>
        <p class="text-slate-500 mt-2">Dapatkan informasi terbaru mengenai layanan dan promo kami.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @forelse($semua_berita as $b)
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden group hover:shadow-md transition-all">
                <a href="{{ route('berita.detail', $b->id) }}" class="block">
                    <div class="h-48 bg-blue-50 flex items-center justify-center text-blue-200 text-5xl">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="p-6">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="bg-blue-50 text-blue-600 text-[10px] font-bold uppercase px-2 py-1 rounded-md">Informasi</span>
                            <span class="text-xs text-slate-400">{{ $b->created_at->format('d M Y') }}</span>
                        </div>
                        <h3 class="font-bold text-xl mb-2 text-slate-800 group-hover:text-blue-600 transition">{{ $b->judul }}</h3>
                        <p class="text-slate-500 text-sm mb-4 line-clamp-2">{{ Str::limit($b->isi, 100) }}</p>
                        <span class="text-blue-600 font-bold text-sm flex items-center gap-2">
                            Baca Selengkapnya <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                        </span>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-span-3 text-center py-20">
                <div class="text-slate-300 text-6xl mb-4">
                    <i class="fas fa-folder-open"></i>
                </div>
                <p class="text-slate-400 italic">Belum ada berita yang diterbitkan saat ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection