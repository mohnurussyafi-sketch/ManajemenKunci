@extends('layouts.admin')
@section('title', 'Kelola Berita')

@section('admin_content')
<div class="grid lg:grid-cols-3 gap-8 items-start">
    
    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
        <h3 class="text-sm font-black text-slate-800 uppercase tracking-wider mb-4">Terbitkan Berita Edukasi</h3>
        <form action="{{ route('admin.berita.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1">Judul Artikel</label>
                <input type="text" name="judul" class="w-full text-xs p-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600" placeholder="Contoh: Tips Merawat Kunci Rumah" required>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1">Isi Berita</label>
                <textarea name="isi" rows="4" class="w-full text-xs p-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600" placeholder="Tulis rincian informasi di sini..." required></textarea>
            </div>
            <div>
                <label class="block text-[11px] font-bold text-slate-500 mb-1">Sampul Foto</label>
                <input type="file" name="foto" class="w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
            </div>
            <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold py-2.5 rounded-xl transition cursor-pointer">Publikasikan</button>
        </form>
    </div>

    <div class="lg:col-span-2 space-y-4">
        <h3 class="text-sm font-black text-slate-800 uppercase tracking-wider">Artikel yang Sedang Tayang</h3>
        @forelse($all_berita as $b)
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex justify-between items-center gap-4">
            <div class="flex items-center gap-4 min-w-0">
                <div class="w-12 h-12 rounded-xl bg-slate-100 overflow-hidden shrink-0 border border-slate-200/50">
                    @if($b->foto)
                        <img src="{{ asset('uploads/berita/' . $b->foto) }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-300"><i class="fas fa-image"></i></div>
                    @endif
                </div>
                <div class="min-w-0">
                    <h4 class="font-bold text-slate-800 text-sm truncate">{{ $b->judul }}</h4>
                    <p class="text-[11px] text-slate-400 mt-0.5">Dibuat pada: {{ $b->created_at->format('d M Y') }}</p>
                </div>
            </div>
            <form action="{{ route('admin.berita.hapus', $b->id) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-rose-600 hover:text-rose-800 text-xs font-bold px-3 py-1.5 rounded-lg hover:bg-rose-50 transition cursor-pointer"><i class="fas fa-trash-alt"></i></button>
            </form>
        </div>
        @empty
        <div class="bg-slate-50 p-8 rounded-2xl border border-dashed border-slate-200 text-center text-slate-400 text-xs italic">Belum ada berita yang diterbitkan.</div>
        @endforelse
    </div>
</div>
@endsection