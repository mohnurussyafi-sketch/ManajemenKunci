@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')
<section id="page-about" class="py-16 bg-slate-50">
    <div class="max-w-5xl mx-auto px-4">
        
        {{-- Header Section --}}
        <div class="text-center mb-16">
            <span class="text-blue-600 font-semibold tracking-widest uppercase text-xs">Profil Kami</span>
            <h2 class="text-4xl md:text-5xl font-extrabold mb-6 text-slate-900 tracking-tight">Tentang Sumekar Kunci</h2>
            <div class="w-20 h-1.5 bg-blue-600 mx-auto rounded-full mb-6"></div>
            <p class="text-slate-600 max-w-lg mx-auto text-lg leading-relaxed">
                Kami adalah penyedia layanan ahli kunci profesional yang berdedikasi tinggi untuk memberikan solusi keamanan terbaik bagi kendaraan, hunian, dan bisnis Anda.
            </p>
        </div>

        {{-- Main Content Card --}}
        <div class="bg-white rounded-[2rem] p-6 md:p-12 shadow-xl shadow-slate-200/50 border border-slate-100 grid md:grid-cols-2 gap-12 items-center mb-12">
            <div class="space-y-6">
                <div class="inline-block p-3 bg-blue-50 text-blue-600 rounded-2xl">
                    <i class="fas fa-shield-alt text-2xl"></i>
                </div>
                <h3 class="text-2xl font-bold text-slate-900">Kombinasi Pengalaman & Teknologi</h3>
                <div class="space-y-4 text-slate-600 leading-relaxed text-justify">
                    <p>
                        Didirikan dengan komitmen melayani masyarakat, Sumekar Kunci menangani berbagai keluhan mulai dari duplikasi kunci kuno, kunci patah, hingga pemrograman ulang chip sistem remote pintar modern seperti <span class="font-semibold text-slate-800">Smart Key</span> dan <span class="font-semibold text-slate-800">Immobilizer</span> mobil masa kini.
                    </p>
                    <p>
                        Kami selalu memastikan bahwa setiap pengerjaan dilakukan dengan presisi tinggi menggunakan mesin potong digital terstandarisasi demi menjaga kecocokan pola silinder kunci Anda secara awet.
                    </p>
                </div>
            </div>
            
            <div class="relative">
                <div class="absolute -inset-4 bg-blue-600/10 rounded-[2rem] rotate-3"></div>
                <div class="relative rounded-[1.5rem] overflow-hidden shadow-2xl h-80">
                    <img src="https://images.unsplash.com/photo-1558002038-1055907df827?q=80&w=600" alt="Workshop Toko" class="w-full h-full object-cover transform hover:scale-105 transition duration-700">
                </div>
            </div>
        </div>

        {{-- Location Section --}}
        <div class="max-w-3xl mx-auto bg-slate-900 rounded-[2rem] p-8 md:p-12 text-center text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 p-16 bg-blue-600 rounded-full blur-3xl opacity-20 translate-x-1/2 -translate-y-1/2"></div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 bg-blue-600 text-white rounded-2xl flex items-center justify-center text-2xl mx-auto mb-6 shadow-lg shadow-blue-900/50">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 tracking-tight">Lokasi Workshop Kami</h3>
                <p class="text-slate-300 mb-8 leading-relaxed max-w-sm mx-auto">
                    Jl. Ps. 17 Agustus, Pajagalan, Kec. Sumenep, Kabupaten Sumenep, Jawa Timur <br><span class="text-blue-400 font-medium">(Area Pasar 17 Agustus)</span>
                </p>
                
                <a href="https://maps.google.com/?q=Jl.+Ps.+17+Agustus,+Pajagalan,+Sumenep" target="_blank" class="inline-flex items-center gap-2 px-8 py-4 bg-white hover:bg-slate-100 text-slate-900 font-bold text-sm rounded-full transition-all hover:scale-105 shadow-xl">
                    <i class="fas fa-directions"></i> Buka di Google Maps
                </a>
            </div>
        </div>

    </div>
</section>
@endsection