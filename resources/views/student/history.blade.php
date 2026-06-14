@extends('layouts.app')

@section('title', 'Affectra — Riwayat Sesi')
@section('meta_description', 'Lihat riwayat sesi asesmen dan perkembangan afektifmu dari setiap sesi pembelajaran.')

@section('content')
<div class="pb-32">
    {{-- Header Section --}}
    <div class="mb-8 sm:mb-10 flex flex-col md:flex-row md:items-end justify-between gap-5 sm:gap-6">
        <div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-on-surface mb-2">Riwayat Sesi</h1>
            <p class="text-on-surface-variant font-medium text-sm sm:text-base">Lihat perkembangan afektifmu dari setiap sesi pembelajaran.</p>
        </div>
        {{-- Summary Stats --}}
        <div class="w-full md:w-auto">
            <div class="bg-surface-container-lowest p-5 sm:p-6 rounded-2xl shadow-[0px_4px_16px_rgba(27,27,35,0.04)] min-w-[160px] w-full md:w-auto">
                <p class="text-xs font-bold uppercase tracking-widest text-on-surface-variant mb-1">Total Sesi</p>
                <div class="flex items-center gap-2">
                    <span class="text-2xl sm:text-3xl font-bold text-primary">{{ $totalSessions }}</span>
                    <span class="material-symbols-outlined text-primary-container">auto_stories</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Session List --}}
    <div class="space-y-4">
        {{-- Table Header (Desktop) --}}
        <div class="hidden md:grid grid-cols-12 px-8 py-3 text-xs font-bold uppercase tracking-widest text-outline">
            <div class="col-span-4">Mata Pelajaran & Topik</div>
            <div class="col-span-2 text-center">Pertemuan</div>
            <div class="col-span-3">Tingkat Afektif</div>
            <div class="col-span-2 text-center">Tanggal</div>
            <div class="col-span-1 text-right">Detail</div>
        </div>

        @forelse($completedSessions as $session)
        <div class="group bg-surface-container-lowest hover:bg-surface-container-high transition-all duration-300 p-5 sm:p-6 md:p-8 rounded-2xl flex flex-col md:grid md:grid-cols-12 md:items-center gap-4 shadow-[0px_4px_12px_rgba(27,27,35,0.02)]" id="session-row-{{ $session->id }}">
            <div class="col-span-4 flex items-center gap-4 w-full">
                <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-3xl">science</span>
                </div>
                <div>
                    <h3 class="font-bold text-on-surface text-lg leading-tight">{{ $session->mata_pelajaran }}</h3>
                    <p class="text-sm text-on-surface-variant">{{ $session->topik }}</p>
                </div>
            </div>
            <div class="col-span-2 w-full md:text-center">
                <p class="text-[10px] font-bold uppercase tracking-widest text-outline mb-1 md:hidden">Pertemuan</p>
                <span class="bg-surface-container text-on-surface-variant text-xs font-bold px-3 py-1 rounded-full uppercase tracking-tighter">Pertemuan {{ $session->pertemuan_ke }}/{{ $session->total_pertemuan }}</span>
            </div>
            <div class="col-span-3 w-full">
                <p class="text-[10px] font-bold uppercase tracking-widest text-outline mb-1 md:hidden">Tingkat Afektif</p>
                <div class="flex items-center gap-3">
                    @if($session->affective)
                    <x-affective-badge :level="$session->affective->level" />
                    @else
                    <span class="text-xs text-on-surface-variant italic">Proses analisis...</span>
                    @endif
                </div>
            </div>
            <div class="col-span-2 w-full md:text-center text-sm font-medium text-on-surface-variant">
                <p class="text-[10px] font-bold uppercase tracking-widest text-outline mb-1 md:hidden">Tanggal</p>
                {{ $session->pivot->completed_at ? $session->pivot->completed_at->format('d M Y') : '-' }}
            </div>
            <div class="col-span-1 text-left md:text-right w-full md:w-auto">
                <a href="{{ route('student.history.show', $session->id) }}" class="inline-flex items-center gap-1 px-3 py-2 rounded-lg text-xs font-bold text-primary hover:bg-primary-fixed/40 transition-colors">
                    Detail
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
        </div>
        @empty
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <span class="material-symbols-outlined text-6xl text-outline/30 mb-4">history</span>
            <h3 class="text-xl font-bold text-on-surface mb-2">Belum Ada Riwayat</h3>
            <p class="text-on-surface-variant">Selesaikan sesi asesmen untuk melihat riwayat di sini.</p>
            <a href="{{ route('student.dashboard') }}" class="mt-6 bg-primary text-white px-6 py-3 rounded-xl font-bold">Kembali ke Dashboard</a>
        </div>
        @endforelse
    </div>
</div>
@endsection
