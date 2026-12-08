<?php

namespace App\Http\Controllers;

use App\Enums\TimerMode;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TimerController extends Controller
{
    /**
     * Display the timer workspace.
     */
    public function __invoke(Request $request): View
    {
        $request->validate([
            'mode' => ['nullable', Rule::enum(TimerMode::class)],
        ]);

        $user = $request->user();

        return view('timer', [
            'initialMode' => $request->query('mode', $user?->default_timer_mode?->value ?? TimerMode::Focus->value),
            'focusMinutes' => $user?->default_focus_minutes ?? 25,
            'countdownSeconds' => $user?->default_countdown_seconds ?? 1500,
            'soundEnabled' => $user?->timer_sound_enabled ?? true,
        ]);
    }
}
