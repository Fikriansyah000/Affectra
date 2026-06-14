<?php

namespace App\Http\Middleware;

use App\Models\SessionStudent;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNoActiveChatSession
{
    /**
     * Handle an incoming request.
     *
     * Prevent a student from opening a new chat session while another is active.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        if ($user && $user->isSiswa()) {
            $activeSession = SessionStudent::where('student_id', $user->id)
                ->whereNotNull('started_at')
                ->whereNull('completed_at')
                ->first();

            if ($activeSession) {
                $requestedSessionId = $request->route('session');

                // Allow if the student is accessing their current active session
                if ($requestedSessionId && (int) $requestedSessionId === $activeSession->session_id) {
                    return $next($request);
                }

                return redirect()
                    ->route('student.chat', $activeSession->session_id)
                    ->with('warning', 'Selesaikan sesi berjalan terlebih dahulu.');
            }
        }

        return $next($request);
    }
}
