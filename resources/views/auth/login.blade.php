@extends('layouts.app')

@section('title', 'Login')

@section('content')

<style>
/* =============================================
   LOGIN PAGE — LIGHT / PUTIH BERSIH
============================================= */

.login-bg {
    min-height: 90vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 48px 16px;
    position: relative;
    overflow: hidden;
    background: #f8fafc;
}

/* Orb lembut di latar putih */
.login-orb {
    position: absolute;
    border-radius: 50%;
    filter: blur(90px);
    pointer-events: none;
    animation: loginOrbFloat 8s ease-in-out infinite;
}
.login-orb-1 {
    width: 500px; height: 500px;
    background: rgba(59,130,246,0.09);
    top: -180px; left: -140px;
    animation-delay: 0s;
}
.login-orb-2 {
    width: 400px; height: 400px;
    background: rgba(99,102,241,0.07);
    bottom: -120px; right: -100px;
    animation-delay: 4s;
}
.login-orb-3 {
    width: 260px; height: 260px;
    background: rgba(6,182,212,0.06);
    top: 40%; left: 55%;
    animation-delay: 2s;
}
@keyframes loginOrbFloat {
    0%, 100% { transform: translateY(0) scale(1); }
    50%       { transform: translateY(-20px) scale(1.05); }
}

/* dot pattern halus */
.login-bg::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: radial-gradient(rgba(99,130,246,0.08) 1px, transparent 1px);
    background-size: 28px 28px;
    pointer-events: none;
}

