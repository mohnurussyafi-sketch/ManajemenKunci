@extends('layouts.admin')

@section('title', 'Pesanan Masuk')

@section('admin_content')
<div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
    
    {{-- Header Section --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 pb-5 border-b border-slate-100">
        <div>
            <h3 class="text-lg font-bold text-slate-800 tracking-tight">Manajemen Antrean Pesanan Masuk</h3>
            <p class="text-xs text-slate-500 mt-0.5">Tentukan harga nominal layanan atau tandai pekerjaan yang telah selesai dikerjakan.</p>
        </div>
    </div>

    {{-- Alert Flash Session --}}
    @if(session('success'))
        <div class="mb-4 p-3.5 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-xl text-xs font-semibold flex items-center gap-2">
            <i class="fas fa-check-circle text-emerald-500 text-sm"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3.5 bg-rose-50 border border-rose-100 text-rose-700 rounded-xl text-xs font-semibold flex items-center gap-2">
            <i class="fas fa-exclamation-circle text-rose-500 text-sm"></i>
            {{ session('error') }}
        </div>
    @endif

    {{-- Responsive Table Container --}}
    <div class="overflow-x-auto rounded-xl border border-slate-200/80 shadow-sm">
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="bg-slate-50/75 text-slate-500 font-bold border-b border-slate-200 text-[11px] uppercase tracking-wider">
                    <th class="p-4 w-24">ID Order</th>
                    <th class="p-4 w-48">Pelanggan</th>
                    <th class="p-4 w-64">Detail Kerusakan</th>
                    <th class="p-4">Alamat Lokasi</th>
                    <th class="p-4 w-44">Status & Tagihan</th>
                    <th class="p-4 text-center w-56">Aksi Pengelolaan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-600 font-medium">
                @forelse($pesanan as $item)
                <tr class="hover:bg-slate-50/40 transition-colors align-top">
                    {{-- ID Order --}}
                    <td class="p-4 font-bold text-slate-900 whitespace-nowrap">
                        <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-md text-[11px]">#SK-{{ $item->id }}</span>
                    </td>
                    
                    {{-- Pelanggan & WA --}}
                    <td class="p-4">
                        <p class="font-semibold text-slate-800 text-sm">{{ $item->nama }}</p>
                        <a href="https://wa.me/{{ $item->wa }}" target="_blank" class="inline-flex items-center gap-1.5 text-[11px] text-emerald-600 font-bold hover:text-emerald-700 transition mt-1.5 group">
                            <i class="fab fa-whatsapp text-sm text-emerald-500 group-hover:scale-110 transition-transform"></i> Hubungi WA
                        </a>
                    </td>
                    
                    {{-- Detail Kerusakan --}}
                    <td class="p-4">
                        <span class="inline-block px-2.5 py-0.5 bg-blue-50 text-blue-600 rounded-full font-bold text-[10px] uppercase tracking-wider mb-1.5 border border-blue-100">
                            {{ $item->tipe_kunci }}
                        </span>
                        <p class="text-slate-600 text-[11px] leading-relaxed line-clamp-2 italic mb-2">"{{ $item->keluhan }}"</p>
                        
                        <button type="button" onclick="openDetailModal('{{ $item->id }}')" class="px-2.5 py-1 bg-slate-50 hover:bg-slate-100 text-slate-600 border border-slate-200 rounded-lg text-[10px] font-semibold transition flex items-center gap-1.5 cursor-pointer">
                            <i class="fas fa-search text-slate-400"></i> Lihat Detail Pesanan
                        </button>
                    </td>
                    
                    {{-- Alamat --}}
                    <td class="p-4 text-slate-500 max-w-xs break-words leading-relaxed text-[11px]">{{ $item->alamat }}</td>
                    
                    {{-- Status Kerja / Bayar --}}
                    <td class="p-4">
                        <div class="space-y-2">
                            <span class="inline-block text-[10px] px-2.5 py-0.5 rounded-full font-bold uppercase tracking-wider {{ $item->status == 'pending' ? 'bg-amber-50 text-amber-600 border border-amber-100' : 'bg-blue-50 text-blue-600 border border-blue-100' }}">
                                {{ $item->status == 'pending' ? 'Antrean' : 'Diproses' }}
                            </span>
                            
                            <p class="text-[11px] text-slate-500 font-medium">
                                Tagihan: 
                                <span class="font-bold block text-xs mt-0.5 {{ $item->nominal_pembayaran ? 'text-slate-800' : 'text-rose-500 font-semibold' }}">
                                    {{ $item->nominal_pembayaran ? 'Rp '.number_format($item->nominal_pembayaran, 0, ',', '.') : 'Belum Diisi' }}
                                </span>
                            </p>

                            @if(isset($item->metode_pembayaran) && $item->metode_pembayaran)
                                <div class="pt-1.5 border-t border-dashed border-slate-200 flex flex-col gap-1">
                                    <span class="inline-block text-[9px] w-fit px-1.5 py-0.5 font-bold rounded {{ strtolower($item->metode_pembayaran) == 'qris' ? 'bg-purple-50 text-purple-600 border border-purple-100' : (strtolower($item->metode_pembayaran) == 'transfer bank' ? 'bg-indigo-50 text-indigo-600 border border-indigo-100' : 'bg-slate-100 text-slate-700') }}">
                                        {{ $item->metode_pembayaran }}
                                    </span>
                                    
                                    @if(isset($item->status_pembayaran))
                                        <p class="text-[10px] font-bold {{ $item->status_pembayaran == 'Lunas' ? 'text-emerald-600' : 'text-amber-600' }}">
                                            • {{ $item->status_pembayaran }}
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </td>
                    
                    {{-- Aksi Pengelolaan --}}
                    <td class="p-4">
                        <div class="flex flex-col gap-3 items-center">
                            
                            {{-- Form 1: Update Nominal Harga --}}
                            <form action="{{ route('admin.pesanan.nominal', $item->id) }}" method="POST" class="flex items-center gap-1.5 w-full">
                                @csrf
                                <div class="relative flex-1">
                                    <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[11px] text-slate-400 font-bold">Rp</span>
                                    <input type="number" name="nominal_pembayaran" value="{{ $item->nominal_pembayaran }}" placeholder="Set Harga" required
                                           class="w-full pl-7 pr-2 py-1.5 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 focus:ring-1 focus:ring-blue-500 font-semibold transition">
                                </div>
                                <button type="submit" title="Kirim/Update Nominal" class="p-2 bg-blue-600 text-white rounded-lg text-xs font-bold hover:bg-blue-700 transition shadow-sm cursor-pointer shrink-0">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </form>

                            {{-- Form 2: Konfirmasi Selesai & Stok Bahan --}}
                            <form action="{{ route('admin.pesanan.selesai', $item->id) }}" method="POST" onsubmit="return confirm('Apakah pekerjaan kunci ini benar-benar telah selesai dan pembayaran sudah diterima?')" class="w-full bg-slate-50 p-2.5 rounded-xl border border-slate-200/70">
                                @csrf
                                
                                <div class="mb-2.5 text-[10px]">
                                    <label class="block font-bold text-slate-500 mb-1.5 uppercase tracking-wider">Bahan Digunakan:</label>
                                    
                                    <div id="bahan-wrapper-{{ $item->id }}" class="space-y-1.5">
                                        <div class="flex gap-1 items-center bahan-row">
                                            <select name="bahan_id[]" class="w-full text-[10px] p-1.5 bg-white border border-slate-200 rounded-md focus:outline-none font-medium" required>
                                                <option value="">-- Pilih --</option>
                                                @foreach($stok_bahan as $b)
                                                    <option value="{{ $b->id }}">{{ $b->nama_bahan }} ({{ $b->stok }})</option>
                                                @endforeach
                                            </select>
                                            
                                            <input type="number" name="jumlah[]" min="1" placeholder="Qty" class="w-12 text-[10px] p-1.5 border border-slate-200 rounded-md text-center font-bold" required>
                                            
                                            <button type="button" class="text-rose-400 hover:text-rose-600 btn-hapus-bahan shrink-0 p-1 transition-colors">
                                                <i class="fas fa-trash-alt text-[10px]"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <button type="button" data-id="{{ $item->id }}" class="btn-tambah-bahan mt-2 text-[10px] text-blue-600 font-bold flex items-center gap-1 hover:text-blue-700 transition cursor-pointer">
                                        <i class="fas fa-plus-circle text-xs"></i> Tambah Bahan
                                    </button>
                                </div>

                                <button type="submit" class="w-full flex items-center justify-center gap-1.5 px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] rounded-lg transition shadow-sm cursor-pointer">
                                    <i class="fas fa-check-circle"></i> Selesai & Lunas
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-10 text-center text-slate-400 font-semibold bg-slate-50/50">
                        <i class="fas fa-inbox text-2xl mb-2 block text-slate-300"></i>
                        Tidak ada antrean pesanan aktif atau belum diproses saat ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modals Section --}}
