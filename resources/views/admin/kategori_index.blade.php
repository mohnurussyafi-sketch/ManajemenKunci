@extends('layouts.admin')
@section('title', 'Kategori & Jasa')

@section('admin_content')
<div class="mb-8">
    <h3 class="text-xl font-black text-slate-800 tracking-tight">Kategori & Spesialisasi Jasa</h3>
    <p class="text-xs text-slate-500 mt-1">Daftar keahlian pengerjaan bengkel kunci yang ditawarkan di halaman depan pelanggan.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex gap-4 items-center">
        <div class="w-10 h-10 rounded-xl bg-slate-900 text-white flex items-center justify-center shrink-0">
            <i class="fas fa-motorcycle text-sm"></i>
        </div>
        <div>
            <h4 class="font-bold text-slate-800 text-sm">Duplikat Kunci Motor & Mobil</h4>
            <p class="text-[11px] text-slate-400 mt-0.5">Pembuatan presisi menggunakan mesin carving laser standar industri.</p>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex gap-4 items-center">
        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <i class="fas fa-microchip text-sm"></i>
        </div>
        <div>
            <h4 class="font-bold text-slate-800 text-sm">Reset & Pemrograman Immobilizer</h4>
            <p class="text-[11px] text-slate-400 mt-0.5">Penyelarasan ulang kode sensor chip remote enkripsi kendaraan roda empat.</p>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex gap-4 items-center">
        <div class="w-10 h-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
            <i class="fas fa-door-open text-sm"></i>
        </div>
        <div>
            <h4 class="font-bold text-slate-800 text-sm">Ekstraksi & Servis Kunci Pintu </h4>
            <p class="text-[11px] text-slate-400 mt-0.5">Pengambilan patahan anak kunci di dalam silinder pintu tanpa merusak rumah kunci.</p>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex gap-4 items-center">
        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <i class="fas fa-vault text-sm"></i>
        </div>
        <div>
            <h4 class="font-bold text-slate-800 text-sm">Buka & Duplikat Kunci Brankas</h4>
            <p class="text-[11px] text-slate-400 mt-0.5">Solusi pembongkaran kode kombinasi rahasia atau pembuatan kunci lemari besi.</p>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex gap-4 items-center">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <i class="fas fa-lock text-sm"></i>
        </div>
        <div>
            <h4 class="font-bold text-slate-800 text-sm">Reparasi Gembok & Master Key</h4>
            <p class="text-[11px] text-slate-400 mt-0.5">Pembuatan satu anak kunci master untuk membuka berbagai macam gembok pengaman.</p>
        </div>
    </div>
</div>
@endsection