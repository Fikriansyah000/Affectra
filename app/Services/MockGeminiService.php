<?php

namespace App\Services;

use App\Contracts\AiServiceInterface;
use App\Models\SessionAsesmen;
use Illuminate\Support\Collection;

class MockGeminiService implements AiServiceInterface
{
    /**
     * Canned responses per stage for development/testing.
     */
    private array $stageResponses = [
        1 => [
            'message' => 'Hai! 👋 Saya Affectra, teman belajarmu. Sebelum kita mulai, gimana kabarmu hari ini? Semoga harimu menyenangkan ya!',
            'stage' => 'pembuka',
        ],
        2 => [
            'message' => 'Wah seru! Coba ceritain dong, apa aja yang kamu ingat dari pelajaran tadi? Bebas aja, nggak perlu urut kok.',
            'stage' => 'recall',
        ],
        3 => [
            'message' => 'Menarik banget! Waktu belajar tadi, gimana perasaanmu? Ada bagian yang bikin kamu penasaran atau mungkin sedikit bingung?',
            'stage' => 'refleksi',
        ],
        4 => [
            'message' => 'Keren refleksinya! Menurutmu, ada nggak sih hal dari topik ini yang pengen kamu terapkan di kehidupan sehari-hari? Misalnya kebiasaan baru atau cara berpikir baru?',
            'stage' => 'afektif',
        ],
        5 => [
            'message' => 'Wah keren banget niatnya! Tapi aku penasaran nih, misalnya hal itu ternyata bikin kamu rugi waktu atau bahkan teman-temanmu nggak setuju, kamu tetap mau lakuin?',
            'stage' => 'probing',
        ],
        6 => [
            'message' => 'Terima kasih sudah berbagi refleksimu yang mendalam! 🌟 Sesi kita sudah selesai. Semangat belajar terus ya! [SESI_SELESAI]',
            'stage' => 'penutup',
        ],
    ];

    /**
     * Track the exchange count to simulate stage progression.
     */
    private int $exchangeCount = 0;

    /**
     * {@inheritdoc}
     */
    public function buildSystemPrompt(SessionAsesmen $session, Collection $questions): string
    {
        return "[MOCK] System prompt for {$session->mata_pelajaran} — {$session->topik}";
    }

    /**
     * {@inheritdoc}
     */
    public function chat(array $history, string $systemPrompt): array
    {
        // Simulate processing delay
        usleep(rand(500000, 1500000)); // 0.5–1.5 seconds

        // Determine stage based on number of user messages in history
        $userMessages = collect($history)->filter(fn($m) => ($m['role'] ?? '') === 'user')->count();
        $stageNumber = min(6, max(1, (int) ceil($userMessages / 2) + 1));

        $response = $this->stageResponses[$stageNumber] ?? $this->stageResponses[3];
        $isEnd = $stageNumber >= 6;

        // Clean [SESI_SELESAI] marker from displayed message
        $message = str_replace('[SESI_SELESAI]', '', $response['message']);

        $result = [
            'message' => trim($message),
            'stage' => $response['stage'],
            'stage_number' => $stageNumber,
            'is_end' => $isEnd,
            'timestamp' => now()->toIso8601String(),
        ];

        if ($isEnd) {
            $result['summary'] = $this->generateMockSummary();
        }

        return $result;
    }

    /**
     * {@inheritdoc}
     */
    public function analyzeAffective(string $chatHistory, string $context): array
    {
        // Simulate processing delay
        usleep(rand(1000000, 2000000)); // 1–2 seconds

        $levels = ['receiving', 'responding', 'valuing', 'organization', 'characterization'];
        $confidences = ['tinggi', 'sedang', 'rendah'];

        $randomLevel = $levels[array_rand($levels)];
        $randomConfidence = $confidences[array_rand($confidences)];

        return [
            'level' => $randomLevel,
            'confidence' => $randomConfidence,
            'summary' => 'Siswa menunjukkan partisipasi aktif dalam diskusi dan mampu menghubungkan materi dengan pengalaman pribadi.',
            'evidence' => '"Saya jadi paham kenapa topik ini penting buat kehidupan kita sehari-hari."',
        ];
    }

    /**
     * Generate a mock summary for completed sessions.
     */
    private function generateMockSummary(): array
    {
        $levels = ['receiving', 'responding', 'valuing', 'organization', 'characterization'];

        return [
            'level' => $levels[array_rand($levels)],
            'confidence' => 'tinggi',
            'summary' => 'Siswa menunjukkan partisipasi aktif dalam diskusi dan mampu menghubungkan materi dengan pengalaman pribadi.',
            'evidence' => '"Saya jadi paham kenapa topik ini penting buat kehidupan kita sehari-hari."',
        ];
    }
}
