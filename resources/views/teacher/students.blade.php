@extends('layouts.teacher')

@section('title', 'Affectra — Data Siswa per Sesi')
@section('meta_description', 'Lihat data siswa per sesi asesmen. Pantau progress dan hasil asesmen afektif.')

@section('content')
<div class="space-y-10">
    {{-- Header + Session Selector --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div class="space-y-1">
            <h1 class="text-3xl font-black tracking-tight text-on-surface">Data Siswa per Sesi</h1>
            <p class="text-on-surface-variant text-sm flex items-center gap-1">
                <span class="material-symbols-outlined text-xs">history</span>
                Diperbarui {{ now()->format('d M Y, H:i') }}
            </p>
        </div>
        <div class="w-full md:w-80">
            <label class="block text-[10px] font-bold uppercase tracking-widest text-on-surface-variant mb-2 ml-1">Pilih Sesi</label>
            <div class="relative">
                <select onchange="window.location.href='{{ route('teacher.students') }}?session_id=' + this.value" class="w-full appearance-none bg-surface-container-low border-none rounded-xl py-3 pl-4 pr-10 text-sm font-semibold text-primary focus:ring-2 focus:ring-primary/20 cursor-pointer outline-none" id="session-selector">
                    @foreach($sessions as $s)
                    <option value="{{ $s->id }}" {{ $selectedSession && $selectedSession->id == $s->id ? 'selected' : '' }}>
                        {{ $s->mata_pelajaran }} — {{ $s->topik }} — {{ $s->kelas->nama }}
                    </option>
                    @endforeach
                </select>
                <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-primary">expand_more</span>
            </div>
        </div>
    </div>

    @if($selectedSession)
    {{-- Bento Stats --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Progress Card --}}
        <div class="lg:col-span-2 glass-card p-8 rounded-2xl shadow-sm border border-outline-variant/15 flex flex-col justify-between">
            <div class="flex justify-between items-start mb-6">
                <div>
                    <p class="text-on-surface-variant text-xs font-bold uppercase tracking-widest mb-1">Status Progres</p>
                    <h3 class="text-4xl font-black text-primary">{{ $progressPercent }}<span class="text-xl font-medium text-on-surface-variant ml-1">%</span></h3>
                </div>
                <div class="bg-primary/10 p-3 rounded-full">
                    <span class="material-symbols-outlined text-primary" style="font-variation-settings: 'FILL' 1;">analytics</span>
                </div>
            </div>
            <div class="space-y-4">
                <div class="flex justify-between items-center text-sm">
                    <span class="font-medium text-on-surface-variant">Selesai: {{ $completedCount }}/{{ $totalStudents }} siswa</span>
                    <span class="text-primary font-bold">{{ $totalStudents - $completedCount }} tersisa</span>
                </div>
                <div class="w-full h-3 bg-surface-container-high rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-primary to-secondary rounded-full shadow-[0_0_12px_rgba(70,72,212,0.3)]" style="width: {{ $progressPercent }}%"></div>
                </div>
            </div>
        </div>

        {{-- Session Context Card --}}
        <div class="bg-surface-container-low p-8 rounded-2xl flex flex-col justify-between">
            <div class="space-y-4">
                <div class="w-12 h-12 bg-surface-container-lowest rounded-xl flex items-center justify-center shadow-sm">
                    <span class="material-symbols-outlined text-secondary">science</span>
                </div>
                <div>
                    <h4 class="font-bold text-on-surface text-lg">{{ $selectedSession->mata_pelajaran }}</h4>
                    <p class="text-on-surface-variant text-sm leading-relaxed">{{ $selectedSession->topik }}</p>
                </div>
            </div>
            <div class="pt-4 border-t border-outline-variant/20 flex items-center gap-2 text-secondary font-bold text-xs">
                <span class="material-symbols-outlined text-xs">calendar_today</span>
                <span>Pertemuan {{ $selectedSession->pertemuan_ke }}/{{ $selectedSession->total_pertemuan }} · {{ $selectedSession->kelas->nama }}</span>
            </div>
        </div>
    </div>

    {{-- Student Table --}}
    <div class="space-y-4">
        <div class="flex items-center justify-between px-2">
            <h3 class="text-xl font-bold text-on-surface">Daftar Partisipan</h3>
        </div>

        <div class="overflow-hidden rounded-2xl border border-outline-variant/15 shadow-sm bg-surface-container-lowest" id="student-table">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low border-b border-outline-variant/20">
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant w-16">#</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Nama Siswa</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">NIS</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Status</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Hasil (Affective Level)</th>
                        <th class="px-6 py-4 text-[10px] font-bold uppercase tracking-widest text-on-surface-variant">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    @forelse($students as $i => $student)
                    <tr class="hover:bg-surface-container-low/50 transition-colors {{ !$student->completed ? 'opacity-70' : '' }}">
                        <td class="px-6 py-4 text-sm font-medium text-on-surface-variant">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-xs font-bold text-primary">
                                    {{ collect(explode(' ', $student->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('') }}
                                </div>
                                <span class="font-semibold text-on-surface">{{ $student->name }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-on-surface-variant">{{ $student->nis ?? '-' }}</td>
                        <td class="px-6 py-4">
                            @if($student->completed)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700">
                                <span class="material-symbols-outlined text-[14px] mr-1" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                                Selesai
                            </span>
                            @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-500">
                                <span class="material-symbols-outlined text-[14px] mr-1">radio_button_unchecked</span>
                                Belum Selesai
                            </span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($student->affective_level)
                            <x-affective-badge :level="$student->affective_level" />
                            @else
                            <span class="text-slate-300 italic text-xs">— Menunggu Respon</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($student->completed)
                            <a href="{{ route('teacher.students.show', ['session' => $selectedSession->id, 'student' => $student->id]) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary/10 text-primary hover:bg-primary hover:text-white rounded-lg text-xs font-bold transition-colors">
                                <span class="material-symbols-outlined text-[14px]">visibility</span>
                                Lihat Detail
                            </a>
                            @else
                            <span class="text-xs text-outline font-medium italic">—</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <span class="material-symbols-outlined text-5xl text-outline/30 mb-3">group_off</span>
                            <p class="text-on-surface-variant font-medium">Tidak ada siswa di sesi ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Footer --}}
    <div class="pt-8 flex flex-col md:flex-row items-center justify-between gap-6 border-t border-outline-variant/20">
        <p class="text-sm text-on-surface-variant font-medium">
            {{ $totalStudents - $completedCount }} siswa belum memulai sesi.
        </p>
    </div>
    @else
    <div class="flex flex-col items-center justify-center py-24 text-center">
        <span class="material-symbols-outlined text-6xl text-outline/30 mb-4">inbox</span>
        <h3 class="text-xl font-bold text-on-surface mb-2">Belum Ada Sesi</h3>
        <p class="text-on-surface-variant">Buat sesi asesmen terlebih dahulu untuk melihat data siswa.</p>
        <a href="{{ route('teacher.sessions.create') }}" class="mt-6 bg-primary text-white px-6 py-3 rounded-xl font-bold">Buat Sesi Baru</a>
    </div>
    @endif
</div>
@endsection
