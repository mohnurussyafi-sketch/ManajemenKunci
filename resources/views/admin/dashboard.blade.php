@extends('layouts.app')

@section('title', 'Admin Dashboard - Sumekar Kunci')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Panel Kendali Admin</h1>
            <p class="text-slate-500 mt-1">Selamat datang kembali, {{ auth()->user()->name }}. Kelola operasional hari ini.</p>
        </div>
        <div class="flex gap-4">
            <div class="bg-white px-5 py-3 rounded-2xl shadow-sm border border-slate-100 min-w-[120px]">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Pesanan Baru</p>
                <p class="text-xl font-bold text-blue-600">{{ $all_pesanan->where('status', 'pending')->count() }}</p>
            </div>
            <div class="bg-white px-5 py-3 rounded-2xl shadow-sm border border-slate-100 min-w-[120px]">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Total Berita</p>
                <p class="text-xl font-bold text-indigo-600">{{ $all_berita->count() }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-6 border-b border-slate-50 bg-slate-50/50">
                    <h2 class="font-bold text-slate-800 flex items-center gap-2">
                        <i class="fas fa-shopping-cart text-blue-500"></i> Daftar Pesanan Masuk
                    </h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-[10px] uppercase tracking-widest text-slate-400 border-b border-slate-50">
                                <th class="px-6 py-4 font-semibold">Pelanggan</th>
                                <th class="px-6 py-4 font-semibold">Status</th>
                                <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($all_pesanan as $p)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-700">{{ $p->nama }}</p>
                                    <p class="text-xs text-slate-400 truncate max-w-[200px]">{{ $p->alamat }}</p>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-1 rounded-lg text-[10px] font-bold uppercase 
                                        {{ $p->status == 'pending' ? 'bg-amber-100 text-amber-600' : '' }}
                                        {{ $p->status == 'diterima' ? 'bg-emerald-100 text-emerald-600' : '' }}
                                        {{ $p->status == 'ditolak' ? 'bg-rose-100 text-rose-600' : '' }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <div class="flex justify-center gap-2">
                                        @if($p->status == 'pending')
                                            <form action="{{ route('admin.pesanan.update', [$p->id, 'diterima']) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="w-8 h-8 rounded-lg bg-emerald-500 text-white flex items-center justify-center hover:bg-emerald-600 transition shadow-lg shadow-emerald-100" title="Terima">
                                                    <i class="fas fa-check text-xs"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.pesanan.update', [$p->id, 'ditolak']) }}" method="POST">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="w-8 h-8 rounded-lg bg-rose-500 text-white flex items-center justify-center hover:bg-rose-600 transition shadow-lg shadow-rose-100" title="Tolak">
                                                    <i class="fas fa-times text-xs"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-[10px] text-slate-300 font-bold uppercase italic">Selesai</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-10 text-center text-slate-400 italic text-sm">Belum ada pesanan masuk.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-8">
            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 p-6">
                <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-plus-circle text-indigo-500"></i> Buat Berita Baru
                </h3>
                <form action="{{ route('admin.berita.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Judul</label>
                        <input type="text" name="judul" required class="w-full mt-1 px-4 py-3 rounded-xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition text-sm" placeholder="Judul berita atau promo...">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Isi Berita</label>
                        <textarea name="isi" rows="3" required class="w-full mt-1 px-4 py-3 rounded-xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition text-sm" placeholder="Detail informasi..."></textarea>
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Unggah Foto</label>
                        <input type="file" name="foto" accept="image/*" class="w-full mt-1 text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer">
                    </div>
                    <button type="submit" class="w-full py-3 bg-indigo-600 text-white rounded-xl font-bold text-sm hover:bg-indigo-700 transition shadow-lg shadow-indigo-100">
                        Terbitkan Sekarang
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden">
                <div class="p-4 border-b border-slate-50 bg-slate-50/50 flex justify-between items-center">
                    <h3 class="font-bold text-sm text-slate-800">Berita Terbit</h3>
                    <span class="text-[10px] bg-slate-200 px-2 py-0.5 rounded-full font-bold text-slate-500">{{ $all_berita->count() }}</span>
                </div>
                <div class="divide-y divide-slate-50 max-h-[400px] overflow-y-auto">
                    @forelse($all_berita as $b)
                    <div class="p-4 flex items-center justify-between group hover:bg-slate-50 transition">
                        <div class="flex-1 min-w-0 mr-4">
                            <p class="text-sm font-bold text-slate-700 truncate">{{ $b->judul }}</p>
                            <p class="text-[10px] text-slate-400">{{ $b->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="flex items-center gap-1">
                            <a href="{{ route('berita.detail', $b->id) }}" target="_blank" class="text-slate-400 hover:text-blue-500 p-2 transition" title="Lihat">
                                <i class="fas fa-eye text-sm"></i>
                            </a>
                            <form action="{{ route('admin.berita.hapus', $b->id) }}" method="POST" onsubmit="return confirm('Hapus berita ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-600 p-2 transition" title="Hapus">
                                    <i class="fas fa-trash-alt text-sm"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                    @empty
                    <div class="p-10 text-center">
                        <i class="fas fa-newspaper text-slate-200 text-3xl mb-2"></i>
                        <p class="text-xs text-slate-400 italic">Belum ada berita.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="mt-12 flex justify-center border-t border-slate-100 pt-10">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="flex items-center gap-2 text-slate-400 hover:text-rose-500 font-bold text-sm transition duration-300">
                <i class="fas fa-power-off"></i> Akhiri Sesi Admin
            </button>
        </form>
    </div>
</div>
@endsection