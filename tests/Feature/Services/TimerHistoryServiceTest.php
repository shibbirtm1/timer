<?php

use App\Data\TimerHistorySummary;
use App\Enums\TimerMode;
use App\Models\TimerSession;
use App\Models\User;
use App\Services\TimerHistoryService;

it('summarizes focus time and sessions for the user', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
    ]);

    TimerSession::factory()->for($user)->create([
        'mode' => TimerMode::Focus,
        'duration_seconds' => 1200,
        'started_at' => now()->startOfDay()->addHour(),
    ]);
    TimerSession::factory()->for($user)->create([
        'mode' => TimerMode::Focus,
        'duration_seconds' => 600,
        'started_at' => now()->subWeek()->startOfWeek()->addHour(),
    ]);
    TimerSession::factory()->for($user)->create([
        'mode' => TimerMode::Countdown,
        'duration_seconds' => 300,
        'started_at' => now()->startOfDay()->addHour(),
    ]);

    $summary = app(TimerHistoryService::class)->summaryFor($user);

    expect($summary)->toBeInstanceOf(TimerHistorySummary::class)
        ->and($summary->focusTodaySeconds)->toBe(1200)
        ->and($summary->focusWeekSeconds)->toBe(1200)
        ->and($summary->sessionsThisWeek)->toBe(2)
        ->and($summary->longestSessionSeconds)->toBe(1200)
        ->and($summary->sessions->total())->toBe(3);
});

it('only includes the acting user sessions', function () {
    $user = User::factory()->create();
    TimerSession::factory()->for(User::factory())->create([
        'duration_seconds' => 9999,
        'started_at' => now()->startOfDay()->addHour(),
    ]);

    $summary = app(TimerHistoryService::class)->summaryFor($user);

    expect($summary->longestSessionSeconds)->toBe(0)
        ->and($summary->sessions->total())->toBe(0);
});
