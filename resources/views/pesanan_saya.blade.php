@extends('layouts.app')

@section('title', 'Status & Pembayaran')

@section('content')

<div class="max-w-5xl mx-auto py-24 px-4 sm:px-6 animate-fade-in"> 
    {{-- HEADER HALAMAN --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-5 mb-10">
        <div>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight">Status & Pembayaran</h2>
            <p class="text-slate-500 text-xs mt-1.5 flex items-center gap-1.5">
                <span class="inline-block w-2 h-2 bg-blue-500 rounded-full animate-ping"></span>
                Pantau proses pengerjaan dan selesaikan pembayaran pesanan Anda secara real-time.
            </p>
        </div>
        <a href="{{ route('pesan') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white text-xs font-bold px-5 py-3 rounded-xl transition shadow-md shadow-blue-500/20 active:scale-95">
            <i class="fas fa-plus text-[10px]"></i> Pesanan Baru
        </a>
    </div>
    
    {{-- Notifikasi Flash Pesan Sukses / Gagal --}}
    @if(session('success'))
        <div class="mb-8 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-semibold flex items-center gap-3 shadow-sm animate-slide-up">
            <div class="w-7 h-7 bg-emerald-500 text-white rounded-lg flex items-center justify-center shadow-sm">
                <i class="fas fa-check text-xs"></i>
            </div>
            <div>{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-8 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl text-xs font-semibold flex items-center gap-3 shadow-sm animate-slide-up">
            <div class="w-7 h-7 bg-red-500 text-white rounded-lg flex items-center justify-center shadow-sm">
                <i class="fas fa-exclamation text-xs"></i>
            </div>
            <div>{{ session('error') }}</div>
        </div>
    @endif
    
    @forelse($user_pesanan as $p)
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200/70 mb-8 overflow-hidden transition-all duration-300 hover:border-blue-400 hover:shadow-xl hover:shadow-slate-100/80 group">
        
        {{-- BAGIAN ATAS: Informasi Order & Status Kerja Murni --}}
        <div class="p-6 sm:p-8 bg-white">
            <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b border-slate-100 pb-6">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-gradient-to-tr from-slate-800 to-slate-900 text-white rounded-2xl flex items-center justify-center shadow-lg group-hover:from-blue-600 group-hover:to-indigo-600 transition-all duration-500">
                        <i class="fas fa-receipt text-lg"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <h4 class="font-black text-slate-900 text-lg tracking-tight">Order #{{ $p->id }}</h4>
                            <span class="text-[10px] bg-blue-50 text-blue-700 border border-blue-100 px-2.5 py-0.5 rounded-md font-black uppercase tracking-wider">{{ $p->tipe_kunci }}</span>
                        </div>
                        <p class="text-slate-400 text-xs mt-1 flex items-center gap-1.5">
                            <i class="far fa-clock text-slate-300"></i> {{ $p->created_at->format('d M Y, H:i') }} WIB
                        </p>
                    </div>
                </div>
                
                <div>
                    @if($p->status == 'pending')
                        <div class="inline-flex text-amber-700 font-bold text-xs items-center gap-2 bg-amber-50 border border-amber-200/50 px-4 py-2 rounded-xl shadow-sm">
                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span> Menunggu Konfirmasi
                        </div>
                    @elseif($p->status == 'menunggu_persetujuan')
                        <div class="inline-flex text-indigo-700 font-bold text-xs items-center gap-2 bg-indigo-50 border border-indigo-200/50 px-4 py-2 rounded-xl shadow-sm animate-pulse">
                            <span class="w-1.5 h-1.5 bg-indigo-500 rounded-full animate-ping"></span> Menunggu Persetujuan Harga
                        </div>
                    @elseif($p->status == 'diterima')
                        <div class="inline-flex text-blue-700 font-bold text-xs items-center gap-2 bg-blue-50 border border-blue-200/50 px-4 py-2 rounded-xl shadow-sm">
                            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-spin"></span> Sedang Diproses
                        </div>
                    @elseif($p->status == 'selesai')
                        <div class="inline-flex text-emerald-700 font-bold text-xs items-center gap-2 bg-emerald-50 border border-emerald-200/50 px-4 py-2 rounded-xl shadow-sm">
                            <i class="fas fa-check-double text-emerald-500 text-[10px]"></i> Pesanan Selesai
                        </div>
                    @else
                        <div class="inline-flex text-red-700 font-bold text-xs items-center gap-2 bg-red-50 border border-red-200/50 px-4 py-2 rounded-xl shadow-sm">
                            <i class="fas fa-times-circle text-red-500 text-[10px]"></i> Pesanan Ditolak/Batal
                        </div>
                    @endif
                </div>
            </div>
            
            {{-- Detail Keluhan & Alamat Rumah Pelanggan --}}
            <div class="mt-6 p-5 bg-slate-50/80 rounded-2xl text-xs text-slate-600 space-y-3 border border-slate-100">
                <div class="grid sm:grid-cols-12 gap-1 sm:gap-4">
                    <span class="font-bold text-slate-800 sm:col-span-2 flex items-center gap-1.5"><i class="fas fa-exclamation-triangle text-slate-400 text-[10px]"></i> Keluhan</span>
                    <span class="text-slate-600 sm:col-span-10 bg-white px-3 py-2 rounded-xl border border-slate-200/60 shadow-sm">{{ $p->keluhan }}</span>
                </div>
                <div class="grid sm:grid-cols-12 gap-1 sm:gap-4">
                    <span class="font-bold text-slate-800 sm:col-span-2 flex items-center gap-1.5"><i class="fas fa-map-marker-alt text-slate-400 text-[10px]"></i> Lokasi</span>
                    <span class="text-slate-600 sm:col-span-10 bg-white px-3 py-2 rounded-xl border border-slate-200/60 shadow-sm">{{ $p->alamat }}</span>
                </div>
                @if($p->metode_pembayaran)
                    <div class="grid sm:grid-cols-12 gap-1 sm:gap-4 pt-2 border-t border-slate-200/40 items-center">
                        <span class="font-bold text-slate-800 sm:col-span-2 flex items-center gap-1.5"><i class="fas fa-wallet text-slate-400 text-[10px]"></i> Metode Bayar</span>
                        <div class="sm:col-span-10">
                            <span class="inline-block text-blue-700 font-extrabold bg-blue-50 border border-blue-100 px-3 py-1 rounded-lg text-[11px] uppercase tracking-wide shadow-sm">{{ $p->metode_pembayaran }}</span>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Panel Konfirmasi Persetujuan Harga --}}
            @if($p->status === 'menunggu_persetujuan')
                <div class="mt-6 p-5 bg-gradient-to-r from-indigo-50 via-purple-50/30 to-indigo-50/50 border border-indigo-100 rounded-2xl flex flex-col md:flex-row md:items-center justify-between gap-5 shadow-sm">
                    <div>
                        <p class="text-xs text-indigo-950 font-black flex items-center gap-2 uppercase tracking-wider">
                            <i class="fas fa-tags text-indigo-500 text-sm"></i> Penawaran Estimasi Biaya Kerja
                        </p>
                        <p class="text-slate-600 text-xs mt-1.5 leading-relaxed">Admin menawarkan harga pengerjaan sebesar <strong class="text-indigo-700 text-base font-black tracking-tight">Rp {{ number_format($p->nominal_pembayaran, 0, ',', '.') }}</strong>. Silakan setujui untuk langsung diproses.</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0 w-full md:w-auto">
                        <form action="{{ route('pesanan.respon_harga', $p->id) }}" method="POST" class="m-0 flex-1 md:flex-none">
                            @csrf
                            <input type="hidden" name="aksi" value="setuju">
                            <button type="submit" class="w-full bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold px-5 py-3 rounded-xl transition shadow-md shadow-emerald-500/10 cursor-pointer flex items-center justify-center gap-2 active:scale-95">
                                <i class="fas fa-check text-[10px]"></i> Setujui & Proses
                            </button>
                        </form>

                        <form action="{{ route('pesanan.respon_harga', $p->id) }}" method="POST" class="m-0 flex-1 md:flex-none" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan/menolak penawaran biaya pesanan ini?')">
                            @csrf
                            <input type="hidden" name="aksi" value="tolak">
                            <button type="submit" class="w-full bg-white hover:bg-red-50 text-red-600 border border-red-200 text-xs font-bold px-5 py-3 rounded-xl transition cursor-pointer flex items-center justify-center gap-2 active:scale-95">
                                <i class="fas fa-times text-[10px]"></i> Tolak
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>

        {{-- BAGIAN BAWAH: Panel Status Pembayaran & Dropdown --}}
        <div class="bg-slate-50 px-6 sm:px-8 py-5 grid sm:grid-cols-2 gap-5 items-center border-t border-slate-100">
            <div>
                <span class="text-[10px] text-slate-400 font-extrabold block uppercase tracking-widest">Total Tagihan</span>
                
                @if(!is_null($p->nominal_pembayaran) && $p->nominal_pembayaran > 0)
                    <div class="flex items-center gap-3 mt-1">
                        <p class="text-2xl font-black text-slate-900 tracking-tight">Rp {{ number_format($p->nominal_pembayaran, 0, ',', '.') }}</p>
                        
                        <span class="text-[10px] font-black uppercase px-3 py-1 rounded-full border shadow-sm" id="payment-status-badge-{{ $p->id }}" data-status="{{ $p->status_pembayaran }}">
                            @if(strtolower($p->status_pembayaran) == 'lunas')
                                Lunas
                            @elseif(!empty($p->bukti_pembayaran) || strtolower($p->status_pembayaran) == 'menunggu konfirmasi')
                                Menunggu Verifikasi
                            @else
                                {{ $p->status_pembayaran ?? 'Belum Bayar' }}
                            @endif
                        </span>
                    </div>
                @else
                    <p class="text-xs text-amber-600 font-semibold italic mt-1.5 flex items-center gap-1.5 bg-amber-50 border border-amber-100 px-3 py-1.5 rounded-xl w-fit shadow-sm">
                        <i class="fas fa-hourglass-half text-[10px] animate-spin"></i> Menunggu review harga dari teknisi admin
                    </p>
                @endif
            </div>

            <div class="sm:text-right">
                {{-- Form Pilihan Metode Pembayaran (Hanya muncul jika pesanan diterima, BELUM bayar, dan BELUM upload bukti apa pun) --}}
                @if($p->status === 'diterima' && empty($p->bukti_pembayaran) && !in_array(strtolower($p->status_pembayaran), ['lunas', 'menunggu konfirmasi', 'menunggu verifikasi']))
                    <form action="{{ route('pesanan.bayar', $p->id) }}" method="POST" class="m-0 inline-block w-full sm:w-auto">
                        @csrf
                        <div class="flex flex-col sm:flex-row gap-2.5 justify-end m-0 items-center">
                            <span class="text-xs text-slate-500 font-semibold hidden md:inline"><i class="fas fa-hand-holding-usd"></i> Pilih Pembayaran:</span>
                            <select name="metode_pembayaran" data-id="{{ $p->id }}" class="metode-pembayaran-select text-xs font-bold p-3 bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-50 w-full sm:min-w-[200px] shadow-sm cursor-pointer transition-all" required onchange="this.form.submit()">
                                <option value="">-- Pilih Metode --</option>
                                <option value="QRIS" {{ strtolower($p->metode_pembayaran) == 'qris' ? 'selected' : '' }}>QRIS (Scan Otomatis)</option>
                                <option value="Transfer Bank" {{ strtolower($p->metode_pembayaran) == 'transfer bank' ? 'selected' : '' }}>Transfer Bank (BCA)</option>
                                <option value="Tunai di Toko" {{ $p->metode_pembayaran == 'Tunai di Toko' ? 'selected' : '' }}>Bayar Tunai di Workshop</option>
                            </select>
                        </div>
                    </form>
                @elseif($p->status === 'menunggu_persetujuan')
                    <span class="inline-flex items-center text-[10px] font-black text-indigo-700 bg-indigo-50 border border-indigo-100 px-3 py-1.5 rounded-xl uppercase tracking-wider shadow-sm">
                        <i class="fas fa-exclamation-circle mr-1.5 text-indigo-500"></i> Tinjau tarif di atas terlebih dahulu
                    </span>
                @elseif(!empty($p->bukti_pembayaran) || strtolower($p->status_pembayaran) == 'menunggu konfirmasi' || strtolower($p->status_pembayaran) == 'menunggu verifikasi')
                    <span class="inline-flex items-center text-[10px] font-black text-emerald-800 bg-emerald-50 border border-emerald-200 px-4 py-2 rounded-xl uppercase tracking-wider shadow-sm">
                        <i class="fas fa-check-circle mr-2 text-emerald-500 text-xs"></i> Bukti Pembayaran Sukses Terkirim
                    </span>
                @elseif(strtolower($p->status_pembayaran) == 'lunas')
                    <span class="inline-flex items-center text-[10px] font-black text-emerald-800 bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200 px-4 py-2 rounded-xl uppercase tracking-wider shadow-sm">
                        <i class="fas fa-shield-check mr-2 text-emerald-600 text-xs"></i> Pembayaran Sah & Lunas
                    </span>
                @elseif($p->status == 'ditolak')
                    <span class="text-red-500 text-xs font-bold italic bg-red-50 border border-red-100 px-3 py-1.5 rounded-xl">Pesanan dibatalkan/ditolak</span>
                @else
                    <span class="text-slate-400 text-xs italic bg-slate-100 px-3 py-1.5 rounded-xl">Menunggu penetapan pengerjaan</span>
                @endif
            </div>
        </div>

        {{-- FITUR AREA INFO METODE & INPUT TRANSFER --}}
        {{-- DIKUNCI MATI LEWAT STATUS DATABASE: Jika sudah upload bukti / status Menunggu Konfirmasi / Lunas, AREA INI AKAN HILANG TOTAL DARI DOM --}}
        @if(in_array(strtolower($p->metode_pembayaran), ['qris', 'transfer bank']) && empty($p->bukti_pembayaran) && !in_array(strtolower($p->status_pembayaran), ['lunas', 'menunggu konfirmasi', 'menunggu verifikasi']))
        <div id="payment-instruction-{{ $p->id }}" class="bg-gradient-to-b from-blue-50/30 to-indigo-50/20 px-6 sm:px-8 py-8 border-t border-slate-100 text-xs text-slate-700 animate-fade-in">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                
                {{-- SISI KIRI: Detail QRIS / Detail Bank --}}
                <div class="md:col-span-7 flex flex-col sm:flex-row gap-5 items-start w-full">
                    
                    {{-- Wrapper Kontainer QRIS --}}
                    @if(strtolower($p->metode_pembayaran) == 'qris')
                    <div id="qris-container-{{ $p->id }}" class="flex flex-col sm:flex-row gap-5 items-start w-full">
                        <a href="{{ asset('images/qris.jpeg') }}" target="_blank" title="Klik untuk memperbesar QRIS" class="w-32 h-32 bg-white p-2 rounded-2xl border border-slate-200 shadow-md shrink-0 group/qris relative overflow-hidden block cursor-zoom-in transition-transform duration-300 hover:scale-105">
                            <img src="{{ asset('images/qris.jpeg') }}" alt="QRIS Toko Sumekar" class="w-full h-full object-contain">
                            <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover/qris:opacity-100 transition-opacity flex items-center justify-center">
                                <span class="bg-white/95 text-[10px] text-slate-900 font-black px-2 py-1 rounded-xl shadow-md flex items-center gap-1"><i class="fas fa-search-plus"></i> Perbesar</span>
                            </div>
                        </a>
                        
                        <div class="space-y-2 mt-1">
                            <p class="font-extrabold text-blue-950 text-sm flex items-center gap-1.5">
                                <i class="fas fa-qrcode text-blue-600"></i> Langkah Pembayaran QRIS:
                            </p>
                            <p class="text-slate-500 leading-relaxed text-[11px] space-y-1">
                                <span class="block">1. Scan QRIS <strong class="text-slate-800 font-bold">Sumekar Kunci</strong> di atas menggunakan e-wallet / m-banking Anda.</span>
                                <span class="block">2. Masukkan nominal tagihan tepat: <strong class="text-slate-900 font-black text-xs bg-white px-1.5 py-0.5 rounded border border-slate-200">Rp {{ number_format($p->nominal_pembayaran, 0, ',', '.') }}</strong>.</span>
                                <span class="block">3. Tangkap layar (*screenshot*) struk sukses lalu unggah di form samping kanan ini.</span>
                            </p>
                        </div>
                    </div>
                    @endif

                    {{-- Wrapper Kontainer Bank Transfer --}}
                    @if(strtolower($p->metode_pembayaran) == 'transfer bank')
                    <div id="bank-container-{{ $p->id }}" class="flex flex-col sm:flex-row gap-5 items-start w-full">
                        <div class="w-32 h-20 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 text-white rounded-2xl flex flex-col items-center justify-center shrink-0 font-black shadow-md p-3 text-center border border-blue-500/30">
                            <i class="fas fa-university text-xl mb-1 opacity-90"></i>
                            <span class="text-[10px] tracking-widest uppercase font-black">BANK BCA</span>
                        </div>
                        
                        <div class="space-y-2 mt-0.5">
                            <p class="font-extrabold text-blue-950 text-sm flex items-center gap-1.5">
                                <i class="fas fa-credit-card text-blue-600"></i> Langkah Pembayaran Transfer Bank:
                            </p>
                            <p class="text-slate-500 leading-relaxed text-[11px] space-y-1">
                                <span class="block">1. Lakukan transfer m-Banking/ATM ke rekening BCA: <strong class="text-slate-900 font-black tracking-wide text-xs bg-white px-1.5 py-0.5 rounded border border-slate-200">1234567890</strong></span>
                                <span class="block">2. Atas Nama: <span class="font-bold text-slate-800">Sumekar Kunci</span>.</span>
                                <span class="block">3. Masukkan nominal pas: <strong class="text-blue-700 font-black">Rp {{ number_format($p->nominal_pembayaran, 0, ',', '.') }}</strong>, lalu upload bukti transfernya.</span>
                            </p>
                        </div>
                    </div>
                    @endif
                </div>
                
                {{-- SISI KANAN: Upload Form --}}
                <div class="md:col-span-5 w-full">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-md">
                        <p class="font-extrabold text-slate-800 mb-3 text-[10px] uppercase tracking-widest flex items-center gap-1.5">
                            <i class="fas fa-cloud-upload-alt text-blue-500 text-sm"></i> Unggah File Bukti Sah
                        </p>
                        <form action="{{ route('pesanan.upload_bukti', $p->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3 m-0">
                            @csrf
                            <input type="file" name="bukti_pembayaran" class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer border border-dashed border-slate-300 p-2 rounded-xl focus:outline-none focus:border-blue-500 transition-all bg-slate-50/50" required>
                            <button type="submit" class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white py-3 rounded-xl font-bold text-xs transition shadow-md shadow-blue-500/10 cursor-pointer flex items-center justify-center gap-2 active:scale-95">
                                <i class="fas fa-paper-plane text-[10px]"></i> Kirim Bukti Sekarang
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
        @endif

    </div>
    @empty
    <div class="text-center py-24 bg-white rounded-3xl border border-slate-200 shadow-sm max-w-md mx-auto">
        <div class="w-20 h-20 bg-slate-50 text-slate-300 rounded-full flex items-center justify-center text-4xl mx-auto mb-5 border border-slate-100 shadow-inner">
            <i class="fas fa-box-open"></i>
        </div>
        <p class="text-slate-800 font-black text-base tracking-tight">Belum ada riwayat pemesanan</p>
        <p class="text-slate-400 text-xs mt-1 px-6">Seluruh daftar pesanan pengerjaan kunci Anda akan tampil rapi di sini.</p>
        <a href="{{ route('pesan') }}" class="mt-5 inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white font-bold text-xs px-5 py-2.5 rounded-xl transition shadow-sm">
            Mulai Buat Pesanan
        </a>
    </div>
    @endforelse
</div>

{{-- JAVASCRIPT REAL-TIME INTERACTION --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Render dinamis warna lencana status pembayaran (Lunas, Menunggu Verifikasi, dll)
        const badges = document.querySelectorAll('[id^="payment-status-badge-"]');
        badges.forEach(badge => {
            const status = badge.getAttribute('data-status').trim().toLowerCase();
            if (status === 'lunas') {
                badge.className += " bg-emerald-50 text-emerald-700 border-emerald-200 font-extrabold";
            } else if (status === 'menunggu konfirmasi' || status === 'menunggu verifikasi') {
                badge.className += " bg-blue-50 text-blue-700 border-blue-200 font-extrabold";
            } else {
                badge.className += " bg-amber-50 text-amber-700 border-amber-200 font-extrabold";
            }
        });
    });
</script>

<style>
    .animate-fade-in {
        animation: fadeIn 0.4s ease-out forwards;
    }
    .animate-slide-up {
        animation: slideUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection