<?php

use App\Models\TimerSession;
use App\Models\User;
use App\Services\TimerSessionService;

it('records a session for the user', function () {
    $user = User::factory()->create();
    $service = app(TimerSessionService::class);

    $session = $service->record($user, [
        'mode' => 'focus',
        'label' => 'Deep work',
        'duration_seconds' => 1500,
        'target_seconds' => 1500,
        'started_at' => now()->subMinutes(25),
        'ended_at' => now(),
    ]);

    expect($session->user_id)->toBe($user->id)
        ->and($session->label)->toBe('Deep work');

    $this->assertModelExists($session);
});

it('deletes a session owned by the user', function () {
    $user = User::factory()->create();
    $session = TimerSession::factory()->for($user)->create();
    $service = app(TimerSessionService::class);

    expect($service->delete($user, $session))->toBeTrue();
    $this->assertModelMissing($session);
});

it('refuses to delete another user session', function () {
    $user = User::factory()->create();
    $session = TimerSession::factory()->for(User::factory())->create();
    $service = app(TimerSessionService::class);

    expect($service->delete($user, $session))->toBeFalse();
    $this->assertModelExists($session);
});
