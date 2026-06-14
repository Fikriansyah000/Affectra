@extends('layouts.teacher')

@section('title', 'Affectra — Kelola Sesi Asesmen')
@section('meta_description', 'Kelola sesi asesmen afektif. Buat, edit, dan atur status sesi belajar mengajar Anda.')

@section('content')
<div class="space-y-10">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-on-surface">Kelola Sesi Asesmen</h1>
            <p class="text-on-surface-variant font-medium mt-1">Kelola dan pantau aktivitas sesi belajar mengajar Anda.</p>
        </div>
        <a href="{{ route('teacher.sessions.create') }}" class="bg-primary hover:bg-primary-container text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 shadow-[0px_12px_32px_rgba(70,72,212,0.15)] transition-all active:scale-95" id="btn-create-session">
            <span class="material-symbols-outlined">add</span>
            Buat Sesi Baru
        </a>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-2xl font-medium flex items-center gap-3" x-data="{ show: true }" x-show="show" x-transition>
        <span class="material-symbols-outlined">check_circle</span>
        {{ session('success') }}
        <button @click="show = false" class="ml-auto"><span class="material-symbols-outlined text-lg">close</span></button>
    </div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/15 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                <span class="material-symbols-outlined">bolt</span>
            </div>
            <div>
                <p class="text-xs font-bold text-outline uppercase tracking-widest">Sesi Aktif</p>
                <p class="text-2xl font-black text-on-surface">{{ $sesiAktif }}</p>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-6 rounded-2xl border border-outline-variant/15 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-secondary/10 flex items-center justify-center text-secondary">
                <span class="material-symbols-outlined">assignment</span>
            </div>
            <div>
                <p class="text-xs font-bold text-outline uppercase tracking-widest">Total Topik</p>
                <p class="text-2xl font-black text-on-surface">{{ $totalTopik }}</p>
            </div>
        </div>
    </div>

    {{-- Sessions Table --}}
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden border border-outline-variant/15 shadow-[0px_12px_32px_rgba(27,27,35,0.04)] min-h-[300px] flex flex-col" id="sessions-table">
        <div class="flex-1 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low/50">
                        <th class="px-8 py-5 text-xs font-bold text-outline uppercase tracking-widest">Mata Pelajaran</th>
                        <th class="px-6 py-5 text-xs font-bold text-outline uppercase tracking-widest">Topik</th>
                        <th class="px-6 py-5 text-xs font-bold text-outline uppercase tracking-widest text-center">Kelas</th>
                        <th class="px-6 py-5 text-xs font-bold text-outline uppercase tracking-widest text-center">Pertemuan</th>
                        <th class="px-6 py-5 text-xs font-bold text-outline uppercase tracking-widest w-48">Status</th>
                        <th class="px-8 py-5 text-xs font-bold text-outline uppercase tracking-widest text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/10">
                    @forelse($sessions as $session)
                    <tr class="hover:bg-surface-container-low/30 transition-colors group">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-primary/10 text-primary flex items-center justify-center">
                                    <span class="material-symbols-outlined">science</span>
                                </div>
                                <span class="font-bold text-on-surface">{{ $session->mata_pelajaran }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-6">
                            <span class="text-on-surface-variant font-medium">{{ $session->topik }}</span>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <span class="px-3 py-1 bg-surface-container-high rounded-full text-xs font-bold text-on-surface-variant">{{ $session->kelas->nama }}</span>
                        </td>
                        <td class="px-6 py-6 text-center">
                            <span class="text-sm font-bold text-on-surface-variant">{{ $session->pertemuan_ke }}/{{ $session->total_pertemuan }}</span>
                        </td>
                        <td class="px-6 py-6">
                            <div class="flex items-center gap-3" x-data="{ active: {{ $session->is_active ? 'true' : 'false' }} }">
                                <form method="POST" action="{{ route('teacher.sessions.toggle', $session->id) }}" id="toggle-form-{{ $session->id }}">
                                    @csrf
                                    @method('PATCH')
                                </form>
                                <button @click="active = !active; $nextTick(() => document.getElementById('toggle-form-{{ $session->id }}').submit())" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200" :class="active ? 'bg-primary' : 'bg-outline-variant'">
                                    <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform duration-200 shadow-sm" :class="active ? 'translate-x-6' : 'translate-x-1'"></span>
                                </button>
                                <div class="flex items-center gap-2">
                                    <template x-if="active">
                                        <div class="flex items-center gap-2">
                                            <div class="w-2 h-2 rounded-full bg-emerald-500 shadow-[0_0_8px_rgba(16,185,129,0.5)]"></div>
                                            <span class="text-sm font-bold text-emerald-600">Aktif</span>
                                        </div>
                                    </template>
                                    <template x-if="!active">
                                        <div class="flex items-center gap-2">
                                            <div class="w-2 h-2 rounded-full bg-error/40"></div>
                                            <span class="text-sm font-bold text-on-surface-variant/60">Nonaktif</span>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('teacher.students', ['session_id' => $session->id]) }}" class="p-2 hover:bg-primary/10 rounded-lg text-primary transition-colors" title="Lihat Siswa">
                                    <span class="material-symbols-outlined text-xl">group</span>
                                </a>
                                <a href="{{ route('teacher.sessions.edit', $session->id) }}" class="p-2 hover:bg-primary/10 rounded-lg text-primary transition-colors" title="Edit">
                                    <span class="material-symbols-outlined text-xl">edit</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-8 py-16 text-center">
                            <div class="flex flex-col items-center gap-4">
                                <span class="material-symbols-outlined text-5xl text-outline/30">inbox</span>
                                <p class="text-on-surface-variant font-medium">Belum ada sesi asesmen. Buat sesi pertamamu!</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($sessions->hasPages())
        <div class="px-8 py-6 bg-surface-container-low/20 flex items-center justify-between border-t border-outline-variant/10 mt-auto">
            <p class="text-sm text-on-surface-variant font-medium">Menampilkan {{ $sessions->firstItem() }} - {{ $sessions->lastItem() }} dari {{ $sessions->total() }} sesi</p>
            {{ $sessions->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
