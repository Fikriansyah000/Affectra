@extends('layouts.app')

@section('title', 'Affectra — Dashboard Siswa')
@section('meta_description', 'Dashboard siswa Affectra. Lihat sesi asesmen aktif dan riwayat perjalanan belajar afektifmu.')

@section('content')
{{-- Greeting Header --}}
<section class="mb-10 sm:mb-12 md:mb-16">
    <h1 class="text-3xl sm:text-4xl md:text-5xl font-black tracking-tight text-on-surface mb-2">Hai, {{ $student->name }}! 👋</h1>
    <p class="text-on-surface-variant text-base sm:text-lg max-w-2xl">
        @if($activeSessions->count() > 0)
            Mari lanjutkan perjalanan belajarmu hari ini. Kamu memiliki {{ $activeSessions->count() }} sesi aktif yang menunggu responmu.
        @else
            Belum ada sesi aktif saat ini. Tunggu guru memberikan sesi asesmen baru ya!
        @endif
    </p>
</section>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 md:gap-10 items-start pb-24 md:pb-0">
    {{-- SESI AKTIF SECTION --}}
    <section class="lg:col-span-8" id="active-sessions">
        <div class="flex items-center justify-between mb-6 md:mb-8">
            <h2 class="text-xs font-bold tracking-[0.15em] text-on-surface-variant uppercase">SESI AKTIF</h2>
            <div class="h-px flex-1 bg-outline-variant/20 ml-6"></div>
        </div>

        @if($activeSessions->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($activeSessions as $i => $session)
            @php
                $gradients = [
                    'bg-gradient-to-br from-primary to-primary-container',
                    'bg-gradient-to-br from-secondary to-secondary-container',
                ];
                $shadows = [
                    'shadow-[0px_12px_32px_rgba(70,72,212,0.15)]',
                    'shadow-[0px_12px_32px_rgba(107,56,212,0.15)]',
                ];
                $icons = ['psychology', 'forum', 'science', 'school'];
                $textColors = ['text-primary', 'text-secondary'];
            @endphp
            <div class="group relative overflow-hidden rounded-2xl {{ $gradients[$i % 2] }} p-6 sm:p-8 text-on-primary {{ $shadows[$i % 2] }} transition-all hover:-translate-y-1 duration-300" id="session-card-{{ $session->id }}">
                <div class="absolute top-0 right-0 p-4 opacity-20 transform translate-x-4 -translate-y-4">
                    <span class="material-symbols-outlined text-8xl" style="font-variation-settings: 'FILL' 1;">{{ $icons[$i % 4] }}</span>
                </div>
                <div class="relative z-10 flex flex-col h-full">
                    <span class="text-[10px] font-bold tracking-widest uppercase opacity-80 mb-2">{{ $session->mata_pelajaran }}</span>
                    <h3 class="text-xl sm:text-2xl font-bold mb-2 leading-tight">{{ $session->topik }}</h3>
                    <p class="text-sm opacity-70 mb-6">{{ $session->kelas->nama }} · Pertemuan {{ $session->pertemuan_ke }}/{{ $session->total_pertemuan }}</p>
                    <div class="mt-auto">
                        <a href="{{ route('student.chat', $session->id) }}" class="inline-flex items-center gap-2 bg-white {{ $textColors[$i % 2] }} px-5 sm:px-6 py-3 rounded-xl font-bold text-sm hover:bg-surface-container-lowest transition-colors active:scale-95">
                            Mulai Chat
                            <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="flex flex-col items-center justify-center py-16 text-center bg-surface-container-low/30 rounded-2xl">
            <span class="material-symbols-outlined text-6xl text-outline/30 mb-3">inbox</span>
            <p class="text-on-surface-variant font-medium">Belum ada sesi aktif saat ini.</p>
        </div>
        @endif
    </section>

    {{-- RIWAYAT TERAKHIR SECTION --}}
    <aside class="lg:col-span-4">
        <div class="flex items-center justify-between mb-6 md:mb-8">
            <h2 class="text-xs font-bold tracking-[0.15em] text-on-surface-variant uppercase">RIWAYAT TERAKHIR</h2>
        </div>

        <div class="space-y-4">
            @forelse($recentHistory as $session)
            <a href="{{ route('student.history.show', $session->id) }}" class="block glass-card border border-outline-variant/10 p-5 rounded-2xl flex flex-col gap-4 hover:shadow-md transition-shadow duration-200">
                <div class="flex justify-between items-start">
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold text-outline uppercase tracking-wider mb-1">{{ $session->pivot->completed_at ? $session->pivot->completed_at->diffForHumans() : '' }}</span>
                        <h5 class="font-bold text-on-surface">{{ $session->topik }}</h5>
                    </div>
                    @if($session->affective)
                    <x-affective-badge :level="$session->affective->level" />
                    @endif
                </div>
                <p class="text-sm text-on-surface-variant line-clamp-2">{{ $session->mata_pelajaran }} · {{ $session->kelas->nama }}</p>
                <span class="inline-flex items-center gap-1 text-primary text-xs font-bold">Lihat Detail <span class="material-symbols-outlined text-sm">arrow_forward</span></span>
            </a>
            @empty
            <div class="text-center py-8">
                <p class="text-sm text-on-surface-variant">Belum ada riwayat sesi.</p>
            </div>
            @endforelse

            {{-- View All --}}
            @if($recentHistory->count() > 0)
            <a href="{{ route('student.history') }}" class="w-full py-4 text-primary text-sm font-bold flex items-center justify-center gap-2 hover:bg-primary-fixed/30 rounded-xl transition-all" id="view-all-history">
                Lihat Semua Riwayat
                <span class="material-symbols-outlined text-sm">expand_more</span>
            </a>
            @endif
        </div>
    </aside>
</div>
@endsection
