@extends('layouts.teacher')

@section('title', 'Detail Evaluasi — ' . $student->name)
@section('meta_description', 'Lihat detail evaluasi siswa dan alasan klasifikasi affective level.')

@section('content')
<div class="space-y-8">
    {{-- Back Link --}}
    <div>
        <a href="{{ route('teacher.students', ['session_id' => $sessionAsesmen->id]) }}" class="inline-flex items-center gap-2 text-sm font-bold text-on-surface-variant hover:text-primary transition-colors">
            <span class="material-symbols-outlined text-lg">arrow_back</span>
            Kembali ke Daftar Partisipan
        </a>
    </div>

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-start justify-between gap-6 pb-6 border-b border-outline-variant/20">
        <div>
            <h1 class="text-3xl font-black tracking-tight text-on-surface mb-2">{{ $student->name }}</h1>
            <div class="flex flex-wrap items-center gap-3 text-sm text-on-surface-variant font-medium">
                <span class="px-2 py-0.5 bg-surface-container-high rounded text-xs font-bold uppercase tracking-widest">NIS: {{ $student->nis ?? '-' }}</span>
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-base">book</span> {{ $sessionAsesmen->mata_pelajaran }}</span>
                <span class="flex items-center gap-1"><span class="material-symbols-outlined text-base">forum</span> {{ $sessionAsesmen->topik }}</span>
            </div>
        </div>
        <div class="text-right">
            <span class="text-xs font-bold text-outline uppercase tracking-widest block mb-1">Diselesaikan Pada</span>
            <span class="font-medium text-sm text-on-surface">{{ $pivot->completed_at ? $pivot->completed_at->format('d M Y, H:i') : '-' }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        {{-- Left Column: AI Analysis Result --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="glass-card p-6 md:p-8 rounded-3xl shadow-sm border border-outline-variant/15 relative overflow-hidden">
                <div class="absolute top-0 right-0 p-6 opacity-5">
                    <span class="material-symbols-outlined text-9xl">psychology</span>
                </div>
                
                <h3 class="text-xs font-black uppercase tracking-widest text-outline mb-4 flex items-center gap-2">
                    <span class="material-symbols-outlined text-base">analytics</span>
                    Hasil Analisis AI
                </h3>

                @if($affective)
                    @php
                        $confidenceKey = strtolower((string) $affective->confidence);
                        $confidencePercent = [
                            'rendah' => 35,
                            'sedang' => 65,
                            'tinggi' => 90,
                        ][$confidenceKey] ?? 0;
                        $confidenceLabel = ucfirst($confidenceKey ?: '-');
                    @endphp

                    <div class="mb-6">
                        <span class="block text-xs font-bold text-on-surface-variant mb-2 uppercase tracking-wide">Affective Level</span>
                        <div class="inline-block scale-110 transform origin-left">
                            <x-affective-badge :level="$affective->level" />
                        </div>
                    </div>

                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wide">Tingkat Keyakinan (Confidence)</span>
                            <span class="text-xs font-black text-primary">{{ $confidenceLabel }}</span>
                        </div>
                        <div class="w-full h-2 bg-surface-container-high rounded-full overflow-hidden">
                            <div class="h-full bg-primary rounded-full transition-all" style="width: {{ $confidencePercent }}%"></div>
                        </div>
                    </div>

                    <div>
                        <span class="block text-xs font-bold text-on-surface-variant mb-2 uppercase tracking-wide">Ringkasan / Alasan</span>
                        <div class="bg-surface-container-lowest p-4 rounded-xl text-sm leading-relaxed text-on-surface border border-outline-variant/20 italic">
                            "{{ $affective->summary }}"
                        </div>
                    </div>

                    @if(filled($affective->evidence))
                    <div class="mt-4">
                        <span class="block text-xs font-bold text-on-surface-variant mb-2 uppercase tracking-wide">Evidence Percakapan</span>
                        <div class="bg-secondary-fixed/20 p-4 rounded-xl text-sm leading-relaxed text-on-surface border border-secondary-container/30">
                            "{{ $affective->evidence }}"
                        </div>
                    </div>
                    @endif
                @else
                    <div class="flex flex-col items-center justify-center py-10 text-center">
                        <span class="material-symbols-outlined text-4xl text-outline/40 mb-3 animate-spin duration-[3000ms]">sync</span>
                        <p class="text-sm font-bold text-on-surface-variant">Analisis Masih Diproses</p>
                        <p class="text-xs text-outline mt-1">Harap tunggu beberapa saat...</p>
                    </div>
                @endif
            </div>
            
            <div class="bg-primary-container/30 border border-primary/10 p-5 rounded-2xl">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary mt-0.5">info</span>
                    <div>
                        <h4 class="text-sm font-bold text-primary mb-1">Tips Evaluasi</h4>
                        <p class="text-xs text-on-surface-variant leading-relaxed">
                            Affective level dinilai melalui alur percakapan 6 tahap adaptif berbasis taksonomi Krathwohl — mencakup komitmen siswa, keteguhan saat diuji skenario dilema, serta bukti historis konsistensi perilaku.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right Column: Chat Transcript --}}
        <div class="lg:col-span-2">
            <h3 class="text-lg font-black text-on-surface mb-4 flex items-center gap-2">
                <span class="material-symbols-outlined">forum</span>
                Transkrip Obrolan
            </h3>
            
            <div class="bg-surface-container-low rounded-3xl p-4 md:p-6 shadow-inner border border-outline-variant/10 min-h-[400px] flex flex-col gap-5">
                @forelse($chatLogs as $log)
                    @if($log->sender === 'bot')
                        {{-- Bot Bubble --}}
                        <div class="flex items-start gap-3 max-w-[90%]">
                            <div class="w-8 h-8 rounded-lg bg-white shrink-0 flex items-center justify-center shadow border border-outline-variant/20">
                                <span class="material-symbols-outlined text-sm text-primary">smart_toy</span>
                            </div>
                            <div>
                                <div class="bg-surface-container-lowest p-4 rounded-2xl rounded-tl-none shadow-sm border border-outline-variant/10 text-sm text-on-surface leading-relaxed relative">
                                    {{ $log->message }}
                                    @if($log->stage_number > 0)
                                    <span class="absolute -right-2 -top-2 bg-secondary-container text-on-secondary-container text-[9px] font-black px-1.5 py-0.5 rounded shadow-sm border border-secondary-container/50">Tahap {{ $log->stage_number }}</span>
                                    @endif
                                </div>
                                <div class="text-[10px] font-bold text-outline mt-1 ml-1 uppercase tracking-wider">{{ $log->created_at->format('H:i') }}</div>
                            </div>
                        </div>
                    @else
                        {{-- User Bubble --}}
                        <div class="flex items-start gap-3 self-end flex-row-reverse max-w-[90%]">
                            <div class="w-8 h-8 rounded-lg bg-primary-container shrink-0 flex items-center justify-center border border-primary/20">
                                <span class="material-symbols-outlined text-sm text-primary">person</span>
                            </div>
                            <div class="flex flex-col items-end">
                                <div class="bg-primary p-4 rounded-2xl rounded-tr-none shadow text-sm text-on-primary leading-relaxed">
                                    {{ $log->message }}
                                </div>
                                <div class="text-[10px] font-bold text-outline mt-1 mr-1 uppercase tracking-wider">{{ $log->created_at->format('H:i') }}</div>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="text-center py-20">
                        <span class="material-symbols-outlined text-4xl text-outline/30 mb-2">speaker_notes_off</span>
                        <p class="text-sm font-medium text-on-surface-variant">Tidak ada riwayat obrolan yang ditemukan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
