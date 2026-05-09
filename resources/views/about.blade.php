@extends('layouts.app')

@section('title', 'Tentang Toko KunciMaster')

@section('content')
<section class="max-w-6xl mx-auto px-4 py-16">
    <div class="text-center mb-16 fade-in">
        <span class="text-blue-600 font-bold tracking-widest uppercase text-sm">Profil Usaha</span>
        <h2 class="text-4xl md:text-5xl font-bold mt-2 mb-6 text-slate-900">Mengenal Lebih Dekat <br><span class="text-blue-600">KunciMaster</span></h2>
        <p class="text-slate-600 max-w-2xl mx-auto leading-relaxed">
            KunciMaster adalah bengkel spesialis duplikat kunci yang mengombinasikan keahlian tradisional dengan teknologi digital modern untuk memberikan keamanan maksimal bagi Anda.
        </p>
    </div>

    <div class="grid md:grid-cols-2 gap-16 items-center mb-24">
        <div class="relative">
            <div class="absolute -bottom-6 -right-6 w-64 h-64 bg-blue-100 rounded-full -z-10"></div>
            <div class="rounded-3xl overflow-hidden shadow-2xl border-8 border-white">
                <img src="https://images.unsplash.com/photo-1510127034890-ba27508e9f1c?q=80&w=800" alt="Proses Duplikat Kunci" class="w-full h-[400px] object-cover">
            </div>
            <div class="absolute top-10 -left-8 bg-white p-6 rounded-2xl shadow-xl border border-slate-50 flex items-center gap-4">
                <div class="bg-blue-600 w-12 h-12 rounded-xl flex items-center justify-center text-white text-xl">
                    <i class="fas fa-certificate"></i>
                </div>
                <div>
                    <p class="text-sm font-bold">Terverifikasi</p>
                    <p class="text-xs text-slate-500">Ahli Kunci Berlisensi</p>
                </div>
            </div>
        </div>
        
        <div class="space-y-6">
            <h3 class="text-3xl font-bold text-slate-800">Solusi Kunci Anda Sejak 2020</h3>
            <p class="text-slate-600 leading-relaxed">
                Bermula dari toko kecil di pinggir jalan, KunciMaster kini telah berkembang menjadi pusat layanan kunci digital di Indonesia. Kami memahami bahwa kunci bukan sekadar besi, melainkan gerbang pertama keamanan properti dan kendaraan Anda.
            </p>
            
            <div class="space-y-4">
                <div class="flex items-start gap-4">
                    <div class="mt-1 bg-green-100 text-green-600 p-2 rounded-lg text-xs"><i class="fas fa-check"></i></div>
                    <div>
                        <h4 class="font-bold">Mesin CNC Presisi</h4>
                        <p class="text-sm text-slate-500">Kami menggunakan mesin pemotong otomatis untuk akurasi 99.9% sesuai kunci asli.</p>
                    </div>
                </div>
                <div class="flex items-start gap-4">
                    <div class="mt-1 bg-green-100 text-green-600 p-2 rounded-lg text-xs"><i class="fas fa-check"></i></div>
                    <div>
                        <h4 class="font-bold">Layanan Panggilan (On-Call)</h4>
                        <p class="text-sm text-slate-500">Kunci hilang di lokasi? Teknisi kami siap datang ke tempat Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-slate-900 rounded-[3rem] p-12 text-white">
        <div class="text-center mb-12">
            <h3 class="text-2xl font-bold">Kenapa Harus di Toko Kami?</h3>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center space-y-3">
                <div class="text-blue-400 text-3xl mb-4"><i class="fas fa-shield-alt"></i></div>
                <h4 class="text-xl font-bold">Garansi Ulang</h4>
                <p class="text-slate-400 text-sm">Jika kunci tidak pas atau macet, kami buatkan baru gratis tanpa biaya tambahan.</p>
            </div>
            <div class="text-center space-y-3">
                <div class="text-blue-400 text-3xl mb-4"><i class="fas fa-microchip"></i></div>
                <h4 class="text-xl font-bold">Spesialis Immobilizer</h4>
                <p class="text-slate-400 text-sm">Ahli dalam memprogram chip kunci mobil modern (Smart Key & Remote).</p>
            </div>
            <div class="text-center space-y-3">
                <div class="text-blue-400 text-3xl mb-4"><i class="fas fa-wallet"></i></div>
                <h4 class="text-xl font-bold">Harga Transparan</h4>
                <p class="text-slate-400 text-sm">Biaya pengerjaan jujur dan kompetitif sesuai dengan tingkat kesulitan.</p>
            </div>
        </div>
    </div>
</section>
@endsection