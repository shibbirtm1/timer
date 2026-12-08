<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTimerSessionRequest;
use App\Models\TimerSession;
use App\Services\TimerSessionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TimerSessionController extends Controller
{
    public function __construct(
        private readonly TimerSessionService $sessions,
    ) {}

    /**
     * Store a newly completed timer session.
     */
    public function store(StoreTimerSessionRequest $request): JsonResponse|RedirectResponse
    {
        $session = $this->sessions->record($request->user(), $request->validated());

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

        $this->sessions->delete($request->user(), $timerSession);

        return to_route('history.index')->with('status', 'session-deleted');
    }
}
