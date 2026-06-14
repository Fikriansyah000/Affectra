@extends('layouts.teacher')

@section('title', 'Affectra — Dashboard Guru')
@section('meta_description', 'Dashboard guru Affectra. Lihat statistik siswa, distribusi level afektif, dan kelola sesi asesmen.')

@section('content')
<div class="space-y-10">
    {{-- Header --}}
    <div>
        <h1 class="text-3xl font-extrabold tracking-tight text-on-surface mb-1">Dashboard Guru</h1>
        <p class="text-on-surface-variant font-medium">Ringkasan asesmen afektif dan data siswa Anda.</p>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/15 flex items-center gap-4 shadow-[0px_4px_16px_rgba(27,27,35,0.04)]" id="stat-total-siswa">
            <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-3xl">groups</span>
            </div>
            <div>
                <p class="text-xs font-bold text-outline uppercase tracking-widest">Total Siswa</p>
                <p class="text-3xl font-black text-on-surface">{{ $totalSiswa }}</p>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/15 flex items-center gap-4 shadow-[0px_4px_16px_rgba(27,27,35,0.04)]" id="stat-sesi-aktif">
            <div class="w-14 h-14 rounded-2xl bg-secondary/10 flex items-center justify-center text-secondary">
                <span class="material-symbols-outlined text-3xl">bolt</span>
            </div>
            <div>
                <p class="text-xs font-bold text-outline uppercase tracking-widest">Sesi Aktif</p>
                <p class="text-3xl font-black text-on-surface">{{ $sesiAktif }}</p>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/15 flex items-center gap-4 shadow-[0px_4px_16px_rgba(27,27,35,0.04)]" id="stat-selesai">
            <div class="w-14 h-14 rounded-2xl bg-emerald-500/10 flex items-center justify-center text-emerald-600">
                <span class="material-symbols-outlined text-3xl">task_alt</span>
            </div>
            <div>
                <p class="text-xs font-bold text-outline uppercase tracking-widest">Selesai Asesmen</p>
                <p class="text-3xl font-black text-on-surface">{{ $selesaiAsesmen }}</p>
            </div>
        </div>
    </div>

    {{-- Distribution Chart --}}
    <div class="bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/15 shadow-[0px_4px_16px_rgba(27,27,35,0.04)]">
        <h2 class="text-lg font-bold text-on-surface mb-6">Distribusi Level Afektif</h2>
        <div class="space-y-5">
            @php
                $levelConfig = [
                    'receiving' => ['name' => 'Receiving', 'color' => 'bg-blue-500', 'bg' => 'bg-blue-100', 'text' => 'text-blue-700'],
                    'responding' => ['name' => 'Responding', 'color' => 'bg-amber-500', 'bg' => 'bg-amber-100', 'text' => 'text-amber-700'],
                    'valuing' => ['name' => 'Valuing', 'color' => 'bg-emerald-500', 'bg' => 'bg-emerald-100', 'text' => 'text-emerald-700'],
                    'organization' => ['name' => 'Organization', 'color' => 'bg-violet-500', 'bg' => 'bg-violet-100', 'text' => 'text-violet-700'],
                    'characterization' => ['name' => 'Characterization', 'color' => 'bg-rose-500', 'bg' => 'bg-rose-100', 'text' => 'text-rose-700'],
                ];
            @endphp
            @foreach($levelConfig as $key => $config)
            <div class="flex items-center gap-4">
                <span class="w-32 text-sm font-semibold {{ $config['text'] }}">{{ $config['name'] }}</span>
                <div class="flex-1 h-3 {{ $config['bg'] }} rounded-full overflow-hidden">
                    <div class="{{ $config['color'] }} h-full rounded-full transition-all duration-500" style="width: {{ $distribution[$key] ?? 0 }}%"></div>
                </div>
                <span class="w-12 text-right text-sm font-bold text-on-surface-variant">{{ $distribution[$key] ?? 0 }}%</span>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Navigation Card --}}
    <a href="{{ route('teacher.students') }}" class="block bg-surface-container-lowest p-8 rounded-2xl border border-outline-variant/15 shadow-[0px_4px_16px_rgba(27,27,35,0.04)] hover:shadow-lg hover:-translate-y-1 transition-all duration-300 group" id="nav-data-siswa">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-primary/10 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-all">
                    <span class="material-symbols-outlined text-3xl">assignment_ind</span>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-on-surface">Lihat Data Siswa per Sesi</h3>
                    <p class="text-sm text-on-surface-variant">Pantau progress dan hasil asesmen siswa secara detail.</p>
                </div>
            </div>
            <span class="material-symbols-outlined text-primary group-hover:translate-x-2 transition-transform">arrow_forward</span>
        </div>
    </a>
</div>
@endsection
