<?php

namespace App\Data;

use App\Models\TimerSession;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

final readonly class TimerHistorySummary
{
    /**
     * @param  LengthAwarePaginator<int, TimerSession>  $sessions
     */
    public function __construct(
        public LengthAwarePaginator $sessions,
        public int $focusTodaySeconds,
        public int $focusWeekSeconds,
        public int $sessionsThisWeek,
        public int $longestSessionSeconds,
    ) {}
}
