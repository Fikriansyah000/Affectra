<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title', 'Affectra')</title>
    <meta name="description" content="@yield('meta_description', 'Affectra — Affective Assessment Chatbot untuk pendidikan.')"/>

    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"/>
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body class="font-sans bg-surface text-on-surface antialiased min-h-screen">
    {{-- Top App Bar --}}
    <header class="bg-surface-container-lowest/80 backdrop-blur-xl sticky top-0 z-50 shadow-[0px_12px_32px_rgba(27,27,35,0.06)] h-16 w-full flex justify-between items-center px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-4 sm:gap-8">
            <a href="{{ url('/student/dashboard') }}" class="text-xl sm:text-2xl font-black tracking-tighter text-primary">Affectra</a>
            <nav class="hidden md:flex gap-6 items-center text-sm font-medium tracking-tight">
                <a href="{{ url('/student/dashboard') }}" class="{{ request()->is('student/dashboard') ? 'text-primary font-bold border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary transition-colors' }}">
                    Dashboard
                </a>
                <a href="{{ url('/student/history') }}" class="{{ request()->is('student/history*') ? 'text-primary font-bold border-b-2 border-primary pb-1' : 'text-on-surface-variant hover:text-primary transition-colors' }}">
                    Riwayat Sesi
                </a>
            </nav>
        </div>
        <div class="flex items-center gap-2 sm:gap-4">
            <button class="hidden sm:inline-flex material-symbols-outlined text-on-surface-variant hover:bg-surface-container-high/50 p-2 rounded-full transition-all active:scale-95 duration-200">notifications</button>
            <button class="hidden md:inline-flex material-symbols-outlined text-on-surface-variant hover:bg-surface-container-high/50 p-2 rounded-full transition-all active:scale-95 duration-200">settings</button>
            <div class="flex items-center gap-2 sm:gap-3 sm:ml-2 border-l border-outline-variant/30 pl-3 sm:pl-4">
                <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center text-white">
                    <span class="material-symbols-outlined text-lg">person</span>
                </div>
                <span class="text-sm font-semibold text-on-surface hidden lg:block">{{ auth()->user()->name ?? 'Siswa' }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="material-symbols-outlined text-on-surface-variant hover:text-error p-1 rounded-full transition-colors text-lg" title="Logout">logout</button>
                </form>
            </div>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="@yield('main-class', 'max-w-7xl mx-auto px-4 sm:px-6 py-6 sm:py-8 lg:px-12')">
        @yield('content')
    </main>

    {{-- Bottom Navigation (Mobile) --}}
    @unless(View::hasSection('hide-bottom-nav'))
    @php
        $chatNavUrl = request()->is('student/chat/*') && request()->route('session')
            ? route('student.chat', request()->route('session'))
            : url('/student/dashboard#active-sessions');
    @endphp
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-50 flex justify-around items-center px-4 pb-[calc(1rem+env(safe-area-inset-bottom))] pt-2 bg-surface-container-lowest/80 backdrop-blur-xl border-t border-outline-variant/15 shadow-[0px_-12px_32px_rgba(27,27,35,0.06)] rounded-t-2xl">
        <a href="{{ url('/student/dashboard') }}" class="flex flex-col items-center justify-center px-4 py-2 rounded-xl transition-all {{ request()->is('student/dashboard') ? 'bg-surface-container-low text-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" @if(request()->is('student/dashboard')) style="font-variation-settings: 'FILL' 1;" @endif>grid_view</span>
            <span class="text-[10px] uppercase tracking-widest font-bold mt-1">Dashboard</span>
        </a>
        <a href="{{ $chatNavUrl }}" class="flex flex-col items-center justify-center px-4 py-2 rounded-xl transition-all {{ request()->is('student/chat/*') ? 'bg-surface-container-low text-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" @if(request()->is('student/chat/*')) style="font-variation-settings: 'FILL' 1;" @endif>forum</span>
            <span class="text-[10px] uppercase tracking-widest font-bold mt-1">Sesi</span>
        </a>
        <a href="{{ url('/student/history') }}" class="flex flex-col items-center justify-center px-4 py-2 rounded-xl transition-all {{ request()->is('student/history*') ? 'bg-surface-container-low text-primary' : 'text-on-surface-variant hover:bg-surface-container-low' }}">
            <span class="material-symbols-outlined" @if(request()->is('student/history*')) style="font-variation-settings: 'FILL' 1;" @endif>history</span>
            <span class="text-[10px] uppercase tracking-widest font-bold mt-1">Riwayat</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="flex flex-col items-center justify-center px-4 py-2 rounded-xl transition-all text-on-surface-variant hover:bg-surface-container-low">
                <span class="material-symbols-outlined">logout</span>
                <span class="text-[10px] uppercase tracking-widest font-bold mt-1">Keluar</span>
            </button>
        </form>
    </nav>
    @endunless

    {{-- Background Decoration --}}
    <div class="fixed top-0 right-0 -z-10 w-1/3 h-1/2 bg-gradient-to-bl from-primary/5 to-transparent blur-[120px] pointer-events-none"></div>
    <div class="fixed bottom-0 left-0 -z-10 w-1/3 h-1/2 bg-gradient-to-tr from-secondary/5 to-transparent blur-[120px] pointer-events-none"></div>

    @stack('scripts')
</body>
</html>
