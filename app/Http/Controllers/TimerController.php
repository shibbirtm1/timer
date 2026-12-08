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

        return view('timer', [
            'initialMode' => $request->query('mode', TimerMode::Focus->value),
        ]);
    }
}
