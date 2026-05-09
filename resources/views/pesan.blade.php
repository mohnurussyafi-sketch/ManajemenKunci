@extends('layouts.app')

@section('title', 'Buat Pesanan')

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #map { 
        height: 250px; 
        width: 100%; 
        border-radius: 1rem; 
        margin-top: 10px;
        border: 2px solid #f1f5f9;
        z-index: 1;
    }
</style>

<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl shadow-xl p-8 border border-slate-100">
        <h2 class="text-2xl font-bold mb-6 text-slate-800">Formulir Pemesanan Layanan</h2>
        
        <form action="{{ route('pesan.kirim') }}" method="POST" class="space-y-5">
            @csrf
            <!-- Nama -->
            <div>
                <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
                <input type="text" name="nama" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition" placeholder="Masukkan nama Anda" required>
            </div>

            <!-- Tipe Kunci -->
            <div>
                <label class="block text-sm font-semibold mb-2">Tipe Kunci</label>
                <select name="tipe_kunci" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 outline-none transition" required>
                    <option value="">Pilih Tipe Kunci</option>
                    <option value="Rumah Standar">Kunci Rumah Standar</option>
                    <option value="Sepeda Motor">Kunci Sepeda Motor</option>
                    <option value="Mobil Immobilizer">Kunci Mobil (Immobilizer)</option>
                    <option value="Brankas">Kunci Brankas</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>

            <!-- Keluhan -->
            <div>
                <label class="block text-sm font-semibold mb-2">Detail Keluhan</label>
                <textarea name="keluhan" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 outline-none transition" placeholder="Contoh: Kunci patah di dalam lubang..." required></textarea>
            </div>

            <!-- Alamat -->
            <div class="space-y-2">
                <div class="flex justify-between items-center">
                    <label class="block text-sm font-semibold text-slate-700">Lokasi Pengerjaan</label>
                    <button type="button" onclick="getLocation()" class="text-xs text-blue-600 font-bold hover:bg-blue-50 px-2 py-1 rounded-lg transition">
                        <i class="fas fa-crosshairs"></i> Deteksi Lokasi Otomatis
                    </button>
                </div>
    
                <textarea id="alamat" name="alamat" rows="2" 
                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 outline-none transition" 
                placeholder="Klik tombol di atas atau geser pin pada peta..." required></textarea>
            
                    <div id="map"></div>
            </div>

            <!-- No WA -->
            <div>
                <label class="block text-sm font-semibold mb-2">Nomor WhatsApp</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-slate-400">+62</span>
                    <input type="number" name="wa" class="w-full px-14 py-3 rounded-xl border border-slate-200 focus:border-blue-500 outline-none transition" placeholder="8123456789" required>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all duration-300">
                Kirim Pesanan Sekarang
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    <script>
        // 1. Inisialisasi Peta (Default Jakarta)
        const map = L.map('map').setView([-6.200000, 106.816666], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        // 2. Tambahkan Marker (Pin) yang bisa digeser
        const marker = L.marker([-6.200000, 106.816666], { draggable: true }).addTo(map);

        // 3. Fungsi ambil teks alamat dari koordinat
        async function updateAddress(lat, lon) {
            try {
                const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`);
                const data = await response.json();
                document.getElementById('alamat').value = data.display_name || "Alamat tidak ditemukan";
            } catch (e) { console.error(e); }
        }

        // 4. Event saat pin digeser manual
        marker.on('dragend', function() {
            const pos = marker.getLatLng();
            updateAddress(pos.lat, pos.lng);
        });

        // 5. Fungsi Tombol Deteksi Lokasi Otomatis
        function getLocation() {
            if (navigator.geolocation) {
                showToast('Mencari lokasi...', 'success');
                navigator.geolocation.getCurrentPosition((position) => {
                    const { latitude, longitude } = position.coords;
                    map.setView([latitude, longitude], 16);
                    marker.setLatLng([latitude, longitude]);
                    updateAddress(latitude, longitude);
                });
            }
        }
    </script>
@endpush