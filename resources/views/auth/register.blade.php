@extends('layouts.guest')

@section('title', 'Affectra — Daftar Akun')
@section('meta_description', 'Daftar akun Affectra dan bergabung dengan komunitas pelajar yang empatik.')

@push('head')
<style>
    /* ═══ Register Page — Split Dark/Light ═══ */

    /* Left Panel: Deep dark with animated blobs */
    .brand-panel {
        background: #07061a;
        position: relative;
        overflow: hidden;
    }

    .blob-reg {
        position: absolute;
        border-radius: 50%;
        filter: blur(100px);
        opacity: 0.35;
        will-change: transform;
    }
    .blob-reg--1 {
        width: 500px; height: 500px;
        top: -15%; left: -15%;
        background: var(--color-primary);
        animation: regBlob1 18s ease-in-out infinite;
    }
    .blob-reg--2 {
        width: 600px; height: 600px;
        bottom: -10%; right: -15%;
        background: var(--color-secondary);
        animation: regBlob2 22s ease-in-out infinite;
    }
    .blob-reg--3 {
        width: 400px; height: 400px;
        top: 45%; left: 25%;
        background: var(--color-tertiary-container);
        animation: regBlob3 20s ease-in-out infinite;
    }

    @keyframes regBlob1 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(50px, -30px) scale(1.15); }
        66% { transform: translate(-20px, 40px) scale(0.95); }
    }
    @keyframes regBlob2 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        33% { transform: translate(-40px, 60px) scale(1.25); }
        66% { transform: translate(30px, -20px) scale(0.9); }
    }
    @keyframes regBlob3 {
        0%, 100% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(35px, -45px) scale(1.1); }
    }

    /* Right Panel */
    .form-panel {
        background: var(--color-surface);
    }

    /* Form Card styling */
    .reg-card {
        background: var(--color-surface-container-lowest);
        border: 1px solid color-mix(in srgb, var(--color-outline-variant) 15%, transparent);
        box-shadow:
            0 24px 64px color-mix(in srgb, var(--color-on-surface) 6%, transparent),
            0 8px 24px color-mix(in srgb, var(--color-on-surface) 4%, transparent);
    }

    /* Input light mode style (matches the Empathic Scholar reference) */
    .reg-input {
        background: var(--color-surface-container-low);
        border: 1px solid transparent;
        color: var(--color-on-surface);
        transition: all 0.25s ease;
    }
    .reg-input::placeholder {
        color: var(--color-outline);
    }
    .reg-input:focus {
        background: var(--color-surface-container-lowest);
        border-color: color-mix(in srgb, var(--color-primary) 15%, transparent);
        box-shadow: 0 0 0 3px color-mix(in srgb, var(--color-primary) 10%, transparent);
    }

    /* Role toggle buttons */
    .role-btn {
        transition: all 0.2s ease;
    }
    .role-btn--active {
        background: var(--color-primary) !important;
        color: #fff !important;
        box-shadow: 0 8px 20px color-mix(in srgb, var(--color-primary) 25%, transparent);
    }
    .role-btn--inactive {
        background: var(--color-surface-container-low);
        color: var(--color-on-surface);
    }
    .role-btn--inactive:hover {
        background: var(--color-surface-container-high);
    }

    /* Submit button */
    .btn-register {
        background: var(--color-primary);
        color: #fff;
        box-shadow: 0 8px 28px color-mix(in srgb, var(--color-primary) 30%, transparent);
        transition: all 0.2s ease;
    }
    .btn-register:hover {
        background: var(--color-primary-container);
        box-shadow: 0 12px 36px color-mix(in srgb, var(--color-primary) 40%, transparent);
        transform: translateY(-1px);
    }
    .btn-register:active {
        transform: scale(0.98) translateY(0);
    }

    /* Select arrow fix */
    .reg-select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        cursor: pointer;
    }

    /* Stagger fade-in for branding text */
    .brand-fadein {
        animation: brandFade 0.8s ease-out both;
    }
    .brand-fadein--delay {
        animation: brandFade 0.8s 0.2s ease-out both;
    }
    @keyframes brandFade {
        from { opacity: 0; transform: translateY(24px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Header transparent style */
    .reg-header {
        background: color-mix(in srgb, var(--color-surface) 85%, transparent);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border-bottom: 1px solid color-mix(in srgb, var(--color-outline-variant) 15%, transparent);
    }

    /* Mobile branding card */
    .mobile-brand-card {
        background: #07061a;
        position: relative;
        overflow: hidden;
    }
    .mobile-brand-card .blob-reg {
        opacity: 0.25;
        filter: blur(60px);
    }

    /* Progress bar animation */
    .progress-fill {
        animation: progressGrow 1.5s 0.5s ease-out both;
    }
    @keyframes progressGrow {
        from { width: 0; }
        to   { width: 50%; }
    }
</style>
@endpush

@section('body')
<div class="min-h-screen flex flex-col" x-data="registerForm()">
    {{-- Header --}}
    <header class="relative z-30 reg-header">
        <div class="flex justify-between items-center px-4 sm:px-6 lg:px-8 py-4 sm:py-5 max-w-[1200px] mx-auto w-full">
            <div class="text-xl sm:text-2xl font-bold tracking-tighter text-primary font-headline">
                Affectra
            </div>
            <div class="flex items-center gap-3 sm:gap-6">
                <div class="hidden md:flex gap-6 items-center">
                    <a class="text-on-surface-variant hover:text-primary transition-colors px-2 py-1 rounded-lg text-sm" href="#">Beranda</a>
                    <a class="text-on-surface-variant hover:text-primary transition-colors px-2 py-1 rounded-lg text-sm" href="#">Fitur</a>
                </div>
                <a class="bg-primary text-white text-sm font-bold px-4 sm:px-6 py-2 rounded-full shadow-lg hover:scale-105 transition-transform" href="{{ url('/login') }}">
                    Masuk
                </a>
            </div>
        </div>
    </header>

    {{-- Main --}}
    <main class="flex-1 grid grid-cols-1 lg:grid-cols-2">
        {{-- Left Panel: Branding (Desktop) --}}
        <section class="relative hidden lg:flex brand-panel items-center justify-center p-12">
            {{-- Animated Blobs --}}
            <div class="blob-reg blob-reg--1"></div>
            <div class="blob-reg blob-reg--2"></div>
            <div class="blob-reg blob-reg--3"></div>

            <div class="relative z-10 max-w-lg">
                <h1 class="text-7xl xl:text-8xl font-black tracking-tight text-white mb-6 font-headline leading-[0.9] brand-fadein">
                    Buat<br/>Akun Baru
                </h1>
                <p class="text-xl text-white/65 font-medium max-w-md leading-relaxed brand-fadein--delay">
                    Mari gabung Affectra untuk pelajaran yang lebih baik
                </p>
                <div class="mt-12 flex gap-4 brand-fadein--delay">
                    <div class="h-1 w-24 bg-white/20 rounded-full overflow-hidden">
                        <div class="h-full bg-white rounded-full progress-fill"></div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Right Panel: Form --}}
        <section class="w-full form-panel flex items-start lg:items-center justify-center px-4 sm:px-6 py-8 sm:py-10 lg:p-12">
            <div class="w-full max-w-md">
                {{-- Mobile Branding Card --}}
                <div class="lg:hidden mobile-brand-card rounded-3xl p-6 mb-6 text-center">
                    <div class="blob-reg" style="width:200px;height:200px;top:-30%;left:-10%;background:var(--color-primary);"></div>
                    <div class="blob-reg" style="width:200px;height:200px;bottom:-30%;right:-10%;background:var(--color-secondary);"></div>
                    <div class="relative z-10">
                        <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white mb-2">Buat Akun Baru</h1>
                        <p class="text-sm sm:text-base text-white/55">Gabung ke Affectra dan mulai sesi belajarmu.</p>
                    </div>
                </div>

                {{-- Registration Form Card --}}
                <div class="reg-card rounded-3xl p-6 sm:p-10">
                    <form class="space-y-5 sm:space-y-6" method="POST" action="{{ url('/register') }}" id="register-form">
                        @csrf

                        {{-- Full Name --}}
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant/60 ml-1">Nama Lengkap</label>
                            <div class="relative flex items-center group">
                                <span class="material-symbols-outlined absolute left-4 text-on-surface-variant/50 text-[20px] group-focus-within:text-primary transition-colors">person</span>
                                <input
                                    class="w-full pl-12 pr-4 py-4 reg-input rounded-2xl outline-none text-sm font-medium"
                                    placeholder="Nama Lengkap"
                                    type="text"
                                    name="name"
                                    id="name"
                                    required
                                    value="{{ old('name') }}"
                                />
                            </div>
                            @error('name')
                                <p class="text-xs text-error ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="space-y-2">
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant/60 ml-1">Alamat Email</label>
                            <div class="relative flex items-center group">
                                <span class="material-symbols-outlined absolute left-4 text-on-surface-variant/50 text-[20px] group-focus-within:text-primary transition-colors">mail</span>
                                <input
                                    class="w-full pl-12 pr-4 py-4 reg-input rounded-2xl outline-none text-sm font-medium"
                                    placeholder="scholar@affectra.com"
                                    type="email"
                                    name="email"
                                    id="reg-email"
                                    required
                                    value="{{ old('email') }}"
                                />
                            </div>
                            @error('email')
                                <p class="text-xs text-error ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password & Confirm --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-2">
                                <label class="block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant/60 ml-1">Kata Sandi</label>
                                <div class="relative flex items-center group">
                                    <span class="material-symbols-outlined absolute left-4 text-on-surface-variant/50 text-[20px] group-focus-within:text-primary transition-colors">lock</span>
                                    <input
                                        class="w-full pl-12 pr-4 py-4 reg-input rounded-2xl outline-none text-sm font-medium"
                                        placeholder="••••••••"
                                        type="password"
                                        name="password"
                                        id="reg-password"
                                        required
                                    />
                                </div>
                                @error('password')
                                    <p class="text-xs text-error ml-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="space-y-2">
                                <label class="block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant/60 ml-1">Konfirmasi</label>
                                <div class="relative flex items-center group">
                                    <span class="material-symbols-outlined absolute left-4 text-on-surface-variant/50 text-[20px] group-focus-within:text-primary transition-colors">lock</span>
                                    <input
                                        class="w-full pl-12 pr-4 py-4 reg-input rounded-2xl outline-none text-sm font-medium"
                                        placeholder="••••••••"
                                        type="password"
                                        name="password_confirmation"
                                        id="reg-password-confirm"
                                        required
                                    />
                                </div>
                            </div>
                        </div>

                        {{-- Role Selector --}}
                        <div class="space-y-3 pt-1">
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant/60 ml-1">Daftar sebagai:</label>
                            <div class="grid grid-cols-2 gap-4">
                                <label class="cursor-pointer group">
                                    <input x-model="role" class="hidden peer" name="role" type="radio" value="siswa"/>
                                    <div class="role-btn flex items-center justify-center p-3 rounded-2xl peer-checked:role-btn--active"
                                         :class="role === 'siswa' ? 'role-btn--active' : 'role-btn--inactive'"
                                    >
                                        <span class="font-bold text-sm">Siswa</span>
                                    </div>
                                </label>
                                <label class="cursor-pointer group">
                                    <input x-model="role" class="hidden peer" name="role" type="radio" value="guru"/>
                                    <div class="role-btn flex items-center justify-center p-3 rounded-2xl peer-checked:role-btn--active"
                                         :class="role === 'guru' ? 'role-btn--active' : 'role-btn--inactive'"
                                    >
                                        <span class="font-bold text-sm">Guru</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- NIS (only for Siswa) --}}
                        <div class="space-y-2" x-show="role === 'siswa'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2">
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant/60 ml-1">NIS (Nomor Induk Siswa)</label>
                            <div class="relative flex items-center group">
                                <span class="material-symbols-outlined absolute left-4 text-on-surface-variant/50 text-[20px] group-focus-within:text-primary transition-colors">badge</span>
                                <input
                                    class="w-full pl-12 pr-4 py-4 reg-input rounded-2xl outline-none text-sm font-medium"
                                    placeholder="Contoh: 2024001"
                                    type="text"
                                    name="nis"
                                    id="nis"
                                    value="{{ old('nis') }}"
                                />
                            </div>
                            @error('nis')
                                <p class="text-xs text-error ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Kelas Dropdown (only for Siswa) --}}
                        <div class="space-y-2" x-show="role === 'siswa'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2">
                            <label class="block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant/60 ml-1">Kelas</label>
                            <div class="relative group">
                                <select
                                    class="w-full px-4 py-4 reg-input reg-select rounded-2xl outline-none text-sm font-medium"
                                    name="kelas"
                                    id="kelas"
                                >
                                    <option value="">Pilih Kelas</option>
                                    @foreach($classes as $kelas)
                                    <option value="{{ $kelas->id }}" {{ old('kelas') == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama }}</option>
                                    @endforeach
                                </select>
                                <span class="material-symbols-outlined absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant/50">expand_more</span>
                            </div>
                            @error('kelas')
                                <p class="text-xs text-error ml-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Submit --}}
                        <button
                            class="w-full py-4 sm:py-5 btn-register font-extrabold rounded-2xl tracking-widest text-sm"
                            type="submit"
                            id="register-button"
                        >
                            DAFTAR
                        </button>
                    </form>

                    {{-- Footer --}}
                    <div class="pt-8 pb-2 text-center">
                        <p class="text-sm text-on-surface-variant">
                            Sudah punya akun? <a class="text-primary font-bold hover:underline underline-offset-4 decoration-2" href="{{ url('/login') }}">Masuk di sini</a>
                        </p>
                        <div class="mt-8 flex flex-wrap justify-center gap-4 sm:gap-6">
                            <a class="text-[10px] font-bold uppercase tracking-widest text-outline/60 hover:text-primary transition-colors" href="#">Kebijakan Privasi</a>
                            <a class="text-[10px] font-bold uppercase tracking-widest text-outline/60 hover:text-primary transition-colors" href="#">Syarat & Ketentuan</a>
                            <a class="text-[10px] font-bold uppercase tracking-widest text-outline/60 hover:text-primary transition-colors" href="#">Bantuan</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</div>

@push('scripts')
<script>
function registerForm() {
    return {
        role: '{{ old("role", "siswa") }}'
    }
}
</script>
@endpush
@endsection
