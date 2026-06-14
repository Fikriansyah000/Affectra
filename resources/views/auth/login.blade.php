@extends('layouts.guest')

@section('title', 'Affectra — Masuk')
@section('meta_description', 'Masuk ke Affectra untuk melanjutkan perjalanan belajarmu bersama dengan guru cerdas.')

@push('head')
<style>
    /* ═══ Login Page — Dark Glassmorphism ═══ */
    .login-scene {
        background: #07061a;
        min-height: 100vh;
        position: relative;
        overflow: hidden;
    }

    /* Animated floating blobs */
    .blob {
        position: absolute;
        border-radius: 50%;
        filter: blur(100px);
        opacity: 0.35;
        will-change: transform;
    }
    .blob--1 {
        width: 500px; height: 500px;
        top: -12%; left: 3%;
        background: var(--color-primary);
        animation: blobFloat1 22s ease-in-out infinite;
    }
    .blob--2 {
        width: 550px; height: 550px;
        bottom: -8%; right: -6%;
        background: var(--color-secondary);
        animation: blobFloat2 28s ease-in-out infinite;
    }
    .blob--3 {
        width: 400px; height: 400px;
        top: 50%; left: 30%;
        background: var(--color-tertiary-container);
        animation: blobFloat3 25s ease-in-out infinite;
    }
    .blob--4 {
        width: 300px; height: 300px;
        top: 75%; left: 70%;
        background: var(--color-primary-container);
        animation: blobFloat4 20s ease-in-out infinite;
    }

    @keyframes blobFloat1 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(60px, -40px) scale(1.15); }
        66% { transform: translate(-30px, 50px) scale(0.95); }
    }
    @keyframes blobFloat2 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(-50px, 70px) scale(1.2); }
        66% { transform: translate(40px, -30px) scale(0.9); }
    }
    @keyframes blobFloat3 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(40px, -50px) scale(1.1); }
    }
    @keyframes blobFloat4 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(-30px, 25px) scale(1.08); }
    }

    /* Glass card */
    .glass-login-card {
        background: rgba(255, 255, 255, 0.05);
        backdrop-filter: blur(40px) saturate(1.4);
        -webkit-backdrop-filter: blur(40px) saturate(1.4);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow:
            0 24px 64px rgba(0, 0, 0, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.06);
    }

    /* Glass input */
    .glass-field {
        background: rgba(255, 255, 255, 0.05);
        border: 1px solid rgba(255, 255, 255, 0.08);
        color: #fff;
        transition: all 0.25s ease;
    }
    .glass-field::placeholder {
        color: rgba(255, 255, 255, 0.25);
    }
    .glass-field:focus {
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.25);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--color-primary) 15%, transparent);
    }

    /* Neon glow button */
    .btn-glow {
        background: var(--color-primary);
        box-shadow: 0 0 28px color-mix(in srgb, var(--color-primary) 35%, transparent);
        transition: all 0.2s ease;
    }
    .btn-glow:hover {
        background: var(--color-primary-container);
        box-shadow: 0 0 36px color-mix(in srgb, var(--color-primary) 50%, transparent);
        transform: translateY(-1px);
    }
    .btn-glow:active {
        transform: scale(0.98) translateY(0);
    }

    /* Fade-in animation */
    .fade-up {
        animation: fadeUp 0.7s ease-out both;
    }
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(18px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Custom checkbox for dark theme */
    .dark-check {
        accent-color: var(--color-primary);
    }
</style>
@endpush

@section('body')
<div class="login-scene flex items-center justify-center px-4 py-8 sm:py-10">
    {{-- Animated Background Blobs --}}
    <div class="blob blob--1"></div>
    <div class="blob blob--2"></div>
    <div class="blob blob--3"></div>
    <div class="blob blob--4"></div>

    {{-- Login Card --}}
    <main class="w-full max-w-md relative z-10 fade-up" id="login-card">
        <div class="glass-login-card rounded-3xl p-8 sm:p-10 flex flex-col items-center">

            {{-- Logo Section --}}
            <div class="mb-8 flex flex-col items-center">
                <!-- <div class="w-14 h-14 rounded-2xl bg-primary flex items-center justify-center mb-5" style="box-shadow: 0 0 24px color-mix(in srgb, var(--color-primary) 50%, transparent);">
                    <span class="material-symbols-outlined text-white text-[28px]" style="font-variation-settings: 'FILL' 1;">psychology</span>
                </div> -->
                <h1 class="text-2xl sm:text-3xl font-black tracking-tighter text-white mb-2">Affectra</h1>
                <p class="text-sm sm:text-base text-white/55 text-center font-medium leading-relaxed max-w-[300px]">
                    Selamat datang kembali! Mari lanjutkan perjalanan belajarmu dengan penuh semangat.
                </p>
            </div>

            {{-- Login Form --}}
            <form class="w-full space-y-5 sm:space-y-6" method="POST" action="{{ url('/login') }}" id="login-form">
                @csrf

                {{-- Email Field --}}
                <div class="space-y-2">
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40 ml-1" for="email">Alamat Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-white/35 group-focus-within:text-white/65 transition-colors">
                            <span class="material-symbols-outlined text-xl">mail</span>
                        </div>
                        <input
                            class="w-full glass-field rounded-2xl py-4 pl-12 pr-4 text-sm font-medium outline-none"
                            id="email"
                            name="email"
                            placeholder="nama@email.com"
                            type="email"
                            required
                            value="{{ old('email') }}"
                        />
                    </div>
                    @error('email')
                        <p class="text-xs text-error ml-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Field --}}
                <div class="space-y-2">
                    <div class="flex justify-between items-center px-1">
                        <label class="block text-[10px] font-bold uppercase tracking-widest text-white/40" for="password">Kata Sandi</label>
                        <a class="text-[11px] text-white/35 hover:text-white/60 transition-colors" href="#">Lupa sandi?</a>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none text-white/35 group-focus-within:text-white/65 transition-colors">
                            <span class="material-symbols-outlined text-xl">lock</span>
                        </div>
                        <input
                            class="w-full glass-field rounded-2xl py-4 pl-12 pr-4 text-sm font-medium outline-none"
                            id="password"
                            name="password"
                            placeholder="••••••••"
                            type="password"
                            required
                        />
                    </div>
                    @error('password')
                        <p class="text-xs text-error ml-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center gap-2 ml-1">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded-md dark-check cursor-pointer" />
                    <label for="remember" class="text-sm text-white/45 cursor-pointer">Ingat saya</label>
                </div>

                {{-- Submit Button --}}
                <button
                    class="w-full btn-glow text-white font-bold py-4 rounded-2xl tracking-widest text-sm mt-1"
                    type="submit"
                    id="login-button"
                >
                    MASUK
                </button>
            </form>

            {{-- Footer Link --}}
            <div class="mt-8 text-sm font-medium text-white/45">
                Belum punya akun?
                <a class="text-white font-bold hover:underline underline-offset-4 decoration-2" href="{{ url('/register') }}">Daftar di sini</a>
            </div>
        </div>

        {{-- Utility Footer --}}
        <footer class="mt-8 flex flex-wrap justify-center gap-4 sm:gap-8 text-[10px] font-bold uppercase tracking-widest text-white/25">
            <a class="hover:text-white/50 transition-colors" href="#">Syarat & Ketentuan</a>
            <a class="hover:text-white/50 transition-colors" href="#">Kebijakan Privasi</a>
            <a class="hover:text-white/50 transition-colors" href="#">Bantuan</a>
        </footer>
    </main>
</div>
@endsection
