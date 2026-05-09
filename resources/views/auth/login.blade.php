@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center px-4 py-12">
    <div class="max-w-md w-full space-y-8 bg-white p-10 rounded-3xl shadow-xl border border-slate-100 fade-in">
        <div class="text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-2xl text-white text-2xl mb-4 shadow-lg shadow-blue-200">
                <i class="fas fa-lock"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-slate-900">Selamat Datang</h2>
            <p class="mt-2 text-sm text-slate-500">Silakan masuk untuk mengelola pesanan kunci Anda</p>
        </div>

        {{-- Notifikasi Error --}}
        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4 rounded-lg animate-pulse">
                <p class="text-xs text-red-700 font-bold">
                    <i class="fas fa-exclamation-circle mr-1"></i> {{ $errors->first() }}
                </p>
            </div>
        @endif

        {{-- Form Login --}}
        <form class="mt-8 space-y-6" action="{{ route('login') }}" method="POST">
            @csrf
            <div class="space-y-4">
                {{-- Input Username --}}
                <div>
                    <label for="username" class="block text-sm font-semibold text-slate-700 ml-1">Username</label>
                    <div class="mt-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class="fas fa-user text-sm"></i>
                        </div>
                        <input id="username" name="username" type="text" required 
                            value="{{ old('username') }}"
                            class="block w-full pl-11 pr-4 py-3 border border-slate-200 rounded-xl leading-5 bg-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out sm:text-sm" 
                            placeholder="Masukkan username">
                    </div>
                </div>

                {{-- Input Password + Fitur Lihat Sandi --}}
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 ml-1">Kata Sandi</label>
                    <div class="mt-1 relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                            <i class="fas fa-key text-sm"></i>
                        </div>
                        <input id="password" name="password" type="password" required 
                            class="block w-full pl-11 pr-12 py-3 border border-slate-200 rounded-xl leading-5 bg-white placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-150 ease-in-out sm:text-sm" 
                            placeholder="••••••••">
                        
                        {{-- Tombol Toggle Mata --}}
                        <div class="absolute inset-y-0 right-0 pr-4 flex items-center">
                            <button type="button" onclick="togglePassword()" class="text-slate-400 hover:text-blue-600 focus:outline-none transition">
                                <i id="eye-icon" class="fas fa-eye text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300 rounded">
                    <label for="remember" class="ml-2 block text-xs text-slate-600">Ingat saya</label>
                </div>
                <div class="text-xs">
                    <a href="#" class="font-semibold text-blue-600 hover:text-blue-500">Lupa kata sandi?</a>
                </div>
            </div>

            <div>
                <button type="submit" 
                    class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-bold rounded-xl text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-lg shadow-blue-100 transition-all duration-300 hover:scale-[1.02]">
                    Masuk Sekarang
                </button>
            </div>
        </form>

        <div class="mt-6 text-center">
               <div class="mt-6 text-center text-sm">
                    <span class="text-slate-500">Belum punya akun?</span>
                    <a href="{{ route('register') }}" class="text-blue-600 font-bold hover:underline ml-1">
                        Daftar Gratis
                    </a>
                </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.remove('fa-eye');
            eyeIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.remove('fa-eye-slash');
            eyeIcon.classList.add('fa-eye');
        }
    }
</script>
@endpush