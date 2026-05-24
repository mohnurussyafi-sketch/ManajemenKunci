@extends('layouts.admin')

@section('title', 'Pesanan Masuk')

@section('admin_content')
<div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200">
    
    <div class="mb-6">
        <h3 class="text-base font-black text-slate-800">Manajemen Antrean Pesanan Masuk</h3>
        <p class="text-xs text-slate-500 font-medium">Tentukan harga nominal layanan atau tandai pekerjaan yang telah selesai dikerjakan.</p>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-xl text-xs font-bold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-600 rounded-xl text-xs font-bold">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-slate-150">
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 font-bold border-b border-slate-150">
                    <th class="p-4">ID Order</th>
                    <th class="p-4">Pelanggan & WA</th>
                    <th class="p-4">Detail Kerusakan / Kunci</th>
                    <th class="p-4">Alamat Lokasi</th>
                    <th class="p-4">Status Kerja / Bayar</th>
                    <th class="p-4 text-center">Aksi Pengelolaan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                @forelse($pesanan as $item)
                <tr class="hover:bg-slate-50/50 transition align-top">
                    <td class="p-4 font-bold text-slate-900">#SK-{{ $item->id }}</td>
                    
                    <td class="p-4">
                        <p class="font-bold text-slate-800">{{ $item->nama }}</p>
                        <a href="https://wa.me/{{ $item->wa }}" target="_blank" class="text-[11px] text-emerald-600 font-bold hover:underline flex items-center gap-1 mt-1">
                            <i class="fab fa-whatsapp"></i> Hubungi WA
                        </a>
                    </td>
                    
                    <td class="p-4">
                        <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded-md font-bold text-[10px] uppercase block w-fit mb-1">
                            {{ $item->tipe_kunci }}
                        </span>
                        <p class="text-slate-600 text-[11px] leading-relaxed italic mb-2">"{{ $item->keluhan }}"</p>
                        
                        <button type="button" onclick="openDetailModal('{{ $item->id }}')" class="px-2 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-md text-[10px] font-bold transition flex items-center gap-1 cursor-pointer">
                            <i class="fas fa-eye"></i> Lihat Detail Pesanan
                        </button>
                    </td>
                    
                    <td class="p-4 text-slate-500 max-w-xs break-words leading-tight">{{ $item->alamat }}</td>
                    
                    <td class="p-4">
                        <div class="space-y-1.5">
                            <span class="block w-fit text-[10px] px-2 py-0.5 rounded-md font-black uppercase {{ $item->status == 'pending' ? 'bg-amber-50 text-amber-600' : 'bg-blue-50 text-blue-600' }}">
                                {{ $item->status == 'pending' ? 'Antrean' : 'Diproses' }}
                            </span>
                            
                            <p class="text-[10px] text-slate-400 font-bold">
                                Tagihan: 
                                <span class="font-black {{ $item->nominal_pembayaran ? 'text-slate-700' : 'text-rose-500' }}">
                                    {{ $item->nominal_pembayaran ? 'Rp '.number_format($item->nominal_pembayaran, 0, ',', '.') : 'Belum Diisi' }}
                                </span>
                            </p>

                            {{-- INDIKATOR METODE PEMBAYARAN DI TABEL UTAMA --}}
                            @if(isset($item->metode_pembayaran) && $item->metode_pembayaran)
                                <div class="pt-1.5 border-t border-dashed border-slate-200 space-y-0.5">
                                    <p class="text-[9px] text-slate-400 font-bold uppercase tracking-wider">Metode:</p>
                                    <span class="inline-block text-[9px] px-1.5 py-0.5 font-bold rounded {{ strtolower($item->metode_pembayaran) == 'qris' ? 'bg-purple-50 text-purple-600 border border-purple-150' : (strtolower($item->metode_pembayaran) == 'transfer bank' ? 'bg-indigo-50 text-indigo-600 border border-indigo-150' : 'bg-slate-100 text-slate-700') }}">
                                        {{ $item->metode_pembayaran }}
                                    </span>
                                    
                                    @if(isset($item->status_pembayaran))
                                        <p class="text-[9px] font-extrabold {{ $item->status_pembayaran == 'Lunas' ? 'text-emerald-600' : 'text-amber-600' }}">
                                            ({{ $item->status_pembayaran }})
                                        </p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </td>
                    
                    <td class="p-4">
                        <div class="flex flex-col gap-2 items-center justify-center">
                            
                            {{-- Form 1: Update Nominal Harga --}}
                            <form action="{{ route('admin.pesanan.nominal', $item->id) }}" method="POST" class="flex items-center gap-1.5 w-full max-w-[180px]">
                                @csrf
                                <div class="relative w-full">
                                    <span class="absolute left-2 top-1/2 -translate-y-1/2 text-[10px] text-slate-400 font-bold">Rp</span>
                                    <input type="number" name="nominal_pembayaran" value="{{ $item->nominal_pembayaran }}" placeholder="Harga" required
                                           class="w-full pl-6 pr-2 py-1 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500 font-bold">
                                </div>
                                <button type="submit" title="Kirim/Update Nominal" class="px-2.5 py-1.5 bg-blue-600 text-white rounded-lg text-xs font-bold hover:bg-blue-700 transition shadow-sm cursor-pointer shrink-0">
                                    <i class="fas fa-paper-plane"></i>
                                </button>
                            </form>

                            {{-- Form 2: Konfirmasi Selesai & Pilih Pengurangan Stok Bahan Pelayanan --}}
                            <form action="{{ route('admin.pesanan.selesai', $item->id) }}" method="POST" onsubmit="return confirm('Apakah pekerjaan kunci ini benar-benar telah selesai dan pembayaran sudah diterima?')" class="w-full max-w-[180px] bg-slate-50 p-2 rounded-xl border border-slate-200">
                                @csrf
                                
                                {{-- INPUT PILIHAN BAHAN BAKU --}}
                                <div class="mb-2 text-[10px]">
                                    <label class="block font-bold text-slate-600 mb-1 uppercase tracking-tight">Bahan Digunakan:</label>
                                    
                                    {{-- Wrapper Baris Bahan Baku per Item Order --}}
                                    <div id="bahan-wrapper-{{ $item->id }}" class="space-y-1.5">
                                        <div class="flex gap-1 items-center bahan-row-{{ $item->id }}">
                                            <select name="bahan_id[]" class="w-full text-[10px] p-1 bg-white border border-slate-200 rounded focus:outline-none font-medium" required>
                                                <option value="">-- Pilih --</option>
                                                @foreach($stok_bahan as $b)
                                                    <option value="{{ $b->id }}">{{ $b->nama_bahan }} (Stok: {{ $b->stok }})</option>
                                                @endforeach
                                            </select>
                                            
                                            <input type="number" name="jumlah[]" min="1" placeholder="Qty" class="w-12 text-[10px] p-1 border border-slate-200 rounded text-center font-bold" required>
                                            
                                            <button type="button" class="text-rose-500 hover:text-rose-700 btn-hapus-bahan-{{ $item->id }} shrink-0">
                                                <i class="fas fa-trash-alt text-[9px]"></i>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Tombol Tambah Banyak Jenis Bahan sekaligus --}}
                                    <button type="button" data-id="{{ $item->id }}" class="btn-tambah-bahan mt-1.5 text-[9px] text-blue-600 font-bold flex items-center gap-0.5 hover:underline cursor-pointer">
                                        <i class="fas fa-plus-circle"></i> Tambah Bahan
                                    </button>
                                </div>

                                {{-- TOMBOL SUBMIT --}}
                                <button type="submit" class="w-full flex items-center justify-center gap-1 px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] rounded-lg transition shadow-sm cursor-pointer">
                                    <i class="fas fa-check-circle"></i> Selesai & Lunas
                                </button>
                            </form>

                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-slate-400 font-bold">Tidak ada antrean pesanan aktif atau belum diproses saat ini.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@foreach($pesanan as $item)
