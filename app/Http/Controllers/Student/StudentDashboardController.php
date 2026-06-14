<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\AffectiveMapping;
use App\Models\ChatLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class StudentDashboardController extends Controller
{
    /**
     * Student dashboard — active sessions + recent history.
     */
    public function index()
    {
        $student = Auth::user();

        // Active sessions assigned to this student
        $activeSessions = $student->assignedSessions()
            ->where('is_active', true)
            ->whereNull('sessions_asesmen.deleted_at')
            ->wherePivotNull('completed_at')
            ->with('kelas')
            ->get();

        // Recent completed sessions (last 3)
        $recentHistory = $this->attachAffectiveMappings(
            $student->assignedSessions()
                ->wherePivotNotNull('completed_at')
                ->with('kelas')
                ->orderByPivot('completed_at', 'desc')
                ->take(3)
                ->get(),
            $student->id
        );

        return view('student.dashboard', compact('activeSessions', 'recentHistory', 'student'));
    }

    /**
     * Student history — all completed sessions.
     */
    public function history()
    {
        $student = Auth::user();

        $completedSessions = $this->attachAffectiveMappings(
            $student->assignedSessions()
                ->wherePivotNotNull('completed_at')
                ->with('kelas')
                ->orderByPivot('completed_at', 'desc')
                ->get(),
            $student->id
        );

        // Total completed sessions count
        $totalSessions = $completedSessions->count();

        return view('student.history', compact('completedSessions', 'student', 'totalSessions'));
    }

    /**
     * Student history detail — single completed session transcript and analysis.
     */
    public function historyDetail(int $session)
    {
        $student = Auth::user();

        $sessionAsesmen = $student->assignedSessions()
            ->where('sessions_asesmen.id', $session)
            ->wherePivotNotNull('completed_at')
            ->with('kelas')
            ->firstOrFail();

        $chatLogs = ChatLog::where('student_id', $student->id)
            ->where('session_id', $sessionAsesmen->id)
            ->orderBy('created_at')
            ->get();

        $affective = AffectiveMapping::where('student_id', $student->id)
            ->where('session_id', $sessionAsesmen->id)
            ->first();

        $totalMessages = $chatLogs->count();
        $userMessages = $chatLogs->where('sender', 'user')->count();
        $botMessages = $totalMessages - $userMessages;

        return view('student.history-detail', compact(
            'student',
            'sessionAsesmen',
            'chatLogs',
            'affective',
            'totalMessages',
            'userMessages',
            'botMessages'
        ));
    }

    /**
     * Attach affective mapping to each session collection item.
     */
    private function attachAffectiveMappings(Collection $sessions, int $studentId): Collection
    {
        if ($sessions->isEmpty()) {
            return $sessions;
        }

        $mappings = AffectiveMapping::where('student_id', $studentId)
            ->whereIn('session_id', $sessions->pluck('id'))
            ->get()
            ->keyBy('session_id');

        return $sessions->map(function ($session) use ($mappings) {
            $session->affective = $mappings->get($session->id);
            return $session;
        });
    }
}
