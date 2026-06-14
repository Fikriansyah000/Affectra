<?php

namespace App\Http\Controllers\Student;

use App\Contracts\AiServiceInterface;
use App\Http\Controllers\Controller;
use App\Http\Requests\SendChatRequest;
use App\Jobs\AnalyzeAffectiveJob;
use App\Models\AssessmentQuestion;
use App\Models\ChatLog;
use App\Models\SessionAsesmen;
use App\Models\SessionStudent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ChatbotController extends Controller
{
    public function __construct(
        private AiServiceInterface $aiService
    ) {}

    /**
     * Show the chat page for a session.
     */
    public function show($session)
    {
        $student = Auth::user();
        $sessionAsesmen = SessionAsesmen::with('kelas')->findOrFail($session);

        // Verify student is assigned to this session
        $pivot = SessionStudent::where('session_id', $sessionAsesmen->id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        // Verify session is active
        if (!$sessionAsesmen->is_active) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Sesi ini tidak aktif.');
        }

        // Verify session not already completed
        if ($pivot->completed_at) {
            return redirect()->route('student.history')
                ->with('info', 'Sesi ini sudah selesai.');
        }

        // Mark session as started if first time
        if (!$pivot->started_at) {
            $pivot->update(['started_at' => now()]);
            $pivot->refresh();
        }

        // Load existing chat logs
        $chatLogs = ChatLog::where('student_id', $student->id)
            ->where('session_id', $sessionAsesmen->id)
            ->orderBy('created_at')
            ->get();

        // Generate opening message if this is a brand new session
        if ($chatLogs->isEmpty()) {
            $greeting = "Halo! \u{1F44B} Aku Affectra, teman ngobrolmu hari ini. Sebelum kita mulai bahas soal '{$sessionAsesmen->topik}', gimana kabarmu hari ini?";
            $newLog = ChatLog::create([
                'student_id' => $student->id,
                'session_id' => $sessionAsesmen->id,
                'sender' => 'bot',
                'message' => $greeting,
                'stage' => 'opening',
                'stage_number' => 1,
            ]);
            $chatLogs->push($newLog);
        }

        // Calculate remaining time
        $totalSeconds = config('gemini.session_duration_minutes') * 60;
        $remainingSeconds = $this->calculateServerRemainingSeconds($pivot, $totalSeconds);

        if ($pivot->remaining_seconds !== $remainingSeconds) {
            $pivot->update(['remaining_seconds' => $remainingSeconds]);
        }

        $currentStage = (int) ($chatLogs->whereNotNull('stage_number')->last()?->stage_number ?? 1);

        return view('student.chat', compact(
            'sessionAsesmen',
            'chatLogs',
            'remainingSeconds',
            'currentStage',
            'student'
        ));
    }

    /**
     * Handle sending a chat message (AJAX).
     */
    public function send(SendChatRequest $request): JsonResponse
    {
        $student = Auth::user();
        $sessionId = $request->input('session_id');
        $message = $request->input('message');

        $session = SessionAsesmen::with('kelas')->findOrFail($sessionId);

        // Verify student assignment and active session
        $pivot = SessionStudent::where('session_id', $sessionId)
            ->where('student_id', $student->id)
            ->first();

        if (!$pivot || $pivot->completed_at) {
            return response()->json([
                'success' => false,
                'error' => 'forbidden',
                'message' => 'Sesi sudah selesai atau Anda tidak memiliki akses.',
            ], 403);
        }

        $totalSeconds = config('gemini.session_duration_minutes') * 60;
        $effectiveRemainingSeconds = $this->calculateServerRemainingSeconds($pivot, $totalSeconds);
        if ($pivot->remaining_seconds !== $effectiveRemainingSeconds) {
            $pivot->update(['remaining_seconds' => $effectiveRemainingSeconds]);
        }

        // Check if session expired
        if ($effectiveRemainingSeconds <= 0) {
            // Force end the session
            return $this->forceEnd($student->id, $sessionId, $pivot);
        }

        // Save user message
        ChatLog::create([
            'student_id' => $student->id,
            'session_id' => $sessionId,
            'sender' => 'user',
            'message' => $message,
        ]);

        // Build chat history for AI
        $chatLogs = ChatLog::where('student_id', $student->id)
            ->where('session_id', $sessionId)
            ->orderBy('created_at')
            ->get();

        // Skip AI call for the very first reply in opening phase.
        if ($this->shouldHandleOpeningWithoutAi($chatLogs)) {
            $openingReply = $this->buildOpeningShortcutReply();

            ChatLog::create([
                'student_id' => $student->id,
                'session_id' => $sessionId,
                'sender' => 'bot',
                'message' => $openingReply['message'],
                'stage' => $openingReply['stage'],
                'stage_number' => $openingReply['stage_number'],
            ]);

            return response()->json([
                'success' => true,
                'data' => $openingReply,
            ]);
        }

        $history = $chatLogs->map(fn($log) => [
            'role' => $log->sender === 'bot' ? 'model' : 'user',
            'text' => $log->message,
        ])->toArray();

        // Get active questions for system prompt
        $questions = AssessmentQuestion::active()->ordered()->get();
        $systemPrompt = $this->aiService->buildSystemPrompt($session, $questions);

        try {
            $response = $this->aiService->chat($history, $systemPrompt);

            // Save bot response
            ChatLog::create([
                'student_id' => $student->id,
                'session_id' => $sessionId,
                'sender' => 'bot',
                'message' => $response['message'],
                'stage' => $response['stage'],
                'stage_number' => $response['stage_number'],
            ]);

            // If session ended, mark as complete and dispatch analysis
            if ($response['is_end']) {
                $pivot->update(['completed_at' => now()]);
                AnalyzeAffectiveJob::dispatch($student->id, $sessionId)->delay(now()->addSeconds(rand(5, 60)));
                $response['closing_message'] = $response['message'];
                $response['completion_notice'] = 'Sesi asesmen telah selesai. Hasil analisis sedang diproses.';
            }

            return response()->json([
                'success' => true,
                'data' => $response,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'gemini_error',
                'message' => 'Maaf, Affectra sedang mengalami gangguan. Silakan coba lagi.',
                'retry' => true,
            ], 500);
        }
    }

    /**
     * Handle manual session end (AJAX).
     */
    public function end(Request $request): JsonResponse
    {
        $student = Auth::user();
        $sessionId = $request->input('session_id');

        $pivot = SessionStudent::where('session_id', $sessionId)
            ->where('student_id', $student->id)
            ->first();

        if (!$pivot || $pivot->completed_at) {
            return response()->json([
                'success' => false,
                'message' => 'Sesi sudah selesai.',
            ], 400);
        }

        $pivot->update([
            'completed_at' => now(),
            'remaining_seconds' => 0,
        ]);

        // Inject natural closing message
        $closingMessage = 'Baiklah, karena kamu memilih untuk mengakhiri obrolan ini, mari kita sudahi saja ya. Terima kasih banyak sudah berbagi ceritamu hari ini. Semoga harimu menyenangkan dan belajarmu makin sukses!';
        ChatLog::create([
            'student_id' => $student->id,
            'session_id' => $sessionId,
            'sender' => 'bot',
            'message' => $closingMessage,
            'stage' => 'penutup',
            'stage_number' => 6,
        ]);

        // Dispatch analysis job dengan jeda acak agar tidak terkena limit API Gemini
        AnalyzeAffectiveJob::dispatch($student->id, $sessionId)->delay(now()->addSeconds(rand(5, 60)));

        return response()->json([
            'success' => true,
            'data' => [
                'status' => 'completed',
                'completion_notice' => 'Sesi asesmen telah selesai. Hasil analisis sedang diproses.',
                'summary' => 'Sesi asesmen telah selesai. Hasil analisis sedang diproses.',
                'closing_message' => $closingMessage,
                'completed_at' => now()->toIso8601String(),
            ],
        ]);
    }

    /**
     * Sync time from frontend AJAX ping.
     */
    public function syncTime(Request $request): JsonResponse
    {
        $student = Auth::user();
        $sessionId = $request->input('session_id');
        $remainingSeconds = (int) $request->input('remaining_seconds');

        $pivot = SessionStudent::where('session_id', $sessionId)
            ->where('student_id', $student->id)
            ->first();

        if ($pivot && !$pivot->completed_at && $request->has('remaining_seconds')) {
            $maxTime = config('gemini.session_duration_minutes') * 60;
            $serverRemaining = $this->calculateServerRemainingSeconds($pivot, $maxTime);
            $clampedClientRemaining = max(0, min($maxTime, $remainingSeconds));
            $updatedSeconds = min($serverRemaining, $clampedClientRemaining);
            $pivot->update(['remaining_seconds' => $updatedSeconds]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Force end a session that has expired.
     */
    private function forceEnd(int $studentId, int $sessionId, SessionStudent $pivot): JsonResponse
    {
        $closingMessage = 'Waduh, waktu obrolan kita ternyata sudah habis nih! Seru banget bisa denger ceritamu hari ini. Terima kasih ya sudah jujur dan terbuka. Sampai jumpa di lain kesempatan!';

        $pivot->update([
            'completed_at' => now(),
            'remaining_seconds' => 0,
        ]);

        // Avoid duplicate closing bubble when client retries.
        $hasClosingLog = ChatLog::where('student_id', $studentId)
            ->where('session_id', $sessionId)
            ->where('sender', 'bot')
            ->where('stage_number', 6)
            ->exists();

        if (!$hasClosingLog) {
            ChatLog::create([
                'student_id' => $studentId,
                'session_id' => $sessionId,
                'sender' => 'bot',
                'message' => $closingMessage,
                'stage' => 'penutup',
                'stage_number' => 6,
            ]);
        }

        AnalyzeAffectiveJob::dispatch($studentId, $sessionId)->delay(now()->addSeconds(rand(5, 60)));

        return response()->json([
            'success' => true,
            'data' => [
                'message' => $closingMessage,
                'closing_message' => $closingMessage,
                'completion_notice' => 'Waktu sesi telah habis. Sesi ditutup otomatis dan hasil analisis sedang diproses.',
                'stage' => 'penutup',
                'stage_number' => 6,
                'is_end' => true,
                'timestamp' => now()->toIso8601String(),
            ],
        ]);
    }

    /**
     * Calculate authoritative remaining time based on both DB state and elapsed wall clock.
     */
    private function calculateServerRemainingSeconds(SessionStudent $pivot, int $totalSeconds): int
    {
        $storedRemaining = is_null($pivot->remaining_seconds)
            ? $totalSeconds
            : max(0, min($totalSeconds, (int) $pivot->remaining_seconds));

        if (!$pivot->started_at) {
            return $storedRemaining;
        }

        $elapsedSinceStart = max(0, $pivot->started_at->diffInSeconds(now(), false));
        $remainingByClock = max(0, $totalSeconds - $elapsedSinceStart);

        return min($storedRemaining, $remainingByClock);
    }

    /**
     * Check whether first opening exchange can be handled without AI call.
     */
    private function shouldHandleOpeningWithoutAi(Collection $chatLogs): bool
    {
        $userCount = $chatLogs->where('sender', 'user')->count();
        $botMessages = $chatLogs->where('sender', 'bot')->values();

        if ($userCount !== 1 || $botMessages->count() !== 1) {
            return false;
        }

        $openingBotMessage = $botMessages->first();

        return (int) ($openingBotMessage?->stage_number ?? 0) === 1;
    }

    /**
     * Predefined transition message from opening to recall stage.
     */
    private function buildOpeningShortcutReply(): array
    {
        return [
            'message' => "Senang dengernya! \u{1F60A} Nah sekarang, coba ceritain dong apa aja yang kamu ingat dari pelajaran tadi? Bebas aja, nggak perlu urut kok.",
            'stage' => 'recall',
            'stage_number' => 2,
            'is_end' => false,
            'timestamp' => now()->toIso8601String(),
        ];
    }
}
