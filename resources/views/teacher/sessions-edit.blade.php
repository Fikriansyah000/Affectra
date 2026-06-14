@extends('layouts.teacher')

@section('title', 'Affectra — Edit Sesi')
@section('meta_description', 'Edit sesi asesmen.')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-surface-container-lowest rounded-3xl p-8 border border-outline-variant/15 shadow-[0px_4px_16px_rgba(27,27,35,0.04)]">
        <div class="flex items-center gap-3 mb-8">
            <a href="{{ route('teacher.sessions') }}" class="p-2 hover:bg-surface-container-high rounded-lg transition-colors">
                <span class="material-symbols-outlined">arrow_back</span>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-on-surface">Edit Sesi Asesmen</h1>
                <p class="text-sm text-on-surface-variant">{{ $session->mata_pelajaran }} — {{ $session->topik }}</p>
            </div>
        </div>

        @if($errors->any())
        <div class="mb-6 p-4 bg-error-container/30 rounded-xl border border-error/20">
            <ul class="text-sm text-error space-y-1">
                @foreach($errors->all() as $error)
                <li class="flex items-center gap-2"><span class="material-symbols-outlined text-sm">error</span>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('teacher.sessions.update', $session->id) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Mata Pelajaran</label>
                    <input class="w-full border border-outline-variant/20 rounded-xl py-3.5 px-4 bg-surface-container-low text-on-surface focus:ring-2 focus:ring-primary/20 outline-none" type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran', $session->mata_pelajaran) }}" required/>
                </div>
                <div class="space-y-2">
                    <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Kelas</label>
                    <div class="relative">
                        <select class="w-full appearance-none border border-outline-variant/20 rounded-xl py-3.5 pl-4 pr-10 bg-surface-container-low text-on-surface font-medium focus:ring-2 focus:ring-primary/20 outline-none cursor-pointer" name="class_id" required>
                            @foreach($classes as $kelas)
                            <option value="{{ $kelas->id }}" {{ $session->class_id == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama }}</option>
                            @endforeach
                        </select>
                        <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant">expand_more</span>
                    </div>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Topik Pembelajaran</label>
                <input class="w-full border border-outline-variant/20 rounded-xl py-3.5 px-4 bg-surface-container-low text-on-surface focus:ring-2 focus:ring-primary/20 outline-none" type="text" name="topik" value="{{ old('topik', $session->topik) }}" required/>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Pertemuan ke</label>
                    <input class="w-full border border-outline-variant/20 rounded-xl py-3.5 px-4 bg-surface-container-low text-on-surface font-bold text-center focus:ring-2 focus:ring-primary/20 outline-none" type="number" min="1" name="pertemuan_ke" value="{{ old('pertemuan_ke', $session->pertemuan_ke) }}" required/>
                </div>
                <div class="space-y-2">
                    <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Total Pertemuan</label>
                    <input class="w-full border border-outline-variant/20 rounded-xl py-3.5 px-4 bg-surface-container-low text-on-surface font-bold text-center focus:ring-2 focus:ring-primary/20 outline-none" type="number" min="1" name="total_pertemuan" value="{{ old('total_pertemuan', $session->total_pertemuan) }}" required/>
                </div>
            </div>

            <div class="flex gap-4 pt-4">
                <a href="{{ route('teacher.sessions') }}" class="flex-1 py-3.5 text-center rounded-xl font-bold text-sm text-on-surface-variant border border-outline-variant/30 hover:bg-surface-container-high transition-all">Batal</a>
                <button type="submit" class="flex-1 py-3.5 bg-primary text-on-primary rounded-xl font-bold text-sm shadow-lg shadow-primary/20 hover:bg-primary-container active:scale-95 transition-all">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
