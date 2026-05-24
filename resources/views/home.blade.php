@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
{{-- SECTION 1: HERO BANNER --}}
<section id="page-home">
    <div class="max-w-7xl mx-auto px-4 pt-4 pb-12 md:pt-8 md:pb-24">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-8">
                <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-bold tracking-wide uppercase italic">
                    #1 Spesialis Duplikat Kunci
                </span>
                <h1 class="text-5xl md:text-7xl font-extrabold leading-tight text-slate-900">Keamanan Anda, <br><span class="text-blue-600">Keahlian Kami.</span></h1>
                <p class="text-lg text-slate-600 leading-relaxed max-w-md">Layanan duplikat kunci profesional dengan peralatan modern untuk hasil yang presisi dan tahan lama.</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('pesan') }}" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-bold flex items-center justify-center gap-2 hover:bg-slate-800 transition shadow-lg shadow-slate-200">
                        Mulai Pemesanan <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                    <a href="{{ route('info') }}" class="border border-slate-200 bg-white px-8 py-4 rounded-2xl font-bold hover:bg-slate-50 transition text-center text-slate-700">
                        Pelajari Jenis Kunci
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="bg-blue-600/10 rounded-3xl p-8 transform rotate-3">
                    <div class="bg-white p-6 rounded-2xl shadow-xl transform -rotate-3 border border-slate-100">
                        <img src="https://images.unsplash.com/photo-1582139329536-e7284fece509?q=80&w=800&auto=format&fit=crop" alt="Foto Kunci" class="rounded-xl mb-4 w-full h-64 object-cover">
                        <h3 class="font-bold text-xl text-slate-800">Presisi Mesin CNC</h3>
                        <p class="text-slate-500 text-sm mt-1">Kami menggunakan teknologi pemotongan terbaru untuk memastikan setiap kunci berfungsi sempurna.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECTION 2: BERITA & TIPS --}}
<section class="bg-white pt-12 pb-16 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-end mb-8">
            <div>
                <span class="text-blue-600 font-bold text-sm uppercase tracking-wider">Update Terbaru</span>
                <h2 class="text-3xl font-bold text-slate-900 mt-2">Berita & Tips Keamanan</h2>
            </div>
            <a href="{{ route('berita') }}" class="text-blue-600 font-bold hover:underline text-sm flex items-center gap-1">
                Lihat Semua <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-8">
            @forelse($berita_terbaru as $b)
                <div class="group cursor-pointer">
                    <a href="{{ route('berita.detail', $b->id) }}" class="block">
                        <div class="overflow-hidden rounded-2xl mb-4 h-48 bg-slate-100 flex items-center justify-center shadow-sm">
                            @if($b->foto)
                                <img src="{{ asset('uploads/berita/' . $b->foto) }}" alt="Berita" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            @else
                                <img src="https://images.unsplash.com/photo-1558002038-1055907df827?q=80&w=400" alt="Berita" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                            @endif
                        </div>
                        <span class="text-xs text-slate-400 font-medium">
                            {{ $b->created_at ? $b->created_at->format('d M Y') : date('d M Y') }} • Informasi
                        </span>
                        <h4 class="font-bold text-lg mt-2 text-slate-800 group-hover:text-blue-600 transition truncate">{{ $b->judul }}</h4>
                        <p class="text-slate-500 text-sm mt-2 line-clamp-2 leading-relaxed">{{ Str::limit($b->isi, 100) }}</p>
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

{{-- SECTION 3: INFORMASI LOKASI WORKSHOP (SUDAH DIPERBAIKI TOTAL TANPA ERROR) --}}
<section class="bg-slate-50 py-16 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 md:p-10 grid md:grid-cols-3 gap-8 items-center">
            
            {{-- Kolom Kiri: Teks Informasi Utama --}}
            <div class="space-y-4">
                <div>
                    <span class="text-blue-600 font-bold text-xs uppercase tracking-widest block mb-1">Kunjungi Kami</span>
                    <h3 class="text-3xl font-black text-slate-800 tracking-tight flex items-center gap-2">
                        <i class="fas fa-store text-blue-600"></i> Lokasi Toko
                    </h3>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed text-justify">
                    Butuh duplikat cepat atau konsultasi kunci immobilizer? Datang langsung ke workshop fisik kami untuk pengerjaan instan yang bisa ditunggu langsung di tempat.
                </p>
                <div class="pt-2">
                    <a href="https://maps.google.com" target="_blank" class="inline-flex items-center gap-2 px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl transition shadow-md shadow-blue-100 cursor-pointer">
                        <i class="fas fa-location-arrow"></i> Petunjuk Arah GPS
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan (Lebar 2 Kolom): Kartu Detail Alamat Visual Menggantikan Peta Error --}}
            <div class="md:col-span-2 grid sm:grid-cols-2 gap-4">
                
                {{-- Detail 1 --}}
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <i class="fas fa-map-marked-alt text-base"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm mb-1">Alamat Utama</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Jl. Ps. 17 Agustus, Pajagalan, Kec. Sumenep, Kabupaten Sumenep, Jawa Timur (Area Pasar 17 Agustus).
                        </p>
                    </div>
                </div>

                {{-- Detail 2 --}}
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <i class="fab fa-whatsapp text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm mb-1">Kontak Respon Cepat</h4>
                        <p class="text-xs text-slate-500 leading-relaxed mb-2">Hubungi kami via chat WhatsApp untuk konsultasi masalah kunci.</p>
                        <a href="https://wa.me/6285953827558" target="_blank" class="text-xs font-bold text-emerald-600 hover:underline flex items-center gap-1">
                            Chat Sekarang <i class="fas fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                {{-- Detail 3 --}}
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <i class="fas fa-clock text-base"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm mb-1">Jam Operasional</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Setiap Hari: 07:00 - 21:00 WIB<br>
                            <span class="text-amber-600 font-semibold">(Hari Libur/Tanggal Merah Tetap Buka)</span>
                        </p>
                    </div>
                </div>

                {{-- Detail 4 --}}
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100 flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                        <i class="fas fa-shield-alt text-base"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm mb-1">Jaminan Layanan</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Semua duplikasi pengerjaan dikerjakan menggunakan mesin presisi tinggi serta memiliki garansi fungsi silinder.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Script tambahan halaman home jika diperlukan
</script>
@endpush