@foreach($pesanan as $item)
<div id="modal-detail-{{ $item->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4 transition-all">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-100 transform transition-all scale-95 opacity-0 modal-content">
        
        <div class="flex justify-between items-center border-b border-slate-100 pb-3 mb-4">
            <div>
                <h4 class="text-sm font-bold text-slate-800">Detail Lengkap Pesanan</h4>
                <p class="text-[11px] text-slate-400 font-medium mt-0.5">Masuk: {{ $item->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
            <button type="button" onclick="closeDetailModal('{{ $item->id }}')" class="text-slate-400 hover:text-slate-600 text-base p-1 transition cursor-pointer">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="space-y-2.5 text-xs">
            <div class="flex flex-col gap-1 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                <span class="text-slate-400 font-bold text-[10px] uppercase tracking-wider">Nama Pelanggan</span>
                <span class="text-slate-800 font-semibold">{{ $item->nama }}</span>
            </div>

            <div class="flex flex-col gap-1 p-2.5">
                <span class="text-slate-400 font-bold text-[10px] uppercase tracking-wider">WhatsApp</span>
                <span class="text-slate-800 font-semibold">
                    <a href="https://wa.me/{{ $item->wa }}" target="_blank" class="text-emerald-600 hover:underline inline-flex items-center gap-1">
                        +{{ $item->wa }} <i class="fab fa-whatsapp text-sm"></i>
                    </a>
                </span>
            </div>

            <div class="flex flex-col gap-1 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                <span class="text-slate-400 font-bold text-[10px] uppercase tracking-wider">Tipe Kunci</span>
                <span class="text-blue-600 font-bold">{{ $item->tipe_kunci }}</span>
            </div>

            <div class="flex flex-col gap-1 p-2.5">
                <span class="text-slate-400 font-bold text-[10px] uppercase tracking-wider">Keluhan</span>
                <span class="text-slate-700 italic leading-relaxed">"{{ $item->keluhan }}"</span>
            </div>

            <div class="flex flex-col gap-1 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                <span class="text-slate-400 font-bold text-[10px] uppercase tracking-wider">Alamat Tujuan</span>
                <span class="text-slate-700 leading-normal">{{ $item->alamat }}</span>
            </div>

            <div class="flex flex-col gap-1 p-2.5">
                <span class="text-slate-400 font-bold text-[10px] uppercase tracking-wider">Lokasi Maps</span>
                <span class="mt-1 block">
                    @if($item->latitude && $item->longitude)
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $item->latitude }},{{ $item->longitude }}" target="_blank" class="px-3 py-1.5 bg-rose-50 text-rose-600 border border-rose-100 rounded-lg font-bold hover:bg-rose-100 transition inline-flex items-center gap-1.5">
                            <i class="fas fa-map-marker-alt text-rose-500"></i> Buka Google Maps
                        </a>
                    @else
                        <span class="text-slate-400 italic">Tidak menandai titik koordinat</span>
                    @endif
                </span>
            </div>

            <div class="flex flex-col gap-1 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                <span class="text-slate-400 font-bold text-[10px] uppercase tracking-wider">Pembayaran</span>
                <div class="text-slate-800 font-semibold mt-1 flex items-center gap-2">
                    @if(isset($item->metode_pembayaran) && $item->metode_pembayaran)
                        <span class="px-2 py-0.5 text-[10px] font-bold rounded bg-slate-200 text-slate-700 border border-slate-300">
                            {{ $item->metode_pembayaran }}
                        </span>
                    @else
                        <span class="text-slate-400 italic font-medium">Belum memilih metode</span>
                    @endif

                    @if(isset($item->status_pembayaran) && $item->metode_pembayaran)
                        <span class="text-[11px] font-bold {{ $item->status_pembayaran == 'Lunas' ? 'text-emerald-600' : 'text-amber-600' }}">
                            ({{ $item->status_pembayaran }})
                        </span>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-6 pt-3 border-t border-slate-100 flex justify-end gap-2">
            <button type="button" onclick="closeDetailModal('{{ $item->id }}')" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 text-[11px] font-bold rounded-xl transition cursor-pointer">
                Tutup
            </button>
            <a href="https://wa.me/{{ $item->wa }}?text=Halo%20{{ urlencode($item->nama) }},%20saya%20dari%20SumekarKunci.%20Mengenai%20pesanan%20jasa%20kunci%20Anda..." target="_blank" class="px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold rounded-xl transition flex items-center gap-1.5 shadow-sm cursor-pointer">
                <i class="fab fa-whatsapp"></i> Tanya Pelanggan
            </a>
        </div>

    </div>
