@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')
<section id="page-about" class="pb-16">
    <div class="max-w-4xl mx-auto px-4 py-16">
        
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 tracking-tight text-slate-800">Tentang Sumekar Kunci</h2>
            <p class="text-slate-600 max-w-xl mx-auto">Kami adalah penyedia layanan ahli kunci profesional yang berdedikasi tinggi untuk memberikan solusi keamanan terbaik bagi kendaraan, hunian, dan bisnis Anda.</p>
        </div>

        <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-sm grid md:grid-cols-2 gap-8 items-center mb-16">
            <div class="space-y-4">
                <h3 class="text-xl font-bold text-slate-800">Kombinasi Pengalaman & Teknologi</h3>
                <p class="text-slate-500 text-sm leading-relaxed text-justify">
                    Didirikan dengan komitmen melayani masyarakat, Sumekar Kunci menangani berbagai keluhan mulai dari duplikasi kunci kuno, kunci patah, hingga pemrograman ulang chip sistem remote pintar modern seperti kunci pintar (Smart Key) dan Immobilizer mobil masa kini.
                </p>
                <p class="text-slate-500 text-sm leading-relaxed text-justify">
                    Kami selalu memastikan bahwa setiap pengerjaan dikerjakan dengan presisi tinggi menggunakan mesin potong digital terstandarisasi demi menjaga kecocokan pola silinder kunci Anda secara awet.
                </p>
            </div>
            <div class="rounded-2xl overflow-hidden shadow-md h-64">
                <img src="https://images.unsplash.com/photo-1558002038-1055907df827?q=80&w=600" alt="Workshop Toko" class="w-full h-full object-cover">
            </div>
        </div>

        <hr class="border-slate-200 my-12">

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6 md:p-8 text-center">
            <div class="w-16 h-16 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <h3 class="text-2xl font-bold text-slate-800 tracking-tight mb-2">Lokasi Workshop Kami</h3>
            <p class="text-slate-500 text-sm max-w-md mx-auto mb-6">
                Jl. Ps. 17 Agustus, Pajagalan, Kec. Sumenep, Kabupaten Sumenep, Jawa Timur (Area Pasar 17 Agustus).
            </p>
            
            <a href="https://maps.google.com/?q=Jl.+Ps.+17+Agustus,+Pajagalan,+Sumenep" target="_blank" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm rounded-xl transition shadow-md shadow-blue-100 cursor-pointer">
                <i class="fas fa-directions"></i> Klik untuk Petunjuk Rute Jalan
            </a>
        </div>

    </div>
</section>
@endsection