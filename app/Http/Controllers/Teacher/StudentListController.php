<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AffectiveMapping;
use App\Models\SessionAsesmen;
use App\Models\SessionStudent;
use App\Models\ChatLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentListController extends Controller
{
    /**
     * Hub Data Siswa — show students per session with completion status.
     * Scoped to sessions created by this teacher.
     */
    public function index(Request $request)
    {
        $guru = Auth::user();

        // Get all sessions owned by this teacher
        $sessions = SessionAsesmen::where('guru_id', $guru->id)
            ->with('kelas')
            ->orderBy('created_at', 'desc')
            ->get();

        // Default to first session or use query param
        $selectedSessionId = $request->input('session_id', $sessions->first()?->id);
        $selectedSession = $sessions->firstWhere('id', $selectedSessionId);

        $students = collect();
        $completedCount = 0;
        $totalStudents = 0;

        if ($selectedSession) {
            // Get students with their completion status
            $sessionStudents = SessionStudent::where('session_id', $selectedSession->id)
                ->with('student.kelas')
                ->get();

            $totalStudents = $sessionStudents->count();

            $students = $sessionStudents->map(function ($pivot) use ($selectedSession) {
                $affective = AffectiveMapping::where('student_id', $pivot->student_id)
                    ->where('session_id', $selectedSession->id)
                    ->first();

                return (object) [
                    'id' => $pivot->student->id,
                    'name' => $pivot->student->name,
                    'nis' => $pivot->student->nis,
                    'completed' => $pivot->completed_at !== null,
                    'completed_at' => $pivot->completed_at,
                    'affective_level' => $affective?->level,
                    'affective_confidence' => $affective?->confidence,
                ];
            });

            $completedCount = $students->where('completed', true)->count();
        }

        $progressPercent = $totalStudents > 0 ? round(($completedCount / $totalStudents) * 100) : 0;

        return view('teacher.students', compact(
            'sessions',
            'selectedSession',
            'students',
            'completedCount',
            'totalStudents',
            'progressPercent',
            'guru'
        ));
    }

    /**
     * Show detail of a student's session.
     */
    public function show($sessionId, $studentId)
    {
        $guru = Auth::user();

        $sessionAsesmen = SessionAsesmen::where('guru_id', $guru->id)
            ->with('kelas')
            ->findOrFail($sessionId);

        $student = User::where('role', 'siswa')->findOrFail($studentId);

        $pivot = SessionStudent::where('session_id', $sessionAsesmen->id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        $chatLogs = ChatLog::where('session_id', $sessionAsesmen->id)
            ->where('student_id', $student->id)
            ->orderBy('created_at')
            ->get();

        $affective = AffectiveMapping::where('session_id', $sessionAsesmen->id)
            ->where('student_id', $student->id)
            ->first();

        return view('teacher.student-detail', compact(
            'sessionAsesmen',
            'student',
            'pivot',
            'chatLogs',
            'affective'
        ));
    }
}
