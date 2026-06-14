<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     *
     * Order matters: classes → users → sessions → questions → chat logs.
     */
    public function run(): void
    {
        $this->call([
            KelasSeeder::class,
            UserSeeder::class,
            SessionAsesmenSeeder::class,
            AssessmentQuestionSeeder::class,
            ChatLogSeeder::class,
        ]);
    }
}
