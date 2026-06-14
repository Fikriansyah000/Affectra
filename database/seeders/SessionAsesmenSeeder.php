<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\SessionAsesmen;
use App\Models\User;
use Illuminate\Database\Seeder;

class SessionAsesmenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $guru = User::where('role', 'guru')->first();
        $xIpa2 = Kelas::where('nama', 'X-IPA-2')->first();
        $xIpa3 = Kelas::where('nama', 'X-IPA-3')->first();

        // ── Sesi 1: Biologi — Fotosintesis (Aktif) ───
        $session1 = SessionAsesmen::create([
            'guru_id' => $guru->id,
            'class_id' => $xIpa2->id,
            'mata_pelajaran' => 'Biologi',
            'topik' => 'Fotosintesis',
            'pertemuan_ke' => 2,
            'total_pertemuan' => 4,
            'is_active' => true,
        ]);

        // Assign 7 siswa dari X-IPA-2
        $xIpa2Students = User::where('role', 'siswa')
            ->where('class_id', $xIpa2->id)
            ->take(7)
            ->get();

        foreach ($xIpa2Students as $student) {
            $session1->students()->attach($student->id);
        }

        // ── Sesi 2: Fisika — Gaya Newton (Nonaktif) ──
        $session2 = SessionAsesmen::create([
            'guru_id' => $guru->id,
            'class_id' => $xIpa2->id,
            'mata_pelajaran' => 'Fisika',
            'topik' => 'Gaya Newton',
            'pertemuan_ke' => 1,
            'total_pertemuan' => 3,
            'is_active' => false,
        ]);

        foreach ($xIpa2Students as $student) {
            $session2->students()->attach($student->id);
        }

        // ── Sesi 3: Kimia — Atom (Aktif) ─────────────
        $session3 = SessionAsesmen::create([
            'guru_id' => $guru->id,
            'class_id' => $xIpa3->id,
            'mata_pelajaran' => 'Kimia',
            'topik' => 'Struktur Atom',
            'pertemuan_ke' => 3,
            'total_pertemuan' => 3,
            'is_active' => true,
        ]);

        $xIpa3Students = User::where('role', 'siswa')
            ->where('class_id', $xIpa3->id)
            ->get();

        foreach ($xIpa3Students as $student) {
            $session3->students()->attach($student->id);
        }
    }
}
