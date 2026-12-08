<?php

namespace App\Http\Controllers;

use App\Services\TimerHistoryService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    /**
     * Display the authenticated user's session history and summary stats.
     */
    public function __invoke(Request $request, TimerHistoryService $history): View
    {
        $summary = $history->summaryFor($request->user());

        return view('history', [
            'sessions' => $summary->sessions,
            'focusTodaySeconds' => $summary->focusTodaySeconds,
            'focusWeekSeconds' => $summary->focusWeekSeconds,
            'sessionsThisWeek' => $summary->sessionsThisWeek,
            'longestSessionSeconds' => $summary->longestSessionSeconds,
        ]);
    }
}
