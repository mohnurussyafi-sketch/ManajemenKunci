@extends('layouts.admin')
@section('title', 'Data Pelanggan')

@section('admin_content')
<div class="mb-8">
    <h3 class="text-xl font-black text-slate-800 tracking-tight">Database Akun Pelanggan</h3>
    <p class="text-xs text-slate-500 mt-1">Daftar pengguna terdaftar yang memiliki akses antrean pemesanan digital.</p>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-100 text-[10px] font-bold text-slate-400 uppercase bg-slate-50/30">
                    <th class="py-4 px-6">Nama Lengkap</th>
                    <th class="py-4 px-6">Username</th>
                    <th class="py-4 px-6">Alamat Email Resmi</th>
                    <th class="py-4 px-6 text-right">Waktu Join</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs text-slate-600 font-medium">
                @forelse($users as $u)
                <tr class="hover:bg-slate-50/50 transition">
                    <td class="py-4 px-6 font-bold text-slate-800">{{ $u->name }}</td>
                    {{-- Penggabungan string murni untuk menghindari bentrokan directive Blade @ --}}
                    <td class="py-4 px-6 text-slate-500">{{ '@' . $u->username }}</td>
                    <td class="py-4 px-6 text-blue-600 font-mono text-[11px]">{{ $u->email }}</td>
                    <td class="py-4 px-6 text-right text-slate-400">
                        {{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-12 text-slate-400 italic">
                        Tidak ada user ber-role pelanggan yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection