<?php

namespace Database\Seeders;

use App\Models\AssessmentQuestion;
use Illuminate\Database\Seeder;

class AssessmentQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $questions = [
            // ── Refleksi ─────────────────────────────
            [
                'tahap' => 'refleksi',
                'pertanyaan' => 'Apa yang kamu rasakan saat belajar topik ini?',
                'contoh_penyampaian' => 'Coba ceritakan perasaanmu ya...',
                'is_active' => true,
                'urutan' => 1,
            ],
            [
                'tahap' => 'refleksi',
                'pertanyaan' => 'Bagaimana sikapmu terhadap isu ini?',
                'contoh_penyampaian' => 'Gimana menurutmu...',
                'is_active' => true,
                'urutan' => 2,
            ],
            [
                'tahap' => 'refleksi',
                'pertanyaan' => 'Pernahkah kamu mengalami hal serupa?',
                'contoh_penyampaian' => 'Boleh sharing sedikit...',
                'is_active' => false,
                'urutan' => 3,
            ],

            // ── Afektif ──────────────────────────────
            [
                'tahap' => 'afektif',
                'pertanyaan' => 'Seberapa penting topik ini menurutmu untuk kehidupan sehari-hari?',
                'contoh_penyampaian' => 'Kalau dipikir-pikir, seberapa relevan sih topik ini buat kamu...',
                'is_active' => true,
                'urutan' => 1,
            ],
            [
                'tahap' => 'afektif',
                'pertanyaan' => 'Apakah kamu merasa ada nilai yang bisa kamu ambil dari materi ini?',
                'contoh_penyampaian' => 'Kira-kira ada pelajaran hidup yang bisa diambil nggak...',
                'is_active' => true,
                'urutan' => 2,
            ],
            [
                'tahap' => 'afektif',
                'pertanyaan' => 'Bagaimana materi ini mengubah cara pandangmu?',
                'contoh_penyampaian' => 'Apakah setelah belajar ini ada sesuatu yang berubah dalam cara berpikirmu...',
                'is_active' => true,
                'urutan' => 3,
            ],
        ];

        foreach ($questions as $q) {
            AssessmentQuestion::create($q);
        }
    }
}
