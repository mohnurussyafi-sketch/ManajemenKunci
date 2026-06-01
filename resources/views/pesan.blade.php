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
            
            <input type="hidden" name="latitude" id="latitude">
            <input type="hidden" name="longitude" id="longitude">

            <div>
                <label class="block text-sm font-semibold mb-2">Nama Lengkap</label>
                <input type="text" name="nama" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition" placeholder="Masukkan nama Anda" required>
            </div>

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

            <div>
                <label class="block text-sm font-semibold mb-2">Detail Keluhan</label>
                <textarea name="keluhan" rows="3" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 outline-none transition" placeholder="Contoh: Kunci patah di dalam lubang..." required></textarea>
            </div>

            <div class="space-y-2">
                <div class="flex justify-between items-center">
                    <label class="block text-sm font-semibold text-slate-700">Lokasi Pengerjaan</label>
                    <button type="button" onclick="getLocation()" class="text-xs text-blue-600 font-bold hover:bg-blue-50 px-2 py-1 rounded-lg transition cursor-pointer">
                        <i class="fas fa-crosshairs"></i> Deteksi Lokasi Otomatis
                    </button>
                </div>
    
                <textarea id="alamat" name="alamat" rows="2" 
                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-500 outline-none transition" 
                placeholder="Klik tombol di atas atau geser pin pada peta..." required></textarea>
            
                <div id="map"></div>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-2">Nomor WhatsApp</label>
                <div class="relative">
                    <span class="absolute left-4 top-3 text-slate-400">+62</span>
                   <input type="tel" name="wa" minlength="10" pattern="[0-9]+" class="w-full px-14 py-3 rounded-xl border border-slate-200 focus:border-blue-500 outline-none transition" placeholder="8123456789" required oninput="this.value = this.value.replace(/[^0-9]/g, '');">
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all duration-300 cursor-pointer">
                Kirim Pesanan Sekarang
            </button>
        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // 1. Inisialisasi Peta (Default koordinat Alun-alun / Pusat Layanan Sumekar)
    // Menggunakan koordinat default -7.0084, 113.8612 (Contoh area Sumenep/Sumekar) atau bisa disesuaikan
    const defaultLat = -7.008400;
    const defaultLng = 113.861200;

    const map = L.map('map').setView([defaultLat, defaultLng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // 2. Tambahkan Marker (Pin) awal
    const marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);
    
    // Set nilai awal koordinat ke input hidden
    document.getElementById('latitude').value = defaultLat;
    document.getElementById('longitude').value = defaultLng;

    // 3. Fungsi memperbarui teks alamat dan mengisi input koordinat
    async function updateAddress(lat, lon) {
        // Isi nilai input hidden koordinat agar terkirim via FORM POST
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lon;

        try {
            const response = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}`);
            const data = await response.json();
            document.getElementById('alamat').value = data.display_name || `Koordinat: ${lat}, ${lon}`;
        } catch (e) { 
            console.error(e); 
            document.getElementById('alamat').value = `Koordinat berhasil dikunci: ${lat}, ${lon}`;
        }
    }

    // 4. Event handler saat pin peta digeser manual oleh pelanggan
    marker.on('dragend', function() {
        const pos = marker.getLatLng();
        updateAddress(pos.lat.toFixed(6), pos.lng.toFixed(6));
    });

    // 5. Fungsi Tombol Deteksi Lokasi GPS Otomatis perangkat
    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((position) => {
                const { latitude, longitude } = position.coords;
                
                // Pindahkan fokus peta dan pin ke lokasi perangkat
                map.setView([latitude, longitude], 16);
                marker.setLatLng([latitude, longitude]);
                
                // Jalankan fungsi simpan koordinat & reverse geocoding alamat
                updateAddress(latitude.toFixed(6), longitude.toFixed(6));
            }, (error) => {
                alert('Gagal mendeteksi lokasi otomatis. Mohon aktifkan GPS atau geser pin peta manual.');
            });
        } else {
            alert('Fitur browser Anda tidak mendukung deteksi lokasi otomatis.');
        }
    }
</script>
@endsection