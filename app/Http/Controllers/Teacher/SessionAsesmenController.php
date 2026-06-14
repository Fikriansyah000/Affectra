<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSessionRequest;
use App\Models\Kelas;
use App\Models\SessionAsesmen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionAsesmenController extends Controller
{
    /**
     * List all sessions owned by this teacher.
     */
    public function index()
    {
        $guru = Auth::user();

        $sessions = SessionAsesmen::where('guru_id', $guru->id)
            ->with(['kelas', 'sessionStudents'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        $sesiAktif = SessionAsesmen::where('guru_id', $guru->id)
            ->where('is_active', true)->count();

        $totalTopik = SessionAsesmen::where('guru_id', $guru->id)->count();

        return view('teacher.sessions', compact('sessions', 'sesiAktif', 'totalTopik', 'guru'));
    }

    /**
     * Show form to create a new session.
     */
    public function create()
    {
        $classes = Kelas::orderBy('nama')->get();

        return view('teacher.sessions-create', compact('classes'));
    }

    /**
     * Store a new session.
     */
    public function store(StoreSessionRequest $request)
    {
        $guru = Auth::user();

        $session = SessionAsesmen::create([
            'guru_id' => $guru->id,
            'class_id' => $request->input('class_id'),
            'mata_pelajaran' => $request->input('mata_pelajaran'),
            'topik' => $request->input('topik'),
            'pertemuan_ke' => $request->input('pertemuan_ke', 1),
            'total_pertemuan' => $request->input('total_pertemuan', 1),
            'is_active' => true,
        ]);

        // Attach selected students
        $session->students()->attach($request->input('student_ids'));

        return redirect()->route('teacher.sessions')
            ->with('success', 'Sesi asesmen berhasil dibuat.');
    }

    /**
     * Show form to edit a session.
     */
    public function edit($id)
    {
        $session = SessionAsesmen::where('guru_id', Auth::id())->findOrFail($id);
        $classes = Kelas::orderBy('nama')->get();

        return view('teacher.sessions-edit', compact('session', 'classes'));
    }

    /**
     * Update a session.
     */
    public function update(Request $request, $id)
    {
        $session = SessionAsesmen::where('guru_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'mata_pelajaran' => 'required|string|max:255',
            'topik' => 'required|string|max:255',
            'class_id' => 'required|exists:classes,id',
            'pertemuan_ke' => 'required|integer|min:1',
            'total_pertemuan' => 'required|integer|min:1',
        ]);

        $session->update($validated);

        return redirect()->route('teacher.sessions')
            ->with('success', 'Sesi asesmen berhasil diperbarui.');
    }

    /**
     * Toggle session active/inactive.
     */
    public function toggleActive($id)
    {
        $session = SessionAsesmen::where('guru_id', Auth::id())->findOrFail($id);
        $session->update(['is_active' => !$session->is_active]);

        $status = $session->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Sesi berhasil {$status}.");
    }

    /**
     * Get students by class (AJAX for session create form).
     */
    public function getStudentsByClass(Request $request)
    {
        $classId = $request->input('class_id');

        $students = User::where('role', 'siswa')
            ->where('class_id', $classId)
            ->orderBy('name')
            ->get(['id', 'name', 'nis']);

        return response()->json($students);
    }
}
