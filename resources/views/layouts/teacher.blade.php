<!DOCTYPE html>
<html lang="id" class="light">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>
    <title>@yield('title', 'Affectra — Teacher Portal')</title>
    <meta name="description" content="@yield('meta_description', 'Affectra — Teacher Portal for managing affective assessments.')"/>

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
<body class="font-sans bg-background text-on-surface antialiased min-h-screen flex">

    {{-- Sidebar Navigation (Desktop) --}}
    <aside class="hidden lg:flex h-screen w-64 fixed left-0 top-0 overflow-y-auto bg-surface-container-low border-r border-outline-variant/15 flex-col p-4 gap-8 z-40" id="teacher-sidebar">
        {{-- Logo --}}
        <div class="flex flex-col gap-1 px-4 pt-2">
            <h1 class="text-xl font-black text-primary">Affectra</h1>
            <p class="text-[10px] font-bold text-on-surface-variant/60 uppercase tracking-widest">Teacher Portal</p>
        </div>

        {{-- Navigation Links --}}
        <nav class="flex flex-col gap-1">
            <a href="{{ url('/teacher/dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 mb-1 transition-all rounded-xl text-sm font-medium {{ request()->is('teacher/dashboard') ? 'bg-white text-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                <span class="material-symbols-outlined" @if(request()->is('teacher/dashboard')) style="font-variation-settings: 'FILL' 1;" @endif>dashboard</span>
                <span>Dashboard</span>
            </a>
            <a href="{{ url('/teacher/sessions') }}"
               class="flex items-center gap-3 px-4 py-3 mb-1 transition-all rounded-xl text-sm font-medium {{ request()->is('teacher/sessions*') ? 'bg-white text-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                <span class="material-symbols-outlined" @if(request()->is('teacher/sessions*')) style="font-variation-settings: 'FILL' 1;" @endif>calendar_today</span>
                <span>Manage Sessions</span>
            </a>
            <a href="{{ url('/teacher/students') }}"
               class="flex items-center gap-3 px-4 py-3 mb-1 transition-all rounded-xl text-sm font-medium {{ request()->is('teacher/students*') ? 'bg-white text-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                <span class="material-symbols-outlined" @if(request()->is('teacher/students*')) style="font-variation-settings: 'FILL' 1;" @endif>group</span>
                <span>Student</span>
            </a>
            <a href="{{ url('/teacher/questions') }}"
               class="flex items-center gap-3 px-4 py-3 mb-1 transition-all rounded-xl text-sm font-medium {{ request()->is('teacher/questions*') ? 'bg-white text-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high' }}">
                <span class="material-symbols-outlined" @if(request()->is('teacher/questions*')) style="font-variation-settings: 'FILL' 1;" @endif>quiz</span>
                <span>Questions</span>
            </a>
        </nav>

        {{-- Bottom Actions --}}
        <div class="mt-auto flex flex-col gap-1 border-t border-outline-variant/15 pt-4">
            <a href="{{ url('/teacher/sessions/create') }}" class="w-full bg-primary text-on-primary py-3 rounded-xl font-bold text-sm text-center mb-4 hover:bg-primary-container active:scale-95 transform transition-all shadow-lg shadow-primary/20">
                New Assessment
            </a>
            <a href="#" class="flex items-center gap-3 px-4 py-3 mb-1 transition-all text-on-surface-variant hover:bg-surface-container-high rounded-xl text-sm font-medium">
                <span class="material-symbols-outlined">settings</span>
                <span>Settings</span>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex items-center gap-3 px-4 py-3 mb-1 transition-all text-on-surface-variant hover:bg-surface-container-high rounded-xl text-sm font-medium w-full">
                    <span class="material-symbols-outlined">logout</span>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content --}}
    <main class="flex-1 lg:ml-64 min-h-screen">
        {{-- Top App Bar --}}
        <header class="sticky top-0 z-40 bg-white/60 backdrop-blur-md shadow-sm flex justify-between items-center w-full px-6 lg:px-8 py-3">
            {{-- Mobile hamburger --}}
            <button class="lg:hidden p-2 rounded-lg text-on-surface-variant hover:bg-surface-container-high transition-colors" id="mobile-menu-toggle">
                <span class="material-symbols-outlined">menu</span>
            </button>

            <div class="flex items-center flex-1 ml-4">
                @yield('header-left', '')
            </div>
            <div class="flex items-center gap-4">
                <button class="p-2 rounded-full hover:bg-primary/5 text-on-surface-variant transition-colors relative">
                    <span class="material-symbols-outlined">notifications</span>
                    <span class="absolute top-2 right-2 w-2 h-2 bg-tertiary rounded-full border-2 border-white"></span>
                </button>
                <button class="p-2 rounded-full hover:bg-primary/5 text-on-surface-variant transition-colors hidden sm:block">
                    <span class="material-symbols-outlined">settings</span>
                </button>
                <div class="h-8 w-px bg-outline-variant/20 mx-2 hidden sm:block"></div>
                <div class="flex items-center gap-3">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-on-surface">{{ auth()->user()->name ?? 'Guru' }}</p>
                        <p class="text-[10px] text-on-surface-variant font-medium">{{ auth()->user()->role === 'guru' ? 'Teacher' : 'Siswa' }}</p>
                    </div>
                    <div class="w-10 h-10 rounded-full bg-primary-container flex items-center justify-center text-white ring-2 ring-primary/10">
                        <span class="material-symbols-outlined">person</span>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <div class="p-6 lg:p-8 max-w-7xl mx-auto">
            @yield('content')
        </div>
    </main>

    {{-- Background Decoration --}}
    <div class="fixed top-0 right-0 -z-10 w-1/3 h-1/2 bg-gradient-to-bl from-primary/3 to-transparent blur-[120px] pointer-events-none"></div>

    @stack('scripts')
</body>
</html>
