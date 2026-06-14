@extends('layouts.teacher')

@section('title', 'Affectra — Kelola Pertanyaan')
@section('meta_description', 'Kelola bank pertanyaan chatbot untuk asesmen afektif. Tambah, edit, dan atur pertanyaan refleksi dan afektif.')

@section('content')
<div x-data="{ activeTab: 'refleksi' }" class="space-y-10">
    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-on-surface">Kelola Pertanyaan</h1>
            <p class="text-on-surface-variant font-medium mt-1">Kelola bank pertanyaan chatbot untuk asesmen afektif.</p>
        </div>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-6 py-4 rounded-2xl font-medium flex items-center gap-3" x-data="{ show: true }" x-show="show" x-transition>
        <span class="material-symbols-outlined">check_circle</span>
        {{ session('success') }}
        <button @click="show = false" class="ml-auto"><span class="material-symbols-outlined text-lg">close</span></button>
    </div>
    @endif

    {{-- Tab Filter --}}
    <div class="flex gap-1 bg-surface-container-low p-1 rounded-xl w-fit">
        <button @click="activeTab = 'refleksi'" :class="activeTab === 'refleksi' ? 'bg-white text-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high'" class="px-6 py-2.5 rounded-lg font-bold text-sm transition-all">
            Refleksi <span class="ml-1 text-xs opacity-60">({{ $refleksiQuestions->count() }})</span>
        </button>
        <button @click="activeTab = 'afektif'" :class="activeTab === 'afektif' ? 'bg-white text-primary shadow-sm' : 'text-on-surface-variant hover:bg-surface-container-high'" class="px-6 py-2.5 rounded-lg font-bold text-sm transition-all">
            Afektif <span class="ml-1 text-xs opacity-60">({{ $afektifQuestions->count() }})</span>
        </button>
    </div>

    {{-- Questions Table --}}
    <div class="bg-surface-container-lowest rounded-3xl overflow-hidden border border-outline-variant/15 shadow-[0px_4px_16px_rgba(27,27,35,0.04)]" id="questions-table">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-surface-container-low/50 border-b border-outline-variant/15">
                    <th class="px-6 py-5 text-xs font-bold text-outline uppercase tracking-widest w-16">#</th>
                    <th class="px-6 py-5 text-xs font-bold text-outline uppercase tracking-widest">Pertanyaan</th>
                    <th class="px-6 py-5 text-xs font-bold text-outline uppercase tracking-widest">Contoh Penyampaian</th>
                    <th class="px-6 py-5 text-xs font-bold text-outline uppercase tracking-widest text-center w-32">Status</th>
                    <th class="px-6 py-5 text-xs font-bold text-outline uppercase tracking-widest text-right w-32">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/10">
                @foreach($questions as $q)
                <tr class="hover:bg-surface-container-low/30 transition-colors group" x-show="activeTab === '{{ $q->tahap }}'" x-transition>
                    <td class="px-6 py-6">
                        <span class="text-xl font-black text-primary/30">{{ str_pad($q->urutan, 2, '0', STR_PAD_LEFT) }}</span>
                    </td>
                    <td class="px-6 py-6">
                        <p class="font-bold text-on-surface leading-relaxed">{{ $q->pertanyaan }}</p>
                    </td>
                    <td class="px-6 py-6">
                        <div class="flex items-start gap-2">
                            <span class="material-symbols-outlined text-primary/40 text-sm mt-0.5" style="font-variation-settings: 'FILL' 1;">square</span>
                            <p class="text-on-surface-variant text-sm italic">{{ $q->contoh_penyampaian ?? '—' }}</p>
                        </div>
                    </td>
                    <td class="px-6 py-6 text-center">
                        <form method="POST" action="{{ route('teacher.questions.toggle', $q->id) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200 {{ $q->is_active ? 'bg-primary' : 'bg-outline-variant' }}">
                                <span class="inline-block h-4 w-4 transform rounded-full bg-white transition-transform duration-200 shadow-sm {{ $q->is_active ? 'translate-x-6' : 'translate-x-1' }}"></span>
                            </button>
                        </form>
                    </td>
                    <td class="px-6 py-6 text-right">
                        <div class="flex justify-end gap-1">
                            <form method="POST" action="{{ route('teacher.questions.destroy', $q->id) }}" onsubmit="return confirm('Hapus pertanyaan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-2 hover:bg-error/10 rounded-lg text-error transition-colors" title="Hapus">
                                    <span class="material-symbols-outlined text-xl">delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Add Question Card --}}
    <div x-data="{ showForm: false }" class="bg-surface-container-lowest rounded-3xl p-8 border border-outline-variant/15">
        <button @click="showForm = !showForm" class="flex items-center gap-3 text-primary font-bold hover:opacity-80 transition-opacity">
            <span class="material-symbols-outlined" x-text="showForm ? 'expand_less' : 'add_circle'"></span>
            <span x-text="showForm ? 'Tutup Form' : 'Tambah Pertanyaan Baru'"></span>
        </button>

        <form x-show="showForm" x-transition method="POST" action="{{ route('teacher.questions.store') }}" class="mt-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Tahap</label>
                    <select name="tahap" class="w-full appearance-none border border-outline-variant/20 rounded-xl py-3 px-4 bg-surface-container-low text-on-surface font-medium focus:ring-2 focus:ring-primary/20 outline-none" required>
                        <option value="refleksi">Refleksi</option>
                        <option value="afektif">Afektif</option>
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Urutan</label>
                    <input name="urutan" type="number" min="0" value="0" class="w-full border border-outline-variant/20 rounded-xl py-3 px-4 bg-surface-container-low text-on-surface font-medium focus:ring-2 focus:ring-primary/20 outline-none"/>
                </div>
            </div>
            <div class="space-y-2">
                <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Pertanyaan</label>
                <textarea name="pertanyaan" rows="2" class="w-full border border-outline-variant/20 rounded-xl py-3 px-4 bg-surface-container-low text-on-surface focus:ring-2 focus:ring-primary/20 outline-none" placeholder="Tulis pertanyaan..." required></textarea>
            </div>
            <div class="space-y-2">
                <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Contoh Penyampaian (opsional)</label>
                <input name="contoh_penyampaian" class="w-full border border-outline-variant/20 rounded-xl py-3 px-4 bg-surface-container-low text-on-surface focus:ring-2 focus:ring-primary/20 outline-none" placeholder="Contoh cara menyampaikan pertanyaan..."/>
            </div>
            <button type="submit" class="bg-primary text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-primary/20 hover:bg-primary-container active:scale-95 transition-all">
                Simpan Pertanyaan
            </button>
        </form>
    </div>
</div>
@endsection
