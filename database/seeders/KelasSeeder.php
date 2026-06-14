<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $classes = [
            ['nama' => 'X-IPA-1',   'tingkat' => '10', 'jurusan' => 'IPA', 'nomor' => 1],
            ['nama' => 'X-IPA-2',   'tingkat' => '10', 'jurusan' => 'IPA', 'nomor' => 2],
            ['nama' => 'X-IPA-3',   'tingkat' => '10', 'jurusan' => 'IPA', 'nomor' => 3],
            ['nama' => 'XI-IPA-1',  'tingkat' => '11', 'jurusan' => 'IPA', 'nomor' => 1],
            ['nama' => 'XI-IPA-2',  'tingkat' => '11', 'jurusan' => 'IPA', 'nomor' => 2],
        ];

        foreach ($classes as $class) {
            Kelas::create($class);
        }
    }
}
