<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTimerSessionRequest;
use App\Models\TimerSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TimerSessionController extends Controller
{
    /**
     * Store a newly completed timer session.
     */
    public function store(StoreTimerSessionRequest $request): JsonResponse|RedirectResponse
    {
        $session = $request->user()->timerSessions()->create($request->validated());

        if ($request->expectsJson()) {
            return response()->json(['id' => $session->id], 201);
        }

        return to_route('history.index')->with('status', 'session-saved');
    }

    /**
     * Delete one of the user's timer sessions.
     */
    public function destroy(Request $request, TimerSession $timerSession): RedirectResponse
    {
        abort_unless($request->user()->can('delete', $timerSession), 404);

        $timerSession->delete();

        return to_route('history.index')->with('status', 'session-deleted');
    }
}
