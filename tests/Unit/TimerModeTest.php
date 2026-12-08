<?php

use App\Enums\TimerMode;

test('each mode has a title case label', function (TimerMode $mode, string $label) {
    expect($mode->label())->toBe($label);
})->with([
    [TimerMode::Focus, 'Focus'],
    [TimerMode::Countdown, 'Countdown'],
    [TimerMode::Stopwatch, 'Stopwatch'],
]);

test('focus and countdown modes count down', function (TimerMode $mode, bool $isCountdown) {
    expect($mode->isCountdown())->toBe($isCountdown);
})->with([
    [TimerMode::Focus, true],
    [TimerMode::Countdown, true],
    [TimerMode::Stopwatch, false],
]);
