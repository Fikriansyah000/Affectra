<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\AffectiveMapping;
use App\Models\SessionAsesmen;
use App\Models\SessionStudent;
use Illuminate\Support\Facades\Auth;

class TeacherDashboardController extends Controller
{
    /**
     * Teacher dashboard — stats + affective distribution.
     * Scoped to sessions created by this teacher.
     */
    public function index()
    {
        $guru = Auth::user();

        // Only this teacher's sessions
        $sessions = SessionAsesmen::where('guru_id', $guru->id)->get();
        $sessionIds = $sessions->pluck('id');

        // Stats
        $totalSiswa = SessionStudent::whereIn('session_id', $sessionIds)
            ->distinct('student_id')
            ->count('student_id');

        $sesiAktif = $sessions->where('is_active', true)->count();

        $selesaiAsesmen = SessionStudent::whereIn('session_id', $sessionIds)
            ->whereNotNull('completed_at')
            ->count();

        // Affective level distribution
        $affectiveMappings = AffectiveMapping::whereIn('session_id', $sessionIds)->get();
        $totalMappings = $affectiveMappings->count();

        $distribution = [];
        $levels = ['receiving', 'responding', 'valuing', 'organization', 'characterization'];
        foreach ($levels as $level) {
            $count = $affectiveMappings->where('level', $level)->count();
            $distribution[$level] = $totalMappings > 0
                ? round(($count / $totalMappings) * 100)
                : 0;
        }

        return view('teacher.dashboard', compact(
            'guru',
            'totalSiswa',
            'sesiAktif',
            'selesaiAsesmen',
            'distribution'
        ));
    }
}
