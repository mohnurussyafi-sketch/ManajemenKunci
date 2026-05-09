@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<section id="page-home">
    <div class="max-w-7xl mx-auto px-4 pt-4 pb-12 md:pt-8 md:pb-24">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-8">
                <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-bold tracking-wide uppercase italic">
                    #1 Spesialis Duplikat Kunci
                </span>
                <h1 class="text-5xl md:text-7xl font-extrabold leading-tight">Keamanan Anda, <br><span class="text-blue-600">Keahlian Kami.</span></h1>
                <p class="text-lg text-slate-600 leading-relaxed max-w-md">Layanan duplikat kunci profesional dengan peralatan modern untuk hasil yang presisi dan tahan lama.</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('pesan') }}" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-bold flex items-center justify-center gap-2 hover:bg-slate-800 transition">
                        Mulai Pemesanan <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                    <a href="{{ route('info') }}" class="border border-slate-200 bg-white px-8 py-4 rounded-2xl font-bold hover:bg-slate-50 transition text-center">
                        Pelajari Jenis Kunci
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="bg-blue-600/10 rounded-3xl p-8 transform rotate-3">
                    <div class="bg-white p-6 rounded-2xl shadow-xl transform -rotate-3 border border-slate-100">
                        <img src="https://images.unsplash.com/photo-1582139329536-e7284fece509?q=80&w=800&auto=format&fit=crop" alt="Foto Kunci" class="rounded-xl mb-4 w-full h-64 object-cover">
                        <h3 class="font-bold text-xl">Presisi Mesin CNC</h3>
                        <p class="text-slate-500 text-sm">Kami menggunakan teknologi pemotongan terbaru untuk memastikan setiap kunci berfungsi sempurna.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white pt-2 pb-16 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-end mb-8 -mt-2">
            <div>
                <span class="text-blue-600 font-bold text-sm uppercase tracking-wider">Update Terbaru</span>
                <h2 class="text-3xl font-bold text-slate-900 mt-2">Berita & Tips Keamanan</h2>
            </div>
            <a href="{{ route('berita') }}" class="text-blue-600 font-bold hover:underline text-sm">Lihat Semua <i class="fas fa-arrow-right ml-1"></i></a>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @forelse($berita_terbaru as $b)
                <div class="group cursor-pointer">
                    <a href="{{ route('berita.detail', $b->id) }}" class="block">
                        <div class="overflow-hidden rounded-2xl mb-4 h-48 bg-slate-100 flex items-center justify-center">
                            <img src="https://images.unsplash.com/photo-1558002038-1055907df827?q=80&w=400" alt="Berita" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <span class="text-xs text-slate-400 font-medium">{{ $b->created_at->format('d M Y') }} • Informasi</span>
                        <h4 class="font-bold text-lg mt-2 group-hover:text-blue-600 transition">{{ $b->judul }}</h4>
                        <p class="text-slate-500 text-sm mt-2 line-clamp-2">{{ Str::limit($b->isi, 100) }}</p>
                    </a>
                </div>
            @empty
                <div class="col-span-3 text-center py-10">
                    <p class="text-slate-400 italic text-sm">Belum ada berita yang diterbitkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Script tambahan jika diperlukan
</script>
@endpush