@extends('layouts.app')

@section('title', 'Tentang Kami - Sumekar Kunci')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-20">
    <div class="text-center mb-16">
        <h1 class="text-4xl font-extrabold text-slate-900 mb-4">Tentang Sumekar<span class="text-blue-600">Kunci</span></h1>
        <p class="text-slate-500 max-w-2xl mx-auto">Solusi terpercaya untuk segala permasalahan kunci Anda di Sumenep dan sekitarnya.</p>
    </div>

    <div class="grid md:grid-cols-2 gap-12 items-center">
        <div>
            <img src="https://images.unsplash.com/photo-1582139329536-e7284fece509?q=80&w=800" alt="Toko Kami" class="rounded-[2rem] shadow-2xl">
        </div>
        <div class="space-y-6 text-slate-600 leading-relaxed">
            <h2 class="text-2xl font-bold text-slate-800">Dedikasi Untuk Keamanan Anda</h2>
            <p>
                Sumekar Kunci hadir sebagai penyedia layanan ahli kunci profesional yang mengutamakan kecepatan, ketepatan, dan kejujuran. Kami memahami betapa pentingnya akses keamanan bagi kendaraan dan hunian Anda.
            </p>
            <p>
                Dengan peralatan modern dan tenaga ahli berpengalaman, kami melayani duplikat kunci, perbaikan kunci remote mobil, hingga layanan darurat 24 jam untuk kunci yang hilang atau tertinggal di dalam.
            </p>
            <div class="pt-4">
                <a href="{{ route('pesan') }}" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-100">
                    Gunakan Layanan Kami
                </a>
            </div>
        </div>
    </div>
</div>
@endsection