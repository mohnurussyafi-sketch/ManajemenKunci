@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

{{-- ============================================================
     INLINE STYLES — animasi langsung di sini, pasti terbaca
============================================================ --}}
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(32px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInLeft {
        from { opacity: 0; transform: translateX(-36px); }
        to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes fadeInRight {
        from { opacity: 0; transform: translateX(36px); }
        to   { opacity: 1; transform: translateX(0); }
    }
    @keyframes floatOuter {
        0%, 100% { transform: translateY(0px)   rotate(3deg);  }
        50%       { transform: translateY(-14px) rotate(3deg);  }
    }
    @keyframes floatInner {
        0%, 100% { transform: translateY(0px)   rotate(-3deg); }
        50%       { transform: translateY(-14px) rotate(-3deg); }
    }
    @keyframes shimmerText {
        0%   { background-position: -200% center; }
        100% { background-position:  200% center; }
    }
    @keyframes pulseBadge {
        0%, 100% { box-shadow: 0 0 0 0   rgba(59,130,246,0.45); }
        50%       { box-shadow: 0 0 0 10px rgba(59,130,246,0);    }
    }

    /* ---------- HERO ---------- */
    .anim-badge {
        animation: fadeInUp 0.6s ease 0.1s both,
                   pulseBadge 2.8s ease-in-out 1s infinite;
    }
    .anim-h1    { animation: fadeInLeft 0.7s ease 0.25s both; }
    .anim-desc  { animation: fadeInLeft 0.7s ease 0.45s both; }
    .anim-cta   { animation: fadeInLeft 0.7s ease 0.65s both; }

    .anim-card-wrap { animation: fadeInRight 0.8s ease 0.3s both; }
    .anim-outer-box { animation: floatOuter 4.5s ease-in-out infinite; }
    .anim-inner-card{ animation: floatInner 4.5s ease-in-out infinite; }

    /* shimmer pada span biru */
    .shimmer-blue {
        background: linear-gradient(90deg, #1d4ed8 0%, #60a5fa 50%, #1d4ed8 100%);
        background-size: 200% auto;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        animation: shimmerText 3s linear infinite;
    }

    /* hero image zoom */
    .anim-inner-card img {
        transition: transform 0.55s ease;
    }
    .anim-inner-card:hover img { transform: scale(1.06); }

    /* CTA button lift */
    .anim-cta a {
        transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        display: inline-flex;
    }
    .anim-cta a:hover {
        transform: translateY(-4px);
        box-shadow: 0 14px 30px -6px rgba(15,23,42,0.22);
    }
    .anim-cta a:active { transform: translateY(0); }

    /* ---------- SCROLL REVEAL ---------- */
    .sv {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 0.65s ease, transform 0.65s ease;
    }
    .sv.on { opacity: 1; transform: translateY(0); }

    /* ---------- NEWS SECTION BACKGROUND ---------- */
    .berita-section {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
        position: relative;
        overflow: hidden;
    }
    .berita-section::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 60% 50% at 20% 30%, rgba(59,130,246,0.18) 0%, transparent 70%),
            radial-gradient(ellipse 40% 60% at 80% 70%, rgba(99,102,241,0.15) 0%, transparent 70%);
        pointer-events: none;
    }
    /* floating orbs */
    .berita-orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(60px);
        pointer-events: none;
        animation: orbFloat 8s ease-in-out infinite;
    }
    .berita-orb-1 {
        width: 320px; height: 320px;
        background: rgba(59,130,246,0.12);
        top: -80px; left: -60px;
        animation-delay: 0s;
    }
    .berita-orb-2 {
        width: 250px; height: 250px;
        background: rgba(99,102,241,0.10);
        bottom: -40px; right: 10%;
        animation-delay: 3s;
    }
    .berita-orb-3 {
        width: 180px; height: 180px;
        background: rgba(6,182,212,0.08);
        top: 40%; left: 50%;
        animation-delay: 5s;
    }
    @keyframes orbFloat {
        0%, 100% { transform: translateY(0) scale(1); }
        50%       { transform: translateY(-20px) scale(1.05); }
    }

    /* section header */
    .berita-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(59,130,246,0.15);
        border: 1px solid rgba(59,130,246,0.3);
        backdrop-filter: blur(8px);
        color: #93c5fd;
        padding: 6px 16px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
    }
    .berita-label::before {
        content: '';
        width: 6px; height: 6px;
        background: #60a5fa;
        border-radius: 50%;
        animation: pulseBadge 1.8s ease-in-out infinite;
    }

    /* ---------- GLASSMORPHISM NEWS CARDS ---------- */
    .news-card {
        background: rgba(255,255,255,0.06);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255,255,255,0.12);
        border-radius: 20px;
        overflow: hidden;
        transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease, background 0.35s ease;
        position: relative;
    }
    .news-card::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.07) 0%, transparent 60%);
        border-radius: inherit;
        pointer-events: none;
        opacity: 0;
        transition: opacity 0.35s ease;
    }
    .news-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 30px 60px -15px rgba(0,0,0,0.5), 0 0 0 1px rgba(99,130,246,0.3);
        border-color: rgba(99,130,246,0.4);
        background: rgba(255,255,255,0.10);
    }
    .news-card:hover::before { opacity: 1; }

    /* card image wrapper */
    .news-card-img {
        position: relative;
        overflow: hidden;
        height: 200px;
    }
    .news-card-img img {
        width: 100%; height: 100%;
        object-fit: cover;
        transition: transform 0.55s ease;
    }
    .news-card:hover .news-card-img img { transform: scale(1.1); }

    /* image overlay gradient */
    .news-card-img::after {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15,23,42,0.7) 0%, transparent 50%);
        pointer-events: none;
    }

    /* category badge on image */
    .news-cat-badge {
        position: absolute;
        top: 12px; left: 12px;
        z-index: 2;
        background: rgba(59,130,246,0.85);
        backdrop-filter: blur(6px);
        color: #fff;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        padding: 4px 10px;
        border-radius: 999px;
        border: 1px solid rgba(255,255,255,0.2);
    }

    /* card body */
    .news-card-body {
        padding: 20px;
    }
    .news-card-date {
        font-size: 11px;
        color: rgba(148,163,184,0.8);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 10px;
    }
    .news-card-date i { color: #60a5fa; font-size: 10px; }
    .news-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #f1f5f9;
        line-height: 1.45;
        margin-bottom: 10px;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        transition: color 0.2s ease;
    }
    .news-card:hover .news-card-title { color: #93c5fd; }
    .news-card-excerpt {
        font-size: 13px;
        color: rgba(148,163,184,0.75);
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        margin-bottom: 16px;
    }
    .news-card-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        font-weight: 700;
        color: #60a5fa;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        transition: gap 0.2s ease, color 0.2s ease;
    }
    .news-card-link i { font-size: 10px; transition: transform 0.2s ease; }
    .news-card:hover .news-card-link { gap: 10px; color: #93c5fd; }
    .news-card:hover .news-card-link i { transform: translateX(3px); }

    /* "Lihat Semua" button style for dark bg */
    .berita-lihat-semua {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255,255,255,0.08);
        border: 1px solid rgba(255,255,255,0.15);
        backdrop-filter: blur(8px);
        color: #cbd5e1;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 20px;
        border-radius: 12px;
        transition: background 0.25s ease, border-color 0.25s ease, color 0.25s ease, transform 0.2s ease;
    }
    .berita-lihat-semua:hover {
        background: rgba(59,130,246,0.2);
        border-color: rgba(59,130,246,0.4);
        color: #93c5fd;
        transform: translateY(-2px);
    }
    .berita-lihat-semua i { transition: transform 0.2s ease; }
    .berita-lihat-semua:hover i { transform: translateX(4px); }

    /* ---------- LOKASI CARDS ---------- */
    .lok-card {
        transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
    }
    .lok-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 34px -8px rgba(15,23,42,0.11);
        border-color: #bfdbfe !important;
    }
    .lok-icon { transition: transform 0.3s ease; }
    .lok-card:hover .lok-icon {
        transform: rotate(-10deg) scale(1.18);
    }

    /* GPS button */
    .gps-btn {
        transition: transform 0.2s ease, background-color 0.2s ease;
        position: relative; overflow: hidden;
    }
    .gps-btn:hover { transform: translateY(-3px); }

    /* Arrow link */
    .arrow-link i { transition: transform 0.2s ease; }
    .arrow-link:hover i { transform: translateX(5px); }

    /* heading underline slide */
    .hline {
        display: inline-block;
        position: relative;
    }
    .hline::after {
        content: '';
        position: absolute;
        bottom: -4px; left: 0;
        width: 0; height: 3px;
        background: #2563eb;
        border-radius: 2px;
        transition: width 0.55s ease;
    }
    .hline.on::after { width: 100%; }
