@extends('layouts.admin')
@section('title', 'Ringkasan Utama')

@section('admin_content')
<div class="mb-8">
    <h3 class="text-xl font-black text-slate-800 tracking-tight">Ringkasan Operasional</h3>
    <p class="text-xs text-slate-500 mt-1">Pantau performa bisnis bengkel kunci kamu secara langsung di sini.</p>
</div>

<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center shrink-0">
            <i class="fas fa-shopping-bag text-base"></i>
        </div>
        <div class="min-w-0">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Hari Ini</span>
            <p class="text-lg font-black text-slate-800 leading-tight">{{ $total_order_hari_ini }} Order</p>
        </div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
            <i class="fas fa-wallet text-base"></i>
        </div>
        <div class="min-w-0">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Pendapatan</span>
            <p class="text-lg font-black text-slate-800 leading-tight">{{ $pendapatan_format }}</p>
        </div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
            <i class="fas fa-key text-base"></i>
        </div>
        <div class="min-w-0">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Stok Menipis</span>
            <p class="text-lg font-black text-rose-600 leading-tight">{{ $stok_menipis }} Jenis</p>
        </div>
    </div>

    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex items-center gap-4">
        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
            <i class="fas fa-users text-base"></i>
        </div>
        <div class="min-w-0">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Pelanggan</span>
            <p class="text-lg font-black text-slate-800 leading-tight">{{ $total_pelanggan }} User</p>
        </div>
    </div>
</div>

<div class="mb-4 flex items-center justify-between">
    <h4 class="text-xs font-black text-slate-700 uppercase tracking-wider">Aktivitas Antrean Terkini</h4>
    <a href="{{ route('admin.pesanan.index') }}" class="text-xs font-bold text-blue-600 hover:underline">Lihat Semua Antrean &rsaquo;</a>
</div>

<div class="overflow-x-auto rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-left text-xs border-collapse">
        <thead>
            <tr class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200">
                <th class="p-4">ID ORDER</th>
                <th class="p-4">NAMA PELANGGAN</th>
                <th class="p-4">JENIS LAYANAN</th>
                <th class="p-4">STATUS PEMBAYARAN</th>
                <th class="p-4 text-center">AKSI</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-slate-700 font-medium">
            @forelse($pesanan_terbaru as $item)
            <tr class="hover:bg-slate-50/50 transition">
                <td class="p-4 font-bold text-slate-900">#SK-{{ $item->id }}</td>
                
                <td class="p-4 font-bold text-slate-800">{{ $item->nama }}</td>
                
                <td class="p-4">
                    <span class="px-2.5 py-1 bg-blue-50 text-blue-600 rounded-md font-bold text-[11px]">
                        {{ $item->tipe_kunci }}
                    </span>
                </td>
                
                <td class="p-4">
                    @if($item->status_pembayaran == 'Lunas')
                        <span class="bg-emerald-50 text-emerald-600 text-[10px] px-2 py-0.5 rounded-md font-black">Lunas</span>
                    @elseif($item->status_pembayaran == 'Menunggu Pembayaran')
                        <span class="bg-amber-50 text-amber-600 text-[10px] px-2 py-0.5 rounded-md font-black">Menunggu Pembayaran</span>
                    @elseif($item->status_pembayaran == 'Menunggu Konfirmasi')
                        <span class="bg-indigo-50 text-indigo-600 text-[10px] px-2 py-0.5 rounded-md font-black">Menunggu Konfirmasi</span>
                    @else
                        <span class="bg-slate-100 text-slate-500 text-[10px] px-2 py-0.5 rounded-md font-black">Belum Ditentukan</span>
                    @endif
                </td>
                
                <td class="p-4">
                    <form action="{{ route('admin.pesanan.nominal', $item->id) }}" method="POST" class="flex items-center justify-center gap-2">
                        @csrf
                        <input type="number" name="nominal_pembayaran" value="{{ $item->nominal_pembayaran }}" placeholder="Input Rp" required
                               class="w-28 px-3 py-1 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-blue-500">
                        <button type="submit" class="px-3 py-1 text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition cursor-pointer shadow-sm">
                            Kirim
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="p-8 text-center text-slate-400 font-bold">Tidak ada antrean pesanan aktif dari pelanggan saat ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection