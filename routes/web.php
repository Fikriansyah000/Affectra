<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Student\ChatbotController;
use App\Http\Controllers\Student\StudentDashboardController;
use App\Http\Controllers\Teacher\QuestionController;
use App\Http\Controllers\Teacher\SessionAsesmenController;
use App\Http\Controllers\Teacher\StudentListController;
use App\Http\Controllers\Teacher\TeacherDashboardController;
use Illuminate\Support\Facades\Route;

// ── Root redirect ────────────────────────────────────────
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'guru'
            ? redirect('/teacher/dashboard')
            : redirect('/student/dashboard');
    }
    return redirect('/login');
});

// ── Auth Routes ──────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',     [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login',    [LoginController::class, 'login']);
    Route::get('/register',  [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ── Student Routes ───────────────────────────────────────
Route::middleware(['auth', 'role:siswa'])->prefix('student')->group(function () {
    Route::get('/dashboard',      [StudentDashboardController::class, 'index'])->name('student.dashboard');
    Route::get('/history',        [StudentDashboardController::class, 'history'])->name('student.history');
    Route::get('/history/{session}', [StudentDashboardController::class, 'historyDetail'])->name('student.history.show');
    Route::get('/chat/{session}', [ChatbotController::class, 'show'])
        ->middleware('no.active.chat')
        ->name('student.chat');
    Route::post('/chat/send',     [ChatbotController::class, 'send'])->name('student.chat.send');
    Route::post('/chat/sync-time',[ChatbotController::class, 'syncTime'])->name('student.chat.sync-time');
    Route::post('/chat/end',      [ChatbotController::class, 'end'])->name('student.chat.end');
});

// ── Teacher Routes (Scoped to own sessions) ──────────────
Route::middleware(['auth', 'role:guru'])->prefix('teacher')->group(function () {
    // Dashboard
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('teacher.dashboard');

    // Sessions
    Route::get('/sessions',               [SessionAsesmenController::class, 'index'])->name('teacher.sessions');
    Route::get('/sessions/create',        [SessionAsesmenController::class, 'create'])->name('teacher.sessions.create');
    Route::post('/sessions',              [SessionAsesmenController::class, 'store'])->name('teacher.sessions.store');
    Route::get('/sessions/{id}/edit',     [SessionAsesmenController::class, 'edit'])->name('teacher.sessions.edit');
    Route::put('/sessions/{id}',          [SessionAsesmenController::class, 'update'])->name('teacher.sessions.update');
    Route::patch('/sessions/{id}/toggle', [SessionAsesmenController::class, 'toggleActive'])->name('teacher.sessions.toggle');

    // AJAX: Get students by class
    Route::get('/api/students-by-class', [SessionAsesmenController::class, 'getStudentsByClass'])->name('teacher.api.students');

    // Students Hub
    Route::get('/students',                               [StudentListController::class, 'index'])->name('teacher.students');
    Route::get('/sessions/{session}/students/{student}',  [StudentListController::class, 'show'])->name('teacher.students.show');

    // Questions
    Route::get('/questions',               [QuestionController::class, 'index'])->name('teacher.questions');
    Route::post('/questions',              [QuestionController::class, 'store'])->name('teacher.questions.store');
    Route::put('/questions/{id}',          [QuestionController::class, 'update'])->name('teacher.questions.update');
    Route::delete('/questions/{id}',       [QuestionController::class, 'destroy'])->name('teacher.questions.destroy');
    Route::patch('/questions/{id}/toggle', [QuestionController::class, 'toggleActive'])->name('teacher.questions.toggle');
});
