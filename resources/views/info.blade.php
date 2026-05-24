@extends('layouts.app')
@section('title', 'Informasi Kunci')

@section('content')
<section id="page-info">
    <div class="max-w-4xl mx-auto px-4 py-16">
        <div class="text-center mb-16">
            <h2 class="text-3xl md:text-4xl font-bold mb-4 tracking-tight text-slate-800">Informasi Jenis Kunci</h2>
            <p class="text-slate-600">Pilih kategori kunci di bawah ini untuk melihat detail jenis layanan kami.</p>
        </div>

        <div class="grid gap-6">
            <div onclick="showDetails('rumah')" class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex flex-col md:flex-row gap-6 items-center cursor-pointer hover:border-blue-500 hover:shadow-md transition group">
                <div class="w-20 h-20 bg-blue-100 rounded-2xl flex items-center justify-center text-blue-600 text-3xl group-hover:scale-110 transition">
                    <i class="fas fa-home"></i>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <h4 class="text-xl font-bold mb-2 text-slate-800">Kunci Rumah & Bangunan</h4>
                    <p class="text-slate-500 text-sm">Klik untuk melihat jenis kunci pintu, gembok, dan loker.</p>
                </div>
                <i class="fas fa-chevron-right text-slate-300 group-hover:text-blue-500 transition hidden md:block"></i>
            </div>

            <div onclick="showDetails('mobil')" class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex flex-col md:flex-row gap-6 items-center cursor-pointer hover:border-orange-500 hover:shadow-md transition group">
                <div class="w-20 h-20 bg-orange-100 rounded-2xl flex items-center justify-center text-orange-600 text-3xl group-hover:scale-110 transition">
                    <i class="fas fa-car"></i>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <h4 class="text-xl font-bold mb-2 text-slate-800">Kunci Mobil (Immobilizer)</h4>
                    <p class="text-slate-500 text-sm">Klik untuk melihat detail kunci remote dan sistem keamanan mobil.</p>
                </div>
                <i class="fas fa-chevron-right text-slate-300 group-hover:text-orange-500 transition hidden md:block"></i>
            </div>

            <div onclick="showDetails('motor')" class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex flex-col md:flex-row gap-6 items-center cursor-pointer hover:border-green-500 hover:shadow-md transition group">
                <div class="w-20 h-20 bg-green-100 rounded-2xl flex items-center justify-center text-green-600 text-3xl group-hover:scale-110 transition">
                    <i class="fas fa-motorcycle"></i>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <h4 class="text-xl font-bold mb-2 text-slate-800">Kunci Sepeda Motor</h4>
                    <p class="text-slate-500 text-sm">Klik untuk melihat jenis kunci magnetik, keyless, dan standar motor.</p>
                </div>
                <i class="fas fa-chevron-right text-slate-300 group-hover:text-green-500 transition hidden md:block"></i>
            </div>
        </div>

        <div id="detail-section" class="mt-12 hidden">
            <div class="bg-slate-900 text-white p-8 rounded-3xl shadow-2xl">
                <div class="flex justify-between items-center mb-6">
                    <h3 id="detail-title" class="text-2xl font-bold text-blue-400">Judul Detail</h3>
                    <button onclick="closeDetails()" class="text-slate-400 hover:text-white cursor-pointer"><i class="fas fa-times"></i></button>
                </div>
                <div id="detail-content" class="grid md:grid-cols-2 gap-6 text-slate-300">
                    {{-- Diisi otomatis oleh JavaScript --}}
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
    const dataKunci = {
        rumah: {
            title: "Detail Kunci Rumah",
            items: [
                "<b>Kunci Pin Tumbler:</b> Kunci pintu rumah standar.",
                "<b>Kunci Dimple:</b> Kunci dengan lubang titik-titik (lebih aman).",
                "<b>Gembok (Padlock):</b> Berbagai ukuran untuk pagar atau gudang.",
                "<b>Kunci Master:</b> Satu kunci untuk membuka banyak pintu."
            ]
        },
        mobil: {
            title: "Detail Kunci Mobil",
            items: [
                "<b>Kunci Laser Cut:</b> Kunci dengan jalur ukiran di tengah.",
                "<b>Remote Keyless:</b> Kunci yang menggunakan tombol buka/tutup.",
                "<b>Chip Immobilizer:</b> Kunci dengan sistem sensor keamanan mesin.",
                "<b>Smart Key:</b> Sistem pencet tombol Start/Stop Engine."
            ]
        },
        motor: {
            title: "Detail Kunci Sepeda Motor",
            items: [
                "<b>Kunci Magnetik (Shutter Key):</b> Dilengkapi penutup lubang magnet.",
                "<b>Kunci Motor Standar:</b> Kunci besi tanpa pengaman tambahan.",
                "<b>Smart Key Motor:</b> Sistem Keyless untuk motor modern (NMAX, PCX, dll).",
                "<b>Kunci Cakram:</b> Kunci tambahan untuk keamanan ganda."
            ]
        }
    };

    function showDetails(category) {
        const section = document.getElementById('detail-section');
        const title = document.getElementById('detail-title');
        const content = document.getElementById('detail-content');
        
        const data = dataKunci[category];
        title.innerText = data.title;
        
        content.innerHTML = data.items.map(item => `
            <div class="flex items-start gap-3 bg-slate-800 p-4 rounded-xl border border-slate-700">
                <i class="fas fa-check-circle text-blue-500 mt-1"></i>
                <p class="text-sm">${item}</p>
            </div>
        `).join('');

        section.classList.remove('hidden');
        window.scrollTo({ top: section.offsetTop - 100, behavior: 'smooth' });
    }

    function closeDetails() {
        document.getElementById('detail-section').classList.add('hidden');
    }
</script>
@endpush
@endsection