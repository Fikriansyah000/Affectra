<?php

namespace App\Jobs;

use App\Contracts\AiServiceInterface;
use App\Models\AffectiveMapping;
use App\Models\ChatLog;
use App\Models\SessionAsesmen;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class AnalyzeAffectiveJob implements ShouldQueue, ShouldBeUnique
{
    use Queueable;

    public int $tries = 3;
    public array $backoff = [10, 30, 60];

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $studentId,
        public int $sessionId,
    ) {}

    /**
     * The unique ID of the job.
     */
    public function uniqueId(): string
    {
        return "{$this->studentId}_{$this->sessionId}";
    }

    /**
     * Execute the job.
     */
    public function handle(AiServiceInterface $aiService): void
    {
        $existingMapping = AffectiveMapping::where('student_id', $this->studentId)
            ->where('session_id', $this->sessionId)
            ->first();

        // Keep existing valid analysis, but allow regeneration for invalid/fallback records.
        if ($existingMapping && !$this->shouldRegenerate($existingMapping)) {
            Log::info("Affective mapping already exists for student {$this->studentId}, session {$this->sessionId}. Skipping.");
            return;
        }

        $session = SessionAsesmen::with('kelas')->findOrFail($this->sessionId);

        // Build chat history text
        $chatLogs = ChatLog::where('student_id', $this->studentId)
            ->where('session_id', $this->sessionId)
            ->orderBy('created_at')
            ->get();

        $chatHistory = $chatLogs->map(function ($log) {
            $sender = $log->isBot() ? 'Affectra' : 'Siswa';
            return "{$sender}: {$log->message}";
        })->implode("\n");

        $context = "Mata pelajaran {$session->mata_pelajaran}, topik {$session->topik}, kelas {$session->kelas->nama}.";

        // Call AI service for analysis
        $analysis = $aiService->analyzeAffective($chatHistory, $context);

        // Save result
        $payload = [
            'student_id' => $this->studentId,
            'session_id' => $this->sessionId,
            'level' => $analysis['level'],
            'confidence' => $analysis['confidence'],
            'summary' => $analysis['summary'],
            'evidence' => $analysis['evidence'] ?? null,
            'raw_analysis' => json_encode($analysis),
        ];

        if ($existingMapping) {
            $existingMapping->update($payload);
        } else {
            AffectiveMapping::create($payload);
        }

        Log::info("Affective analysis saved for student {$this->studentId}, session {$this->sessionId}: {$analysis['level']}");
    }

    /**
     * Determine whether an existing analysis should be regenerated.
     */
    private function shouldRegenerate(AffectiveMapping $mapping): bool
    {
        $summary = strtolower(trim((string) $mapping->summary));
        $validLevels = AffectiveMapping::LEVELS;
        $validConfidences = AffectiveMapping::CONFIDENCES;

        if ($summary === '' || str_contains($summary, 'analisis gagal diproses')) {
            return true;
        }

        if (!in_array($mapping->level, $validLevels, true)) {
            return true;
        }

        if (!in_array($mapping->confidence, $validConfidences, true)) {
            return true;
        }

        return false;
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error("AnalyzeAffectiveJob failed for student {$this->studentId}, session {$this->sessionId}", [
            'error' => $exception->getMessage(),
        ]);
    }
}
