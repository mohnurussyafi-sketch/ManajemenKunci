@extends('layouts.app')
@section('content')
<div class="max-w-4xl mx-auto py-12 px-4">
    <h2 class="text-2xl font-bold mb-6">Status Pesanan Saya</h2>
    
    @foreach($user_pesanan as $p)
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 mb-4 flex justify-between items-center">
        <div>
            <h4 class="font-bold">Order #{{ $p->id }}</h4>
            <p class="text-slate-500 text-sm">{{ $p->created_at->format('d M Y, H:i') }}</p>
        </div>
        
        <div class="text-right">
            @if($p->status == 'pending')
                <div class="text-yellow-600 font-bold flex items-center gap-2">
                    <i class="fas fa-clock"></i> Menunggu Konfirmasi Admin
                </div>
            @elseif($p->status == 'diterima')
                <div class="text-green-600 font-bold flex items-center gap-2">
                    <i class="fas fa-check-circle"></i> Pesanan Diterima (Teknisi Menuju Lokasi)
                </div>
            @else
                <div class="text-red-600 font-bold flex items-center gap-2">
                    <i class="fas fa-times-circle"></i> Pesanan Ditolak
                </div>
            @endif
        </div>
    </div>
    @endforeach
</div>
@endsection