</style>

{{-- SECTION 1: HERO BANNER --}}
<section id="page-home">
    <div class="max-w-7xl mx-auto px-4 pt-4 pb-12 md:pt-8 md:pb-24">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="space-y-8">
                <span class="anim-badge bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-bold tracking-wide uppercase italic inline-block">
                    #1 Spesialis Duplikat Kunci
                </span>
                <h1 class="anim-h1 text-5xl md:text-7xl font-extrabold leading-tight text-slate-900">Keamanan Anda, <br><span class="shimmer-blue">Keahlian Kami.</span></h1>
                <p class="anim-desc text-lg text-slate-600 leading-relaxed max-w-md">Layanan duplikat kunci profesional dengan peralatan modern untuk hasil yang presisi dan tahan lama.</p>
                <div class="anim-cta flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('pesan') }}" class="bg-slate-900 text-white px-8 py-4 rounded-2xl font-bold flex items-center justify-center gap-2 hover:bg-slate-800 transition shadow-lg shadow-slate-200">
                        Mulai Pemesanan <i class="fas fa-arrow-right text-sm"></i>
                    </a>
                    <a href="{{ route('info') }}" class="border border-slate-200 bg-white px-8 py-4 rounded-2xl font-bold hover:bg-slate-50 transition text-center text-slate-700">
                        Pelajari Jenis Kunci
                    </a>
                </div>
            </div>
            <div class="anim-card-wrap relative">
                <div class="anim-outer-box bg-blue-600/10 rounded-3xl p-8">
                    <div class="anim-inner-card bg-white p-6 rounded-2xl shadow-xl border border-slate-100">
                        <img src="https://images.unsplash.com/photo-1582139329536-e7284fece509?q=80&w=800&auto=format&fit=crop" alt="Foto Kunci" class="rounded-xl mb-4 w-full h-64 object-cover">
                        <h3 class="font-bold text-xl text-slate-800">Presisi Mesin CNC</h3>
                        <p class="text-slate-500 text-sm mt-1">Kami menggunakan teknologi pemotongan terbaru untuk memastikan setiap kunci berfungsi sempurna.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECTION 2: BERITA & TIPS — Card Grid Modern Glassmorphism --}}
