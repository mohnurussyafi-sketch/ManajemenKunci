@extends('layouts.admin')

@section('title', 'Stok Material Kunci')

@section('admin_content')
<div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-200" 
     x-data="{ openTambah: false, openEdit: false, editData: {id: '', nama_bahan: '', stok: '', satuan: '', harga_modal: ''} }">
    
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h3 class="text-base font-black text-slate-800">Logistik & Stok Material Kunci</h3>
            <p class="text-xs text-slate-500 font-medium">Kelola ketersediaan bahan baku duplikat dan pembuatan kunci.</p>
        </div>
        <button @click="openTambah = true" class="flex items-center justify-center gap-2 px-4 py-2 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition cursor-pointer shadow-sm">
            <i class="fas fa-plus"></i> Tambah Bahan Baru
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-50 border border-emerald-200 text-emerald-600 rounded-xl text-xs font-bold">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-xl border border-slate-150">
        <table class="w-full text-left text-xs border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 font-bold border-b border-slate-150">
                    <th class="p-4">No</th>
                    <th class="p-4">Nama Bahan / Material</th>
                    <th class="p-4">Jumlah Stok</th>
                    <th class="p-4">Harga Modal</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
                @forelse($materials as $index => $item)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="p-4 text-slate-400 font-bold">{{ $index + 1 }}</td>
                    <td class="p-4 font-bold text-slate-900">{{ $item->nama_bahan }}</td>
                    <td class="p-4">
                        <span class="px-2 py-0.5 rounded-md font-bold {{ $item->stok < 10 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-700' }}">
                            {{ $item->stok }} {{ $item->satuan }}
                        </span>
                    </td>
                    <td class="p-4">Rp {{ number_format($item->harga_modal, 0, ',', '.') }}</td>
                    <td class="p-4 flex items-center justify-center gap-2">
                        <button @click="
                            editData = { 
                                id: '{{ $item->id }}', 
                                nama_bahan: '{{ addslashes($item->nama_bahan) }}', 
                                stok: '{{ $item->stok }}', 
                                satuan: '{{ addslashes($item->satuan) }}', 
                                harga_modal: '{{ $item->harga_modal }}' 
                            };
                            openEdit = true;
                        " class="p-2 text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition cursor-pointer">
                            <i class="fas fa-edit"></i>
                        </button>
                        
                        <form action="{{ route('admin.stok.hapus', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus bahan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition cursor-pointer">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-8 text-center text-slate-400 font-bold">Belum ada data material kunci.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div x-show="openTambah" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" x-cloak>
        <div @click.away="openTambah = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-100">
            <h4 class="text-sm font-black text-slate-900 mb-4">Tambah Material Baru</h4>
            <form action="{{ route('admin.stok.simpan') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Nama Bahan</label>
                    <input type="text" name="nama_bahan" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Jumlah Stok</label>
                        <input type="number" name="stok" required min="0" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Satuan</label>
                        <input type="text" name="satuan" value="Pcs" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Harga Modal per Satuan (Rp)</label>
                    <input type="number" name="harga_modal" min="0" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openTambah = false" class="px-4 py-2 text-xs font-bold text-slate-500 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition cursor-pointer">Simpan Bahan</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="openEdit" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60" x-cloak>
        <div @click.away="openEdit = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl border border-slate-100">
            <h4 class="text-sm font-black text-slate-900 mb-4">Ubah Data Material</h4>
            <form :action="'{{ route('admin.stok.index') }}' + '/' + editData.id + '/update'" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Nama Bahan</label>
                    <input type="text" name="nama_bahan" x-model="editData.nama_bahan" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Jumlah Stok</label>
                        <input type="number" name="stok" x-model="editData.stok" required min="0" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Satuan</label>
                        <input type="text" name="satuan" x-model="editData.satuan" required class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-500 uppercase mb-1">Harga Modal (Rp)</label>
                    <input type="number" name="harga_modal" x-model="editData.harga_modal" min="0" class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openEdit = false" class="px-4 py-2 text-xs font-bold text-slate-500 bg-slate-100 hover:bg-slate-200 rounded-xl transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition cursor-pointer">Perbarui Data</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection