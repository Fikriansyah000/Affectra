@extends('layouts.app')

@section('title', 'Affectra — Detail Riwayat')
@section('meta_description', 'Lihat detail transkrip chat dari sesi asesmenmu.')

@section('content')
@php
    $completedAt = $sessionAsesmen->pivot->completed_at;
@endphp

<div class="space-y-6 pb-32 md:pb-10">
    <div>
        <a href="{{ route('student.history') }}" class="inline-flex items-center gap-2 text-sm font-bold text-on-surface-variant hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Kembali ke Riwayat
        </a>
    </div>

    <section class="bg-surface-container-lowest border border-outline-variant/20 rounded-3xl p-5 sm:p-6 md:p-8 shadow-[0px_8px_24px_rgba(27,27,35,0.04)]">
        <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5">
            <div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-on-surface mb-2">{{ $sessionAsesmen->topik }}</h1>
                <div class="flex flex-wrap items-center gap-2 text-sm text-on-surface-variant font-medium">
                    <span class="px-2.5 py-1 bg-primary-fixed text-on-primary-fixed text-xs font-bold rounded-full uppercase tracking-wider">{{ $sessionAsesmen->mata_pelajaran }}</span>
                    <span>{{ $sessionAsesmen->kelas->nama ?? '-' }}</span>
                    <span>•</span>
                    <span>Pertemuan {{ $sessionAsesmen->pertemuan_ke }}/{{ $sessionAsesmen->total_pertemuan }}</span>
                </div>
            </div>
            <div class="md:text-right">
                <p class="text-[11px] font-bold uppercase tracking-widest text-outline mb-1">Selesai Pada</p>
                <p class="text-sm font-semibold text-on-surface">{{ $completedAt ? $completedAt->format('d M Y, H:i') : '-' }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-5">
            <div class="bg-surface-container px-4 py-3 rounded-xl">
                <p class="text-[11px] font-bold uppercase tracking-widest text-outline">Total Pesan</p>
                <p class="text-xl font-black text-primary mt-1">{{ $totalMessages }}</p>
            </div>
            <div class="bg-surface-container px-4 py-3 rounded-xl">
                <p class="text-[11px] font-bold uppercase tracking-widest text-outline">Pesan Kamu</p>
                <p class="text-xl font-black text-primary mt-1">{{ $userMessages }}</p>
            </div>
            <div class="bg-surface-container px-4 py-3 rounded-xl">
                <p class="text-[11px] font-bold uppercase tracking-widest text-outline">Pesan Affectra</p>
                <p class="text-xl font-black text-primary mt-1">{{ $botMessages }}</p>
            </div>
        </div>
    </section>

    <div>
        <section>
            <h2 class="text-lg font-black text-on-surface mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">forum</span>
                Detail Riwayat Chat
            </h2>

            <div class="bg-surface-container-low rounded-3xl p-4 sm:p-5 md:p-6 shadow-inner border border-outline-variant/10 min-h-[340px] flex flex-col gap-4">
                @forelse($chatLogs as $log)
                    @if($log->sender === 'bot')
                        <div class="flex items-start gap-3 sm:gap-4 max-w-[95%] sm:max-w-[88%]">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-white flex-shrink-0 flex items-center justify-center shadow-sm border border-outline-variant/20">
                                <span class="material-symbols-outlined text-primary">smart_toy</span>
                            </div>
                            <div class="flex flex-col gap-1 min-w-0">
                                <div class="bg-surface-container-lowest p-4 sm:p-5 rounded-2xl rounded-tl-none shadow-sm border border-outline-variant/10 text-sm sm:text-base text-on-surface leading-relaxed break-words">
                                    {!! nl2br(e($log->message)) !!}
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5 ml-1">
                                    <span class="text-[10px] font-bold uppercase tracking-tighter text-outline">Affectra • {{ $log->created_at->format('H:i') }}</span>
                                    @if($log->stage_number)
                                        <span class="text-[10px] font-bold uppercase tracking-wide px-1.5 py-0.5 rounded bg-secondary-fixed text-on-secondary-fixed">
                                            Tahap {{ $log->stage_number }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="flex items-start gap-3 sm:gap-4 self-end max-w-[95%] sm:max-w-[88%] flex-row-reverse">
                            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-primary-container flex-shrink-0 flex items-center justify-center shadow-md">
                                <span class="material-symbols-outlined text-white">person</span>
                            </div>
                            <div class="flex flex-col items-end gap-1 min-w-0">
                                <div class="bg-primary p-4 sm:p-5 rounded-2xl rounded-tr-none shadow-md text-sm sm:text-base text-on-primary leading-relaxed break-words">
                                    {!! nl2br(e($log->message)) !!}
                                </div>
                                <span class="text-[10px] font-bold uppercase tracking-tighter text-outline mr-1">Kamu • {{ $log->created_at->format('H:i') }}</span>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="text-center py-16">
                        <span class="material-symbols-outlined text-4xl text-outline/30 mb-2">speaker_notes_off</span>
                        <p class="text-sm text-on-surface-variant">Tidak ada riwayat chat pada sesi ini.</p>
                    </div>
                @endforelse
            </div>
        </section>
    </div>
</div>
@endsection