<div id="modal-detail-{{ $item->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-300">
    <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-200">
        
        <div class="flex justify-between items-center border-b border-slate-100 pb-3 mb-4">
            <div>
                <h4 class="text-sm font-black text-slate-800">Detail Lengkap Pesanan #SK-{{ $item->id }}</h4>
                <p class="text-[11px] text-slate-400 font-medium">Masuk: {{ $item->created_at->format('d M Y, H:i') }} WIB</p>
            </div>
            <button type="button" onclick="closeDetailModal('{{ $item->id }}')" class="text-slate-400 hover:text-slate-600 text-sm p-1 cursor-pointer">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="space-y-3 text-xs">
            <div class="grid grid-cols-3 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                <span class="text-slate-400 font-bold">Nama Pelanggan</span>
                <span class="col-span-2 text-slate-800 font-black">: {{ $item->nama }}</span>
            </div>

            <div class="grid grid-cols-3 p-2.5">
                <span class="text-slate-400 font-bold">WhatsApp</span>
                <span class="col-span-2 text-slate-800 font-bold">: 
                    <a href="https://wa.me/{{ $item->wa }}" target="_blank" class="text-emerald-600 hover:underline">
                        +{{ $item->wa }} <i class="fab fa-whatsapp ml-0.5"></i>
                    </a>
                </span>
            </div>

            <div class="grid grid-cols-3 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                <span class="text-slate-400 font-bold">Tipe Kunci</span>
                <span class="col-span-2 text-blue-600 font-black">: {{ $item->tipe_kunci }}</span>
            </div>

            <div class="grid grid-cols-3 p-2.5">
                <span class="text-slate-400 font-bold">Keluhan</span>
                <span class="col-span-2 text-slate-700 italic font-medium leading-relaxed">: "{{ $item->keluhan }}"</span>
            </div>

            <div class="grid grid-cols-3 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                <span class="text-slate-400 font-bold">Alamat Tujuan</span>
                <span class="col-span-2 text-slate-700 font-semibold leading-tight">: {{ $item->alamat }}</span>
            </div>

            <div class="grid grid-cols-3 p-2.5">
                <span class="text-slate-400 font-bold">Lokasi Maps</span>
                <span class="col-span-2 text-slate-800 font-medium">: 
                    @if($item->latitude && $item->longitude)
                        <a href="https://www.google.com/maps/search/?api=1&query={{ $item->latitude }},{{ $item->longitude }}" target="_blank" class="px-2 py-0.5 bg-rose-50 text-rose-600 rounded font-bold hover:bg-rose-100 transition inline-flex items-center gap-1">
                            <i class="fas fa-map-marker-alt"></i> Buka Google Maps
                        </a>
                    @else
                        <span class="text-slate-400 italic">Tidak menandai titik koordinat</span>
                    @endif
                </span>
            </div>

            {{-- INFORMASI METODE PEMBAYARAN DI DALAM MODAL DETAIL --}}
            <div class="grid grid-cols-3 bg-slate-50 p-2.5 rounded-xl border border-slate-100">
                <span class="text-slate-400 font-bold">Pembayaran</span>
                <div class="col-span-2 text-slate-800 font-bold flex flex-col gap-1">
                    <div>: 
                        @if(isset($item->metode_pembayaran) && $item->metode_pembayaran)
                            <span class="px-1.5 py-0.5 text-[10px] font-black rounded bg-slate-200 text-slate-800">
                                {{ $item->metode_pembayaran }}
                            </span>
                        @else
                            <span class="text-slate-400 font-medium italic">Belum memilih metode</span>
                        @endif
                    </div>
                    @if(isset($item->status_pembayaran) && $item->metode_pembayaran)
                        <div class="text-[11px] pl-1.5 font-extrabold {{ $item->status_pembayaran == 'Lunas' ? 'text-emerald-600' : 'text-amber-600' }}">
                            Status: {{ $item->status_pembayaran }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-6 pt-3 border-t border-slate-100 flex justify-end gap-2">
            <button type="button" onclick="closeDetailModal('{{ $item->id }}')" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-600 text-[11px] font-bold rounded-xl transition cursor-pointer">
                Tutup
            </button>
            <a href="https://wa.me/{{ $item->wa }}?text=Halo%20{{ urlencode($item->nama) }},%20saya%20dari%20SumekarKunci.%20Mengenai%20pesanan%20jasa%20kunci%20Anda..." target="_blank" class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-[11px] font-bold rounded-xl transition flex items-center gap-1 shadow-sm cursor-pointer">
                <i class="fab fa-whatsapp"></i> Tanya Pelanggan
            </a>
        </div>

    </div>
</div>
@endforeach

{{-- LOGIKA JAVASCRIPT --}}
<script>
    // Fungsi Kontrol Modal Detail (Pop-up)
    function openDetailModal(id) {
        const modal = document.getElementById(`modal-detail-${id}`);
        if (modal) {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }
    }

    function closeDetailModal(id) {
        const modal = document.getElementById(`modal-detail-${id}`);
        if (modal) {
            modal.classList.add('hidden');
            document.body.style.overflow = 'auto';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        
        // Event Listener untuk Tambah Baris Bahan Baru
        document.body.addEventListener('click', function (e) {
            if (e.target.closest('.btn-tambah-bahan')) {
                const btn = e.target.closest('.btn-tambah-bahan');
                const orderId = btn.getAttribute('data-id');
                
                const wrapper = document.getElementById(`bahan-wrapper-${orderId}`);
                const firstRow = document.querySelector(`.bahan-row-${orderId}`);
                
                if (firstRow) {
                    const newRow = firstRow.cloneNode(true);
                    
                    // Reset value select option dan input Qty pada baris duplikasi baru
                    newRow.querySelector('select').value = "";
                    newRow.querySelector('input').value = "";
                    
                    wrapper.appendChild(newRow);
                }
            }
        });

        // Event Listener untuk Hapus Baris Bahan Tertentu
        document.body.addEventListener('click', function (e) {
            const deleteBtn = e.target.closest('[class*="btn-hapus-bahan-"]');
            if (deleteBtn) {
                const className = deleteBtn.className;
                const match = className.match(/btn-hapus-bahan-(\d+)/);
                
                if (match) {
                    const orderId = match[1];
                    const rows = document.querySelectorAll(`.bahan-row-${orderId}`);
                    
                    if (rows.length > 1) {
                        deleteBtn.closest(`.bahan-row-${orderId}`).remove();
                    } else {
                        alert('Minimal Anda harus menginputkan 1 item bahan yang digunakan untuk melayani.');
                    }
                }
            }
        });

        // Menutup modal secara otomatis jika admin mengklik area luar kotak putih modal
        window.addEventListener('click', function(e) {
            if (e.target.id.startsWith('modal-detail-')) {
                e.target.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        });

    });
</script>
@endsection