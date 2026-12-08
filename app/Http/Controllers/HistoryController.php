<?php

namespace App\Http\Controllers;

use App\Enums\TimerMode;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    /**
     * Display the authenticated user's session history and summary stats.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $sessions = $user->timerSessions()
            ->latest('started_at')
            ->latest('id')
            ->paginate(15);

        $startOfDay = now()->startOfDay();
        $startOfWeek = now()->startOfWeek();

        $focusSessions = $user->timerSessions()->where('mode', TimerMode::Focus);

        return view('history', [
            'sessions' => $sessions,
            'focusTodaySeconds' => (int) (clone $focusSessions)
                ->where('started_at', '>=', $startOfDay)
                ->sum('duration_seconds'),
            'focusWeekSeconds' => (int) (clone $focusSessions)
                ->where('started_at', '>=', $startOfWeek)
                ->sum('duration_seconds'),
            'sessionsThisWeek' => $user->timerSessions()
                ->where('started_at', '>=', $startOfWeek)
                ->count(),
            'longestSessionSeconds' => (int) $user->timerSessions()->max('duration_seconds'),
        ]);
    }
}
