@extends('layouts.admin')
@section('title', 'Riwayat Layanan')

@section('admin_content')
<div class="mb-8">
    <h3 class="text-xl font-black text-slate-800 tracking-tight">Arsip & Riwayat Layanan</h3>
    <p class="text-xs text-slate-500 mt-1">Data pengerjaan kunci dan transaksi pembayaran yang telah selesai divalidasi.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase bg-slate-50/30">
                    <th class="py-4 px-6">ID Order</th>
                    <th class="py-4 px-6">Pelanggan</th>
                    <th class="py-4 px-6">Layanan</th>
                    <th class="py-4 px-6 text-right">Total Pendapatan</th>
                    <th class="py-4 px-6 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs text-slate-600 font-medium">
                @forelse($riwayat as $r)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="py-4 px-6 font-bold text-slate-800">#SK-{{ $r->id }}</td>
                    <td class="py-4 px-6">{{ $r->nama }}</td>
                    <td class="py-4 px-6">
                        <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-[11px]">{{ $r->tipe_kunci }}</span>
                    </td>
                    <td class="py-4 px-6 text-right font-black text-slate-900">
                        Rp {{ number_format($r->nominal_pembayaran ?? 0, 0, ',', '.') }}
                    </td>
                    <td class="py-4 px-6 text-center">
                        {{-- Tombol untuk memicu Modal Detail --}}
                        <button type="button" 
                                onclick="openDetailModal({{ json_encode($r) }}, '{{ $r->created_at ? $r->created_at->format('d M Y, H:i') : '-' }}')"
                                class="inline-flex items-center gap-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-3 py-1.5 rounded-xl transition cursor-pointer text-[11px]">
                            <i class="fas fa-eye text-blue-600"></i> Detail
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-12 text-slate-400 italic">Belum ada arsip riwayat transaksi lunas.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- MODAL DETAIL PESANAN ARSIP --}}
<div id="detailModal" class="fixed inset-0 z-50 invisible opacity-0 transition-all duration-300 flex items-center justify-center p-4">
    {{-- Backdrop hitam transparan --}}
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-sm" onclick="closeDetailModal()"></div>
    
    {{-- Konten Utama Modal --}}
    <div class="bg-white rounded-2xl w-full max-w-lg shadow-xl border border-slate-100 transform scale-95 transition-all duration-300 z-10 overflow-hidden">
        {{-- Header Modal --}}
        <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-slate-50/50">
            <div>
                <h4 class="font-black text-slate-800 text-sm" id="modalOrderId">Detail Order #000</h4>
                <p class="text-[10px] text-slate-400" id="modalOrderDate">Tanggal Transaksi</p>
            </div>
            <button onclick="closeDetailModal()" class="text-slate-400 hover:text-slate-600 transition cursor-pointer">
                <i class="fas fa-times text-base"></i>
            </button>
        </div>
        
        {{-- Body Modal --}}
        <div class="p-6 space-y-4 max-h-[75vh] overflow-y-auto">
            {{-- Segmentasi Profil Pelanggan --}}
            <div class="grid grid-cols-2 gap-4 bg-slate-50 p-3 rounded-xl border border-slate-100">
                <div>
                    <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider">Nama Pelanggan</span>
                    <p class="text-xs font-bold text-slate-800 mt-0.5" id="modalCustomerName">-</p>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider">Tipe Kunci</span>
                    <p class="text-xs font-bold text-blue-600 mt-0.5" id="modalKeyType">-</p>
                </div>
            </div>

            {{-- Detail Keluhan --}}
            <div>
                <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider">Keluhan / Deskripsi</span>
                <div class="mt-1 p-3 bg-white border border-slate-200 rounded-xl text-xs text-slate-600 italic shadow-inner" id="modalKeluhan">
                    -
                </div>
            </div>

            {{-- Preview Foto Kondisi Kunci / Keluhan dari Pelanggan --}}
            <div id="modalFotoKerusakanContainer" class="hidden">
                <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider mb-1.5">Foto Lampiran Keluhan</span>
                <a id="modalFotoKerusakanLink" href="#" target="_blank" class="block w-full h-48 bg-slate-100 rounded-xl border border-slate-200 p-2 overflow-hidden relative group cursor-zoom-in">
                    <img id="modalFotoKerusakanImg" src="" alt="Foto Keluhan Kunci" class="w-full h-full object-contain transition duration-300 group-hover:scale-102">
                    <div class="absolute inset-0 bg-slate-900/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                        <span class="bg-white px-2 py-1 rounded text-[10px] font-bold text-slate-700 shadow-sm">
                            <i class="fas fa-search-plus text-blue-600"></i> Perbesar Foto Kunci
                        </span>
                    </div>
                </a>
            </div>

            {{-- Detail Lokasi --}}
            <div>
                <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider">Alamat & Lokasi Rumah</span>
                <p class="text-xs text-slate-700 mt-1 font-medium flex items-start gap-1">
                    <i class="fas fa-map-marker-alt text-red-500 mt-0.5 shrink-0"></i>
                    <span id="modalAlamat">-</span>
                </p>
            </div>

            <hr class="border-slate-100">

            {{-- Info Finansial & Pembayaran --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider">Metode Pembayaran</span>
                    <p class="text-xs font-bold text-slate-800 mt-0.5 flex items-center gap-1.5">
                        <i class="fas fa-wallet text-slate-400"></i>
                        <span id="modalPaymentMethod">-</span>
                    </p>
                </div>
                <div>
                    <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider">Total Pembayaran</span>
                    <p class="text-sm font-black text-emerald-600 mt-0.5" id="modalPaymentAmount">Rp 0</p>
                </div>
            </div>

            {{-- Preview Bukti Pembayaran Digital --}}
            <div id="modalBuktiContainer" class="hidden">
                <span class="text-[10px] text-slate-400 font-bold block uppercase tracking-wider mb-1.5">Arsip Bukti Transaksi</span>
                <a id="modalBuktiLink" href="#" target="_blank" class="block w-full h-40 bg-slate-100 rounded-xl border border-slate-200 p-2 overflow-hidden relative group cursor-zoom-in">
                    <img id="modalBuktiImg" src="" alt="Bukti Transfer" class="w-full h-full object-contain transition duration-300 group-hover:scale-102">
                    <div class="absolute inset-0 bg-slate-900/30 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                        <span class="bg-white px-2 py-1 rounded text-[10px] font-bold text-slate-700 shadow-sm">
                            <i class="fas fa-search-plus text-blue-600"></i> Klik Untuk Memperbesar
                        </span>
                    </div>
                </a>
            </div>
        </div>

        {{-- Footer Modal --}}
        <div class="px-6 py-3 bg-slate-50 border-t border-slate-100 flex justify-end">
            <button onclick="closeDetailModal()" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-4 py-2 rounded-xl transition cursor-pointer shadow-sm">
                Selesai Tinjau
            </button>
        </div>
    </div>
</div>

{{-- LOGIKA JAVASCRIPT UNTUK INTERAKSI MODAL DETAIL ARSIP --}}
<script>
    function openDetailModal(data, formattedDate) {
        const modal = document.getElementById('detailModal');
        const modalContent = modal.querySelector('.bg-white');
        
        // Pemetaan data mentah ke elemen modal
        document.getElementById('modalOrderId').innerText = `Detail Order #SK-${data.id}`;
        document.getElementById('modalOrderDate').innerText = formattedDate;
        document.getElementById('modalCustomerName').innerText = data.nama || '-';
        document.getElementById('modalKeyType').innerText = data.tipe_kunci || '-';
        document.getElementById('modalKeluhan').innerText = data.keluhan || 'Tidak ada catatan keluhan tambahan.';
        document.getElementById('modalAlamat').innerText = data.alamat || '-';
        
        // PERBAIKAN: Membaca data metode pembayaran secara dinamis (mendukung fallback kolom jika berbeda nama)
        const metodeBayar = data.metode_pembayaran || data.tipe_pembayaran || data.opsi_pembayaran || 'Tunai';
        document.getElementById('modalPaymentMethod').innerText = metodeBayar;
        
        // Format nominal Rupiah
        const nominal = data.nominal_pembayaran ? new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(data.nominal_pembayaran) : 'Rp 0';
        document.getElementById('modalPaymentAmount').innerText = nominal;
        
        // 1. PENANGANAN FOTO KELUHAN / KERUSAKAN DARI PELANGGAN
        const fotoKerusakanContainer = document.getElementById('modalFotoKerusakanContainer');
        const fotoKerusakanImg = document.getElementById('modalFotoKerusakanImg');
        const fotoKerusakanLink = document.getElementById('modalFotoKerusakanLink');
        
        // Mendukung properti data.foto atau data.foto_kunci
        const fileFoto = data.foto || data.foto_kunci;
        if (fileFoto) { 
            fotoKerusakanImg.src = `/storage/${fileFoto}`;
            fotoKerusakanLink.href = `/storage/${fileFoto}`;
            fotoKerusakanContainer.classList.remove('hidden');
        } else {
            fotoKerusakanContainer.classList.add('hidden');
        }
        
        // 2. PENANGANAN FOTO BUKTI PEMBAYARAN DIGITAL (QRIS / TRANSFER)
        const buktiContainer = document.getElementById('modalBuktiContainer');
        const buktiImg = document.getElementById('modalBuktiImg');
        const buktiLink = document.getElementById('modalBuktiLink');
        
        if (data.bukti_pembayaran) {
            buktiImg.src = `/storage/${data.bukti_pembayaran}`;
            buktiLink.href = `/storage/${data.bukti_pembayaran}`;
            buktiContainer.classList.remove('hidden');
        } else {
            buktiContainer.classList.add('hidden');
        }
        
        // Tampilkan modal dengan transisi mulus Tailwind
        modal.classList.remove('invisible', 'opacity-0');
        modalContent.classList.remove('scale-95');
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        const modalContent = modal.querySelector('.bg-white');
        
        // Sembunyikan kembali modal
        modal.classList.add('invisible', 'opacity-0');
        modalContent.classList.add('scale-95');
    }
</script>
@endsection