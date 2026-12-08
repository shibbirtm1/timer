<?php

namespace App\Services;

use App\Contracts\Repositories\TimerSessionRepository;
use App\Data\TimerHistorySummary;
use App\Enums\TimerMode;
use App\Models\User;

class TimerHistoryService
{
    public function __construct(
        private readonly TimerSessionRepository $sessions,
    ) {}

    /**
     * Build the history summary for a user's history page.
     */
    public function summaryFor(User $user): TimerHistorySummary
    {
        $startOfDay = now()->startOfDay();
        $startOfWeek = now()->startOfWeek();

        return new TimerHistorySummary(
            sessions: $this->sessions->paginateForUser($user),
            focusTodaySeconds: $this->sessions->sumDurationForModeSince($user, TimerMode::Focus->value, $startOfDay),
            focusWeekSeconds: $this->sessions->sumDurationForModeSince($user, TimerMode::Focus->value, $startOfWeek),
            sessionsThisWeek: $this->sessions->countSince($user, $startOfWeek),
            longestSessionSeconds: $this->sessions->longestDurationForUser($user),
        );
    }
}
