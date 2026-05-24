@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-24 px-4"> 
    <h2 class="text-2xl font-bold mb-8 text-slate-800">Status & Pembayaran Pesanan Saya</h2>
    
    {{-- Notifikasi Flash Pesan Sukses / Gagal --}}
    @if(session('success'))
        <div class="mb-4 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-xl text-sm font-medium flex items-center gap-2">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium flex items-center gap-2">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif
    
    @forelse($user_pesanan as $p)
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 mb-4 overflow-hidden transition-all duration-300 hover:border-blue-300 hover:shadow-md">
        
        {{-- BAGIAN ATAS: Informasi Order & Status Kerja Murni --}}
        <div class="p-6 border-b border-slate-100 bg-white">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center text-blue-600">
                        <i class="fas fa-file-invoice text-lg"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <h4 class="font-bold text-slate-800">Order #{{ $p->id }}</h4>
                            <span class="text-[11px] bg-slate-100 px-2 py-0.5 rounded text-slate-600 font-medium">{{ $p->tipe_kunci }}</span>
                        </div>
                        <p class="text-slate-400 text-xs mt-0.5">{{ $p->created_at->format('d M Y, H:i') }} WIB</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        @if($p->status == 'pending')
                            <div class="text-amber-600 font-bold text-xs flex items-center gap-1.5 bg-amber-50 px-3 py-1 rounded-lg">
                                <i class="fas fa-clock"></i> Menunggu Konfirmasi
                            </div>
                        @elseif($p->status == 'menunggu_persetujuan')
                            <div class="text-indigo-600 font-bold text-xs flex items-center gap-1.5 bg-indigo-50 px-3 py-1 rounded-lg animate-pulse">
                                <i class="fas fa-handshake"></i> Menunggu Persetujuan Harga
                            </div>
                        @elseif($p->status == 'diterima')
                            <div class="text-blue-600 font-bold text-xs flex items-center gap-1.5 bg-blue-50 px-3 py-1 rounded-lg">
                                <i class="fas fa-tools"></i> Sedang Diproses
                            </div>
                        @elseif($p->status == 'selesai')
                            <div class="text-emerald-600 font-bold text-xs flex items-center gap-1.5 bg-emerald-50 px-3 py-1 rounded-lg">
                                <i class="fas fa-check-double"></i> Pesanan Selesai
                            </div>
                        @else
                            <div class="text-red-600 font-bold text-xs flex items-center gap-1.5 bg-red-50 px-3 py-1 rounded-lg">
                                <i class="fas fa-times-circle"></i> Pesanan Ditolak/Batal
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            
            {{-- Detail Keluhan & Alamat Rumah Pelanggan --}}
            <div class="mt-4 pt-3 border-t border-slate-100 text-xs text-slate-600 space-y-1">
                <p><strong>Keluhan:</strong> {{ $p->keluhan }}</p>
                <p><strong>Lokasi:</strong> {{ $p->alamat }}</p>
                @if($p->metode_pembayaran)
                    <p><strong>Metode Pembayaran Pilihan:</strong> <span class="text-slate-900 font-semibold">{{ $p->metode_pembayaran }}</span></p>
                @endif
            </div>

            {{-- Panel Konfirmasi Persetujuan Harga --}}
            @if($p->status === 'menunggu_persetujuan')
                <div class="mt-4 p-4 bg-indigo-50/50 border border-indigo-100 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-xs text-indigo-900 font-bold flex items-center gap-1.5">
                            <i class="fas fa-info-circle text-indigo-500"></i> Penawaran Estimasi Biaya
                        </p>
                        <p class="text-slate-600 text-xs mt-1">Admin menawarkan harga pengerjaan sebesar <strong class="text-indigo-700 text-sm font-black">Rp {{ number_format($p->nominal_pembayaran, 0, ',', '.') }}</strong>. Silakan tinjau kembali.</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <form action="{{ route('pesanan.respon_harga', $p->id) }}" method="POST" class="m-0">
                            @csrf
                            <input type="hidden" name="aksi" value="setuju">
                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-3 py-2 rounded-xl transition shadow-sm cursor-pointer flex items-center gap-1">
                                <i class="fas fa-check"></i> Setujui & Proses
                            </button>
                        </form>

                        <form action="{{ route('pesanan.respon_harga', $p->id) }}" method="POST" class="m-0" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan/menolak penawaran biaya pesanan ini?')">
                            @csrf
                            <input type="hidden" name="aksi" value="tolak">
                            <button type="submit" class="bg-white hover:bg-red-50 text-red-600 border border-red-200 text-xs font-bold px-3 py-2 rounded-xl transition cursor-pointer flex items-center gap-1">
                                <i class="fas fa-times"></i> Tolak
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        {{-- BAGIAN BAWAH: Integrasi Sistem Pembayaran Mandiri --}}
        <div class="bg-slate-50/50 px-6 py-4 grid sm:grid-cols-2 gap-4 items-center border-t border-slate-100">
            <div>
                <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider">Total Tagihan</span>
                
                @if(!is_null($p->nominal_pembayaran) && $p->nominal_pembayaran > 0)
                    <div class="flex items-center gap-3 mt-0.5">
                        <p class="text-base font-black text-slate-800">Rp {{ number_format($p->nominal_pembayaran, 0, ',', '.') }}</p>
                        
                        <span class="text-[10px] font-black uppercase px-2 py-0.5 rounded
                            @if($p->status_pembayaran == 'Lunas') bg-emerald-50 text-emerald-600
                            @elseif($p->bukti_pembayaran) bg-blue-50 text-blue-600
                            @elseif($p->status_pembayaran == 'Menunggu Konfirmasi') bg-blue-50 text-blue-600
                            @elseif($p->status_pembayaran == 'Dibatalkan Pelanggan') bg-red-50 text-red-600
                            @else bg-amber-50 text-amber-600 @endif">
                            @if($p->status_pembayaran == 'Lunas')
                                Lunas
                            @elseif($p->bukti_pembayaran)
                                Menunggu Verifikasi Bukti
                            @else
                                {{ $p->status_pembayaran ?? 'Menunggu Pembayaran' }}
                            @endif
                        </span>
                    </div>
                @else
                    <p class="text-xs text-amber-600 font-medium italic mt-0.5">
                        <i class="fas fa-hourglass-half mr-1 text-[10px]"></i> Menunggu review harga dari admin bengkel
                    </p>
                @endif
            </div>

            <div class="sm:text-right">
                {{-- Form Pilihan Metode Pembayaran --}}
                @if($p->status === 'diterima' && !$p->bukti_pembayaran && $p->status_pembayaran !== 'Lunas')
                    <form action="{{ route('pesanan.bayar', $p->id) }}" method="POST" class="flex flex-col sm:flex-row gap-2 justify-end m-0">
                        @csrf
                        <select name="metode_pembayaran" data-id="{{ $p->id }}" class="metode-pembayaran-select text-xs p-2 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 min-w-[160px]" required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="QRIS" {{ strtolower($p->metode_pembayaran) == 'qris' ? 'selected' : '' }}>QRIS (Scan Otomatis)</option>
                            <option value="Transfer Bank" {{ $p->metode_pembayaran == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank (BCA)</option>
                            <option value="Tunai di Toko" {{ $p->metode_pembayaran == 'Tunai di Toko' ? 'selected' : '' }}>Bayar Tunai di Workshop</option>
                        </select>
                        <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-xl text-xs font-bold transition cursor-pointer shadow-sm">
                            Konfirmasi Pilihan
                        </button>
                    </form>
                @elseif($p->status === 'menunggu_persetujuan')
                    <span class="inline-flex items-center text-[11px] font-bold text-indigo-600 bg-indigo-50 px-2.5 py-1 rounded-md">
                        <i class="fas fa-exclamation-circle mr-1.5"></i> Selesaikan persetujuan tarif di atas
                    </span>
                @elseif($p->bukti_pembayaran && $p->status_pembayaran !== 'Lunas')
                    <span class="inline-flex items-center text-[11px] font-bold text-blue-600 bg-blue-50 px-2.5 py-1 rounded-md animate-pulse">
                        <i class="fas fa-spinner fa-spin mr-1.5"></i> Bukti Terkirim, Menunggu Verifikasi Admin
                    </span>
                @elseif($p->status_pembayaran == 'Lunas')
                    <span class="inline-flex items-center text-[11px] font-bold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md">
                        <i class="fas fa-check-circle mr-1.5"></i> Pembayaran Selesai & Sah
                    </span>
                @elseif($p->status == 'ditolak')
                    <span class="text-red-500 text-xs font-medium italic">Pesanan dibatalkan/ditolak</span>
                @else
                    <span class="text-slate-400 text-xs italic">Menunggu penetapan pengerjaan</span>
                @endif
            </div>
        </div>

        {{-- FITUR TAMBAHAN: Instruksi QRIS & Bank --}}
        <div id="payment-instruction-{{ $p->id }}" class="bg-blue-50/30 px-6 py-5 border-t border-slate-100 text-xs text-slate-700 {{ ($p->status === 'diterima' && (strtolower($p->metode_pembayaran) === 'qris' || $p->metode_pembayaran === 'Transfer Bank')) ? '' : 'hidden' }}">
            <div class="flex flex-col md:flex-row gap-6 items-start md:items-center justify-between">
                
                {{-- SISI KIRI: Detail QRIS / Detail Bank --}}
                <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center flex-1">
                    
                    {{-- Wrapper Kontainer QRIS --}}
                    <div id="qris-container-{{ $p->id }}" class="{{ strtolower($p->metode_pembayaran) === 'qris' ? '' : 'hidden' }} flex flex-col sm:flex-row gap-4 items-start sm:items-center w-full">
                        <a href="{{ asset('images/qris.jpeg') }}" target="_blank" title="Klik untuk memperbesar QRIS" class="w-32 h-32 bg-white p-2 rounded-xl border border-slate-200 shadow-sm shrink-0 group relative overflow-hidden block cursor-zoom-in">
                            <img src="{{ asset('images/qris.jpeg') }}" alt="QRIS Toko Sumekar" class="w-full h-full object-contain transition-transform duration-300 group-hover:scale-105">
                            <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="bg-white/95 text-[10px] text-slate-800 font-bold px-2 py-1 rounded-lg shadow flex items-center gap-1">
                                    <i class="fas fa-search-plus text-blue-600"></i> Perbesar
                                </span>
                            </div>
                        </a>
                        
                        <div>
                            <p class="font-bold text-blue-900 mb-1 flex items-center gap-1">
                                <i class="fas fa-qrcode text-sm"></i> Langkah Pembayaran QRIS:
                            </p>
                            <p class="text-slate-600 leading-relaxed">
                                1. Silakan scan QRIS **Sistem Kunci Sumekar** di atas.<br>
                                2. Bayar tagihan pas sebesar: <strong class="text-slate-900 font-bold">Rp {{ number_format($p->nominal_pembayaran, 0, ',', '.') }}</strong>.<br>
                                3. Unggah foto atau screenshot bukti transaksi Anda pada form di samping.
                            </p>
                        </div>
                    </div>

                    {{-- Wrapper Kontainer Bank Transfer --}}
                    <div id="bank-container-{{ $p->id }}" class="{{ $p->metode_pembayaran === 'Transfer Bank' ? '' : 'hidden' }} flex flex-col sm:flex-row gap-4 items-start sm:items-center w-full">
                        <div class="w-32 h-20 bg-blue-600 text-white rounded-xl flex flex-col items-center justify-center shrink-0 font-bold shadow-sm p-2 text-center">
                            <i class="fas fa-university text-lg mb-1"></i>
                            <span class="text-[10px] tracking-wider">BANK BCA</span>
                        </div>
                        
                        <div>
                            <p class="font-bold text-blue-900 mb-1 flex items-center gap-1">
                                <i class="fas fa-credit-card text-sm"></i> Langkah Pembayaran Transfer Bank:
                            </p>
                            <p class="text-slate-600 leading-relaxed">
                                1. Transfer ke rekening BCA resmi kami: <strong class="text-slate-900 font-bold">1234567890</strong> a.n <span class="font-semibold">Sumekar Kunci</span>.<br>
                                2. Pastikan nominal transfer pas sebesar: <strong class="text-blue-700 font-black">Rp {{ number_format($p->nominal_pembayaran, 0, ',', '.') }}</strong>.<br>
                                3. Simpan struk digital lalu unggah pada form yang tersedia.
                            </p>
                        </div>
                    </div>
                </div>
                
                {{-- SISI KANAN: Form Upload --}}
                <div id="upload-container-{{ $p->id }}" class="{{ (strtolower($p->metode_pembayaran) === 'qris' || $p->metode_pembayaran === 'Transfer Bank') ? '' : 'hidden' }} w-full md:w-auto shrink-0">
                    @if($p->bukti_pembayaran)
                        <div class="bg-emerald-50 border border-emerald-200 p-4 rounded-xl text-center md:text-left">
                            <p class="text-emerald-800 font-bold text-xs flex items-center justify-center md:justify-start gap-1.5 mb-1">
                                <i class="fas fa-check-circle text-sm"></i> Bukti Sukses Terunggah
                            </p>
                            <p class="text-slate-500 text-[11px] mb-2">Terima kasih, admin akan segera melakukan pengecekan mutasi.</p>
                            {{-- PERBAIKAN: Lokasi asset disesuaikan dengan folder tujuan di controller --}}
                            <a href="{{ asset('storage/bukti_transfer/' . $p->bukti_pembayaran) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] font-bold text-blue-600 hover:underline">
                                <i class="fas fa-eye"></i> Lihat Bukti Saya
                            </a>
                        </div>
                    @rose
                        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm">
                            <p class="font-semibold text-slate-700 mb-2 text-[11px] uppercase tracking-wider">Upload Bukti Transfer</p>
                            {{-- PERBAIKAN: Mengubah route ke 'pesanan.upload_bukti' sesuai routing web.php --}}
                            <form action="{{ route('pesanan.upload_bukti', $p->id) }}" method="POST" enctype="multipart/form-data" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2 m-0">
                                @csrf
                                <input type="file" name="bukti_pembayaran" class="text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-700 hover:file:bg-slate-200 cursor-pointer border border-dashed border-slate-300 p-1 rounded-xl" required>
                                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl font-bold text-xs transition shadow-sm cursor-pointer flex items-center justify-center gap-1">
                                    <i class="fas fa-cloud-upload-alt"></i> Kirim Bukti
                                </button>
                            </form>
                        </div>
                    @endif
                </div>

            </div>
        </div>

    </div>
    @empty
    <div class="text-center py-20 bg-slate-50 rounded-3xl border-2 border-dashed border-slate-200">
        <div class="text-slate-300 text-6xl mb-4">
            <i class="fas fa-box-open"></i>
        </div>
        <p class="text-slate-500 font-medium">Belum ada riwayat pemesanan.</p>
        <a href="{{ route('pesan') }}" class="text-blue-600 font-bold mt-2 inline-block hover:underline">Mulai pesan sekarang</a>
    </div>
    @endforelse
</div>

{{-- JAVASCRIPT FIXED --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selects = document.querySelectorAll('.metode-pembayaran-select');
        
        selects.forEach(select => {
            select.addEventListener('change', function () {
                const orderId = this.getAttribute('data-id');
                const selectedMethod = this.value.toLowerCase();
                
                const qrisContainer = document.getElementById(`qris-container-${orderId}`);
                const bankContainer = document.getElementById(`bank-container-${orderId}`);
                const uploadContainer = document.getElementById(`upload-container-${orderId}`);
                const instructionWrapper = document.getElementById(`payment-instruction-${orderId}`);
                
                if (instructionWrapper) {
                    if (selectedMethod === 'qris') {
                        instructionWrapper.classList.remove('hidden');
                        if(qrisContainer) qrisContainer.classList.remove('hidden');
                        if(bankContainer) bankContainer.classList.add('hidden');
                        if(uploadContainer) uploadContainer.classList.remove('hidden');
                    } else if (selectedMethod === 'transfer bank') {
                        instructionWrapper.classList.remove('hidden');
                        if(qrisContainer) qrisContainer.classList.add('hidden');
                        if(bankContainer) bankContainer.classList.remove('hidden');
                        if(uploadContainer) uploadContainer.classList.remove('hidden');
                    } else {
                        instructionWrapper.classList.add('hidden');
                        if(qrisContainer) qrisContainer.classList.add('hidden');
                        if(bankContainer) bankContainer.classList.add('hidden');
                        if(uploadContainer) uploadContainer.classList.add('hidden');
                    }
                }
            });
        });
    });
</script>
@endsection