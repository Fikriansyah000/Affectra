<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ── Guru ─────────────────────────────────────
        User::create([
            'name' => 'Dr. Aris Setiawan',
            'email' => 'guru@test.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
            'class_id' => null,
            'nis' => null,
        ]);

        // ── Siswa (10 siswa tersebar di kelas) ───────
        $xIpa2 = Kelas::where('nama', 'X-IPA-2')->first();
        $xIpa3 = Kelas::where('nama', 'X-IPA-3')->first();

        $students = [
            ['name' => 'Andi Saputra',      'nis' => '2024001', 'class_id' => $xIpa2->id],
            ['name' => 'Budi Pratama',       'nis' => '2024002', 'class_id' => $xIpa2->id],
            ['name' => 'Citra Wulandari',    'nis' => '2024003', 'class_id' => $xIpa2->id],
            ['name' => 'Diana Sari',         'nis' => '2024004', 'class_id' => $xIpa2->id],
            ['name' => 'Eko Firmansyah',     'nis' => '2024005', 'class_id' => $xIpa2->id],
            ['name' => 'Fitri Ningsih',      'nis' => '2024006', 'class_id' => $xIpa2->id],
            ['name' => 'Gina Lestari',       'nis' => '2024007', 'class_id' => $xIpa2->id],
            ['name' => 'Hadi Kurniawan',     'nis' => '2024008', 'class_id' => $xIpa3->id],
            ['name' => 'Indah Permata',      'nis' => '2024009', 'class_id' => $xIpa3->id],
            ['name' => 'Joko Widodo',        'nis' => '2024010', 'class_id' => $xIpa3->id],
        ];

        foreach ($students as $i => $student) {
            User::create([
                'name' => $student['name'],
                'email' => 'siswa' . ($i + 1) . '@test.com',
                'password' => Hash::make('password'),
                'role' => 'siswa',
                'class_id' => $student['class_id'],
                'nis' => $student['nis'],
            ]);
        }
    }
}