/* ---- CARD ---- */
@keyframes loginCardIn {
    from { opacity: 0; transform: translateY(36px) scale(0.97); }
    to   { opacity: 1; transform: translateY(0) scale(1); }
}
.login-card {
    position: relative;
    z-index: 10;
    width: 100%;
    max-width: 440px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 28px;
    padding: 40px 36px;
    box-shadow:
        0 4px 6px -1px rgba(0,0,0,0.04),
        0 20px 60px -16px rgba(37,99,235,0.12),
        0 0 0 1px rgba(255,255,255,0.9) inset;
    animation: loginCardIn 0.7s cubic-bezier(0.22,1,0.36,1) both;
}
/* garis biru tipis di atas card */
.login-card::before {
    content: '';
    position: absolute;
    top: 0; left: 12%; right: 12%;
    height: 3px;
    background: linear-gradient(90deg, #2563eb, #6366f1, #2563eb);
    background-size: 200% auto;
    border-radius: 999px;
    animation: shimmerLine 3s linear infinite;
}
@keyframes shimmerLine {
    0%   { background-position: -200% center; }
    100% { background-position:  200% center; }
}

/* ---- ICON ---- */
@keyframes iconPop {
    0%   { transform: scale(0.5) rotate(-15deg); opacity: 0; }
    70%  { transform: scale(1.12) rotate(4deg);  opacity: 1; }
    100% { transform: scale(1) rotate(0deg);     opacity: 1; }
}
.login-icon-wrap {
    width: 68px; height: 68px;
    background: linear-gradient(135deg, #2563eb, #4f46e5);
    border-radius: 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    color: #fff;
    margin-bottom: 16px;
    box-shadow: 0 10px 28px -6px rgba(37,99,235,0.40);
    animation: iconPop 0.6s cubic-bezier(0.22,1,0.36,1) 0.3s both;
}

/* ---- TITLES ---- */
.login-title {
    font-size: 28px;
    font-weight: 800;
    color: #0f172a;
    animation: loginCardIn 0.6s ease 0.35s both;
}
.login-subtitle {
    font-size: 13px;
    color: #64748b;
    margin-top: 6px;
    animation: loginCardIn 0.6s ease 0.45s both;
}

/* ---- ERROR ---- */
.login-error {
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 12px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: loginCardIn 0.4s ease both;
}
.login-error i { color: #ef4444; font-size: 14px; }
.login-error p { color: #b91c1c; font-size: 12px; font-weight: 600; }

/* ---- LABEL ---- */
.login-label {
    display: block;
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 8px;
    letter-spacing: 0.04em;
    text-transform: uppercase;
}

/* ---- INPUT ---- */
.login-input-wrap { position: relative; }
.login-input-icon {
    position: absolute;
    left: 14px; top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 13px;
    pointer-events: none;
    transition: color 0.25s ease;
}
.login-input {
    width: 100%;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 13px 14px 13px 42px;
    color: #0f172a;
    font-size: 14px;
    outline: none;
    transition: border-color 0.25s ease, background 0.25s ease, box-shadow 0.25s ease;
}
.login-input::placeholder { color: #94a3b8; }
.login-input:focus {
    border-color: #2563eb;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.10);
}
.login-input-wrap:focus-within .login-input-icon { color: #2563eb; }
.login-input-pr { padding-right: 46px; }

/* toggle btn */
.login-toggle-btn {
    position: absolute;
    right: 14px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none;
    cursor: pointer; color: #94a3b8;
    font-size: 13px; padding: 0;
    transition: color 0.2s ease;
}
.login-toggle-btn:hover { color: #2563eb; }

/* ---- REMEMBER ROW ---- */
.login-remember-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
}
.login-checkbox-label {
    display: flex; align-items: center; gap: 8px;
    font-size: 12px; color: #64748b; cursor: pointer;
}
.login-checkbox { accent-color: #2563eb; width: 15px; height: 15px; }
.login-forgot {
    font-size: 12px; font-weight: 700;
    color: #2563eb; text-decoration: none;
    transition: color 0.2s ease;
}
.login-forgot:hover { color: #1d4ed8; }

/* ---- BUTTON ---- */
.login-btn {
    width: 100%; padding: 14px;
    background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
    border: none; border-radius: 14px;
    color: #fff; font-size: 14px; font-weight: 800;
    letter-spacing: 0.04em; cursor: pointer;
    position: relative; overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    box-shadow: 0 8px 24px -6px rgba(37,99,235,0.45);
}
.login-btn::after {
    content: '';
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(255,255,255,0.18), transparent);
    opacity: 0; transition: opacity 0.3s ease; border-radius: inherit;
}
.login-btn:hover { transform: translateY(-3px); box-shadow: 0 16px 36px -8px rgba(37,99,235,0.50); }
.login-btn:hover::after { opacity: 1; }
.login-btn:active { transform: translateY(0); }

/* spinner */
.btn-text { transition: opacity 0.2s ease; }
.btn-spinner {
    display: none; width: 18px; height: 18px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top-color: #fff; border-radius: 50%;
    animation: spin 0.7s linear infinite;
    position: absolute; left: 50%; top: 50%;
    transform: translate(-50%,-50%);
}
@keyframes spin { to { transform: translate(-50%,-50%) rotate(360deg); } }
.login-btn.loading .btn-text { opacity: 0; }
.login-btn.loading .btn-spinner { display: block; }

/* ---- DIVIDER ---- */
.login-divider { display: flex; align-items: center; gap: 12px; }
.login-divider-line { flex: 1; height: 1px; background: #e2e8f0; }
.login-divider-text { font-size: 11px; color: #94a3b8; font-weight: 600; }

/* ---- REGISTER ---- */
.login-register-text { text-align: center; font-size: 13px; color: #64748b; }
.login-register-link {
    color: #2563eb; font-weight: 700;
    text-decoration: none; margin-left: 4px;
    position: relative; transition: color 0.2s ease;
}
.login-register-link::after {
    content: ''; position: absolute;
    bottom: -1px; left: 0;
    width: 0; height: 2px;
    background: #2563eb; border-radius: 999px;
    transition: width 0.25s ease;
}
.login-register-link:hover { color: #1d4ed8; }
.login-register-link:hover::after { width: 100%; }

/* stagger */
.lf-1 { animation: loginCardIn 0.5s ease 0.50s both; }
.lf-2 { animation: loginCardIn 0.5s ease 0.60s both; }
.lf-3 { animation: loginCardIn 0.5s ease 0.70s both; }
.lf-4 { animation: loginCardIn 0.5s ease 0.80s both; }
.lf-5 { animation: loginCardIn 0.5s ease 0.90s both; }
.lf-6 { animation: loginCardIn 0.5s ease 1.00s both; }
</style>

<div class="login-bg">
    <div class="login-orb login-orb-1"></div>
    <div class="login-orb login-orb-2"></div>
    <div class="login-orb login-orb-3"></div>

    <div class="login-card">

        {{-- Header --}}
        <div class="text-center mb-8">
            <div class="login-icon-wrap mx-auto">
                <i class="fas fa-key"></i>
            </div>
            <h2 class="login-title">Selamat Datang</h2>
            <p class="login-subtitle">Silakan masuk untuk mengelola pesanan kunci Anda</p>
        </div>

        {{-- Notifikasi Error --}}
        @if($errors->any())
            <div class="login-error mb-6">
                <i class="fas fa-exclamation-circle"></i>
                <p>{{ $errors->first() }}</p>
            </div>
        @endif

        {{-- Form --}}
        <form action="{{ route('login') }}" method="POST" id="loginForm" class="space-y-5">
            @csrf

            {{-- Username --}}
            <div class="lf-1">
                <label for="username" class="login-label">Username</label>
                <div class="login-input-wrap">
                    <input id="username" name="username" type="text" required
                        value="{{ old('username') }}"
                        class="login-input"
                        placeholder="Masukkan username">
                    <i class="fas fa-user login-input-icon"></i>
                </div>
            </div>

            {{-- Password --}}
            <div class="lf-2">
                <label for="password" class="login-label">Kata Sandi</label>
                <div class="login-input-wrap">
                    <input id="password" name="password" type="password" required
                        class="login-input login-input-pr"
                        placeholder="••••••••">
                    <i class="fas fa-lock login-input-icon"></i>
                    <button type="button" onclick="togglePassword()" class="login-toggle-btn">
                        <i id="eye-icon" class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            {{-- Remember & Forgot --}}
            <div class="lf-3 login-remember-row">
                <label class="login-checkbox-label">
                    <input id="remember" name="remember" type="checkbox" class="login-checkbox">
                    Ingat saya
                </label>
                <a href="#" class="login-forgot">Lupa kata sandi?</a>
            </div>

            {{-- Submit --}}
            <div class="lf-4">
                <button type="submit" class="login-btn" id="loginBtn">
                    <span class="btn-text">Masuk Sekarang</span>
                    <span class="btn-spinner"></span>
                </button>
            </div>

            {{-- Divider --}}
            <div class="lf-5 login-divider">
                <div class="login-divider-line"></div>
                <span class="login-divider-text">atau</span>
                <div class="login-divider-line"></div>
            </div>

            {{-- Register --}}
            <div class="lf-6">
                <p class="login-register-text">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="login-register-link">Daftar Gratis</a>
                </p>
            </div>

        </form>
    </div>
</div>

<script>
    function togglePassword() {
        var input = document.getElementById('password');
        var icon  = document.getElementById('eye-icon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    document.getElementById('loginForm').addEventListener('submit', function () {
        document.getElementById('loginBtn').classList.add('loading');
    });

    document.querySelectorAll('.login-input').forEach(function(input) {
        input.addEventListener('focus', function() {
            var icon = this.parentElement.querySelector('.login-input-icon');
            if (icon) icon.style.color = '#2563eb';
        });
        input.addEventListener('blur', function() {
            var icon = this.parentElement.querySelector('.login-input-icon');
            if (icon) icon.style.color = '#94a3b8';
        });
    });
</script>

@endsection