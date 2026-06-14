@extends('layouts.teacher')

@section('title', 'Affectra — Buat Sesi Baru')
@section('meta_description', 'Buat sesi asesmen baru dan assign siswa ke topik pembelajaran.')

@section('header-left')
<div class="flex items-center gap-3">
    <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary">
        <span class="material-symbols-outlined">add_circle</span>
    </div>
    <div>
        <h2 class="text-lg font-bold text-on-surface">Buat Sesi Baru</h2>
        <p class="text-xs text-on-surface-variant">Sessions › <span class="text-primary font-bold">Baru</span></p>
    </div>
</div>
@endsection

@section('content')
<div x-data="createSession()" class="grid grid-cols-1 lg:grid-cols-5 gap-8">
    {{-- Left: Form --}}
    <div class="lg:col-span-3">
        <div class="bg-surface-container-lowest rounded-3xl p-8 border border-outline-variant/15 shadow-[0px_4px_16px_rgba(27,27,35,0.04)]">
            <div class="flex items-center gap-3 mb-8">
                <span class="material-symbols-outlined text-primary">school</span>
                <h2 class="text-xl font-bold text-on-surface">Informasi Pembelajaran</h2>
            </div>

            {{-- Validation Errors --}}
            @if($errors->any())
            <div class="mb-6 p-4 bg-error-container/30 rounded-xl border border-error/20">
                <ul class="text-sm text-error space-y-1">
                    @foreach($errors->all() as $error)
                    <li class="flex items-center gap-2"><span class="material-symbols-outlined text-sm">error</span>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form class="space-y-6" method="POST" action="{{ route('teacher.sessions.store') }}" id="create-session-form">
                @csrf

                {{-- Mata Pelajaran & Kelas --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Mata Pelajaran</label>
                        <input class="w-full border border-outline-variant/20 rounded-xl py-3.5 px-4 bg-surface-container-low text-on-surface placeholder:text-outline focus:ring-2 focus:ring-primary/20 focus:border-primary/20 transition-all outline-none" placeholder="Contoh: Biologi" type="text" name="mata_pelajaran" value="{{ old('mata_pelajaran') }}" required/>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Kelas</label>
                        <div class="relative">
                            <select x-model="selectedClassId" @change="fetchStudents()" class="w-full appearance-none border border-outline-variant/20 rounded-xl py-3.5 pl-4 pr-10 bg-surface-container-low text-on-surface font-medium focus:ring-2 focus:ring-primary/20 focus:border-primary/20 transition-all outline-none cursor-pointer" name="class_id" required>
                                <option value="">Pilih Kelas</option>
                                @foreach($classes as $kelas)
                                <option value="{{ $kelas->id }}" {{ old('class_id') == $kelas->id ? 'selected' : '' }}>{{ $kelas->nama }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none text-on-surface-variant">expand_more</span>
                        </div>
                    </div>
                </div>

                {{-- Topik Pembelajaran --}}
                <div class="space-y-2">
                    <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Topik Pembelajaran</label>
                    <input class="w-full border border-outline-variant/20 rounded-xl py-3.5 px-4 bg-surface-container-low text-on-surface placeholder:text-outline focus:ring-2 focus:ring-primary/20 focus:border-primary/20 transition-all outline-none" placeholder="Contoh: Fotosintesis" type="text" name="topik" value="{{ old('topik') }}" required/>
                </div>

                {{-- Pertemuan --}}
                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Pertemuan ke</label>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="pertemuanKe = Math.max(1, pertemuanKe - 1)" class="w-10 h-10 rounded-xl border border-outline-variant/30 flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high active:scale-95 transition-all">
                                <span class="material-symbols-outlined text-xl">remove</span>
                            </button>
                            <input x-model="pertemuanKe" class="flex-1 text-center border border-outline-variant/20 rounded-xl py-3 bg-surface-container-low text-on-surface font-bold text-lg focus:ring-2 focus:ring-primary/20 outline-none" type="number" min="1" name="pertemuan_ke"/>
                            <button type="button" @click="pertemuanKe++" class="w-10 h-10 rounded-xl border border-outline-variant/30 flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high active:scale-95 transition-all">
                                <span class="material-symbols-outlined text-xl">add</span>
                            </button>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <label class="block text-[11px] font-bold uppercase tracking-widest text-on-surface-variant ml-1">Total Pertemuan</label>
                        <div class="flex items-center gap-3">
                            <button type="button" @click="totalPertemuan = Math.max(1, totalPertemuan - 1)" class="w-10 h-10 rounded-xl border border-outline-variant/30 flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high active:scale-95 transition-all">
                                <span class="material-symbols-outlined text-xl">remove</span>
                            </button>
                            <input x-model="totalPertemuan" class="flex-1 text-center border border-outline-variant/20 rounded-xl py-3 bg-surface-container-low text-on-surface font-bold text-lg focus:ring-2 focus:ring-primary/20 outline-none" type="number" min="1" name="total_pertemuan"/>
                            <button type="button" @click="totalPertemuan++" class="w-10 h-10 rounded-xl border border-outline-variant/30 flex items-center justify-center text-on-surface-variant hover:bg-surface-container-high active:scale-95 transition-all">
                                <span class="material-symbols-outlined text-xl">add</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Hidden inputs for selected students --}}
                <template x-for="id in selectedStudents" :key="id">
                    <input type="hidden" name="student_ids[]" :value="id" />
                </template>

                {{-- Info Banner --}}
                <div class="flex items-center gap-3 p-4 bg-primary-fixed/30 rounded-xl border border-primary/10">
                    <span class="material-symbols-outlined text-primary">info</span>
                    <p class="text-sm text-on-surface-variant">Sesi ini akan otomatis masuk ke jurnal mengajar digital Anda.</p>
                </div>
            </form>
        </div>
    </div>

    {{-- Right: Student List --}}
    <div class="lg:col-span-2">
        <div class="bg-surface-container-lowest rounded-3xl p-8 border border-outline-variant/15 shadow-[0px_4px_16px_rgba(27,27,35,0.04)]">
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary">groups</span>
                    <h2 class="text-xl font-bold text-on-surface">Daftar Siswa</h2>
                </div>
                <span class="text-sm font-bold text-primary" x-text="selectedStudents.length + '/' + students.length + ' Siswa'"></span>
            </div>

            {{-- Loading State --}}
            <div x-show="isLoading" class="flex items-center justify-center py-12">
                <span class="material-symbols-outlined animate-spin text-primary text-3xl">progress_activity</span>
            </div>

            {{-- No class selected --}}
            <div x-show="!selectedClassId && !isLoading" class="flex flex-col items-center justify-center py-12 text-center">
                <span class="material-symbols-outlined text-5xl text-outline/30 mb-3">school</span>
                <p class="text-sm text-on-surface-variant font-medium">Pilih kelas terlebih dahulu untuk melihat daftar siswa.</p>
            </div>

            <div x-show="selectedClassId && !isLoading" x-cloak>
                {{-- Search --}}
                <div class="relative mb-4">
                    <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-xl">search</span>
                    <input class="w-full bg-surface-container-low border-none rounded-xl py-3 pl-10 pr-4 text-sm focus:ring-2 focus:ring-primary/20 placeholder:text-outline outline-none" placeholder="Cari nama siswa..." type="text" x-model="searchQuery"/>
                </div>

                {{-- Select All / Clear --}}
                <div class="flex gap-2 mb-4">
                    <button @click="selectAll()" type="button" class="flex-1 flex items-center justify-center gap-2 py-2 px-4 rounded-xl border border-outline-variant/30 text-xs font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors active:scale-95">
                        <span class="material-symbols-outlined text-sm">select_all</span>
                        Pilih Semua
                    </button>
                    <button @click="clearAll()" type="button" class="flex-1 flex items-center justify-center gap-2 py-2 px-4 rounded-xl border border-outline-variant/30 text-xs font-bold text-on-surface-variant hover:bg-surface-container-high transition-colors active:scale-95">
                        <span class="material-symbols-outlined text-sm">deselect</span>
                        Hapus Semua
                    </button>
                </div>

                {{-- Student List --}}
                <div class="space-y-2 max-h-[400px] overflow-y-auto pr-1">
                    <template x-for="student in filteredStudents" :key="student.id">
                        <label class="flex items-center gap-3 p-3 rounded-xl hover:bg-surface-container-low/50 transition-all cursor-pointer group">
                            <input type="checkbox" :value="student.id" x-model.number="selectedStudents" class="w-5 h-5 rounded-lg border-outline-variant text-primary focus:ring-primary/20 cursor-pointer"/>
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold bg-primary/10 text-primary">
                                <span x-text="student.name.split(' ').map(w => w[0]).join('').substring(0, 2)"></span>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-semibold text-on-surface" x-text="student.name"></p>
                                <p class="text-[10px] text-on-surface-variant" x-text="'NIS: ' + student.nis"></p>
                            </div>
                            <span class="material-symbols-outlined text-emerald-500 opacity-0 group-hover:opacity-50 transition-opacity" x-show="selectedStudents.includes(student.id)" style="font-variation-settings: 'FILL' 1;">check_circle</span>
                        </label>
                    </template>
                    <template x-if="students.length === 0 && !isLoading">
                        <div class="text-center py-8">
                            <p class="text-sm text-on-surface-variant">Tidak ada siswa di kelas ini.</p>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Actions --}}
            <div class="flex gap-3 mt-6 pt-6 border-t border-outline-variant/15">
                <a href="{{ route('teacher.sessions') }}" class="flex-1 py-3.5 text-center rounded-xl font-bold text-sm text-on-surface-variant border border-outline-variant/30 hover:bg-surface-container-high transition-all">Batal</a>
                <button type="submit" form="create-session-form" class="flex-1 py-3.5 bg-primary text-on-primary rounded-xl font-bold text-sm shadow-lg shadow-primary/20 hover:bg-primary-container active:scale-95 transition-all" :disabled="selectedStudents.length === 0">Simpan Sesi</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function createSession() {
    return {
        pertemuanKe: {{ old('pertemuan_ke', 1) }},
        totalPertemuan: {{ old('total_pertemuan', 1) }},
        selectedClassId: '{{ old('class_id', '') }}',
        searchQuery: '',
        selectedStudents: [],
        students: [],
        isLoading: false,

        init() {
            if (this.selectedClassId) {
                this.fetchStudents();
            }
        },

        async fetchStudents() {
            if (!this.selectedClassId) {
                this.students = [];
                return;
            }
            this.isLoading = true;
            this.selectedStudents = [];
            try {
                const response = await fetch(`{{ route('teacher.api.students') }}?class_id=${this.selectedClassId}`);
                this.students = await response.json();
            } catch (e) {
                this.students = [];
            }
            this.isLoading = false;
        },

        get filteredStudents() {
            if (!this.searchQuery) return this.students;
            return this.students.filter(s => s.name.toLowerCase().includes(this.searchQuery.toLowerCase()));
        },

        selectAll() { this.selectedStudents = this.students.map(s => s.id); },
        clearAll() { this.selectedStudents = []; },
    }
}
</script>
@endpush
@endsection