</div>
@endforeach

{{-- JavaScript Section --}}
<script>
    // Fungsi Kontrol Modal Detail dengan Animasi Halus
    function openDetailModal(id) {
        const modal = document.getElementById(`modal-detail-${id}`);
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            setTimeout(() => {
                const content = modal.querySelector('.modal-content');
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 20);
            document.body.style.overflow = 'hidden';
        }
    }

    function closeDetailModal(id) {
        const modal = document.getElementById(`modal-detail-${id}`);
        if (modal) {
            const content = modal.querySelector('.modal-content');
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-95', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }, 150);
            document.body.style.overflow = 'auto';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        
        // Event Listener: Tambah Baris Bahan Baru (Aman dari Bug Kloning Class)
        document.body.addEventListener('click', function (e) {
            if (e.target.closest('.btn-tambah-bahan')) {
                const btn = e.target.closest('.btn-tambah-bahan');
                const orderId = btn.getAttribute('data-id');
                const wrapper = document.getElementById(`bahan-wrapper-${orderId}`);
                const firstRow = wrapper.querySelector('.bahan-row');
                
                if (firstRow) {
                    const newRow = firstRow.cloneNode(true);
                    
                    // Reset value select option dan input Qty
                    newRow.querySelector('select').value = "";
                    newRow.querySelector('input').value = "";
                    
                    wrapper.appendChild(newRow);
                }
            }
        });

        // Event Listener: Hapus Baris Bahan Tertentu Menggunakan DOM Traversal Lebih Fleksibel
        document.body.addEventListener('click', function (e) {
            if (e.target.closest('.btn-hapus-bahan')) {
                const deleteBtn = e.target.closest('.btn-hapus-bahan');
                const row = deleteBtn.closest('.bahan-row');
                const wrapper = row.closest('[id^="bahan-wrapper-"]');
                const allRows = wrapper.querySelectorAll('.bahan-row');
                
                if (allRows.length > 1) {
                    row.remove();
                } else {
                    alert('Minimal Anda harus menginputkan 1 item bahan yang digunakan untuk melayani.');
                }
            }
        });

        // Menutup modal secara otomatis saat klik area luar backdrop
        window.addEventListener('click', function(e) {
            if (e.target.id.startsWith('modal-detail-')) {
                const id = e.target.id.replace('modal-detail-', '');
                closeDetailModal(id);
            }
        });
    });
</script>
@endsection