<section class="berita-section py-16 border-t border-slate-800">
    {{-- Floating orbs background --}}
    <div class="berita-orb berita-orb-1"></div>
    <div class="berita-orb berita-orb-2"></div>
    <div class="berita-orb berita-orb-3"></div>

    <div class="max-w-7xl mx-auto px-4 relative z-10">

        {{-- Header --}}
        <div class="sv flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-10">
            <div>
                <span class="berita-label mb-3 inline-flex">Update Terbaru</span>
                <h2 class="text-3xl md:text-4xl font-extrabold text-white mt-3 hline">
                    Berita & Tips <span style="color:#60a5fa">Keamanan</span>
                </h2>
            </div>
            <a href="{{ route('berita') }}" class="berita-lihat-semua shrink-0">
                Lihat Semua <i class="fas fa-arrow-right text-xs"></i>
            </a>
        </div>

        {{-- Card Grid --}}
        <div class="grid md:grid-cols-3 gap-6">
            @forelse($berita_terbaru as $b)
                <a href="{{ route('berita.detail', $b->id) }}"
                   class="news-card sv block"
                   style="transition-delay: {{ $loop->index * 130 }}ms">

                    {{-- Image --}}
                    <div class="news-card-img">
                        <span class="news-cat-badge">Informasi</span>
                        @if($b->foto)
                            <img src="{{ asset('uploads/berita/' . $b->foto) }}" alt="Berita">
                        @else
                            <img src="https://images.unsplash.com/photo-1558002038-1055907df827?q=80&w=400" alt="Berita">
                        @endif
                    </div>

                    {{-- Body --}}
                    <div class="news-card-body">
                        <div class="news-card-date">
                            <i class="fas fa-calendar-alt"></i>
                            {{ $b->created_at ? $b->created_at->format('d M Y') : date('d M Y') }}
                        </div>
                        <h4 class="news-card-title">{{ $b->judul }}</h4>
                        <p class="news-card-excerpt">{{ Str::limit($b->isi, 100) }}</p>
                        <span class="news-card-link">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-16 sv">
                    <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-newspaper text-2xl text-slate-400"></i>
                    </div>
                    <p class="text-slate-400 italic text-sm">Belum ada berita yang diterbitkan.</p>
                </div>
            @endforelse
        </div>

    </div>
