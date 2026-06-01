@extends('layouts.app')

@section('title', 'Daftar Akun Baru - Sumekar Kunci')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-slate-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-3xl shadow-xl border border-slate-100">
        <div>
            <h2 class="text-center text-3xl font-extrabold text-slate-900">Buat Akun Baru</h2>
            <p class="mt-2 text-center text-sm text-slate-500">
                Sudah punya akun? 
                <a href="{{ route('login') }}" class="font-bold text-indigo-600 hover:text-indigo-500">Masuk di sini</a>
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-rose-50 text-rose-600 p-4 rounded-xl text-sm">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 1. Menambahkan autocomplete="off" pada form utama --}}
        <form class="mt-8 space-y-4" action="{{ route('register') }}" method="POST" autocomplete="off">
            @csrf
            <div class="space-y-4">
                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                    <input type="text" name="name" required value="{{ old('name') }}" autocomplete="off" class="w-full mt-1 px-4 py-3 rounded-xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition text-sm" placeholder="Contoh: Angga Syafiq">
                </div>

                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Username</label>
                    {{-- 2. Menggunakan 'new-username' agar Chrome tahu ini bukan form login akun lama --}}
                    <input type="text" name="username" required value="{{ old('username') }}" autocomplete="new-username" class="w-full mt-1 px-4 py-3 rounded-xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition text-sm" placeholder="untuk login...">
                </div>

                <div>
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Email</label>
                    {{-- 3. Menggunakan 'one-time-code' adalah trik paling ampuh memaksa Chrome tidak memunculkan drop-down email lama --}}
                    <input type="email" name="email" required value="{{ old('email') }}" autocomplete="one-time-code" class="w-full mt-1 px-4 py-3 rounded-xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition text-sm" placeholder="email@contoh.com">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Password</label>
                        <input type="password" name="password" required autocomplete="new-password" class="w-full mt-1 px-4 py-3 rounded-xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition text-sm" placeholder="••••••••">
                    </div>
                    <div>
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest ml-1">Konfirmasi</label>
                        <input type="password" name="password_confirmation" required autocomplete="new-password" class="w-full mt-1 px-4 py-3 rounded-xl bg-slate-50 border-transparent focus:bg-white focus:ring-2 focus:ring-indigo-500 transition text-sm" placeholder="••••••••">
                    </div>
                </div>
            </div>

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-300 shadow-lg shadow-indigo-100">
                    Daftar Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection