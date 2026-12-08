<?php

namespace App\Enums;

enum TimerMode: string
{
    case Focus = 'focus';
    case Countdown = 'countdown';
    case Stopwatch = 'stopwatch';

    public function label(): string
    {
        return match ($this) {
            self::Focus => 'Focus',
            self::Countdown => 'Countdown',
            self::Stopwatch => 'Stopwatch',
        };
    }

    public function isCountdown(): bool
    {
        return match ($this) {
            self::Focus, self::Countdown => true,
            self::Stopwatch => false,
        };
    }
}