</section>

{{-- SECTION 3: INFORMASI LOKASI WORKSHOP --}}
<section class="bg-slate-50 py-16 border-t border-slate-100">
    <div class="max-w-7xl mx-auto px-4">
        <div class="sv bg-white rounded-3xl shadow-sm border border-slate-100 p-6 md:p-10 grid md:grid-cols-3 gap-8 items-center">

            {{-- Kolom Kiri --}}
            <div class="space-y-4">
                <div>
                    <span class="text-blue-600 font-bold text-xs uppercase tracking-widest block mb-1">Kunjungi Kami</span>
                    <h3 class="text-3xl font-black text-slate-800 tracking-tight flex items-center gap-2 hline">
                        <i class="fas fa-store text-blue-600"></i> Lokasi Toko
                    </h3>
                </div>
                <p class="text-slate-500 text-sm leading-relaxed text-justify">
                    Butuh duplikat cepat atau konsultasi kunci immobilizer? Datang langsung ke workshop fisik kami untuk pengerjaan instan yang bisa ditunggu langsung di tempat.
                </p>
                <div class="pt-2">
                    <a href="https://maps.google.com" target="_blank" class="gps-btn inline-flex items-center gap-2 px-6 py-3.5 bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs rounded-xl transition shadow-md shadow-blue-100 cursor-pointer">
                        <i class="fas fa-location-arrow"></i> Petunjuk Arah GPS
                    </a>
                </div>
            </div>

            {{-- Kolom Kanan --}}
            <div class="md:col-span-2 grid sm:grid-cols-2 gap-4">

                <div class="lok-card bg-slate-50 p-6 rounded-2xl border border-slate-100 flex gap-4 items-start">
                    <div class="lok-icon w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
                        <i class="fas fa-map-marked-alt text-base"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm mb-1">Alamat Utama</h4>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Jl. Ps. 17 Agustus, Pajagalan, Kec. Sumenep, Kabupaten Sumenep, Jawa Timur (Area Pasar 17 Agustus).
                        </p>
                    </div>
                </div>

                <div class="lok-card bg-slate-50 p-6 rounded-2xl border border-slate-100 flex gap-4 items-start">
                    <div class="lok-icon w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <i class="fab fa-whatsapp text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-800 text-sm mb-1">Kontak Respon Cepat</h4>
                        <p class="text-xs text-slate-500 leading-relaxed mb-2">Hubungi kami via chat WhatsApp untuk konsultasi masalah kunci.</p>
                        <a href="https://wa.me/6285953827558" target="_blank" class="text-xs font-bold text-emerald-600 hover:underline flex items-center gap-1 arrow-link">
                            Chat Sekarang <i class="fas fa-chevron-right text-[10px]"></i>
                        </a>
                    </div>
                </div>

                <div class="lok-card bg-slate-50 p-6 rounded-2xl border border-slate-100 flex gap-4 items-start">
                    <div class="lok-icon w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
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

                <div class="lok-card bg-slate-50 p-6 rounded-2xl border border-slate-100 flex gap-4 items-start">
                    <div class="lok-icon w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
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

{{-- INLINE SCRIPT — scroll reveal & heading underline --}}
<script>
(function () {
    // Scroll reveal
    var svEls = document.querySelectorAll('.sv');
    var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) {
                entry.target.classList.add('on');
                // trigger heading underline jika ada di dalam elemen ini
                var hl = entry.target.querySelector('.hline');
                if (hl) { setTimeout(function(){ hl.classList.add('on'); }, 200); }
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    svEls.forEach(function (el) { observer.observe(el); });

    // heading underline yang berdiri sendiri (bukan di dalam .sv)
    document.querySelectorAll('.hline').forEach(function (el) {
        if (el.closest('.sv')) return; // sudah ditangani di atas
        var obs2 = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    e.target.classList.add('on');
                    obs2.unobserve(e.target);
                }
            });
        }, { threshold: 0.5 });
        obs2.observe(el);
    });
})();
</script>

@endsection