<?php

use App\Models\User;
use App\Services\UserSettingsService;

it('updates the user timer settings', function () {
    $user = User::factory()->create();

    app(UserSettingsService::class)->update($user, [
        'default_timer_mode' => 'stopwatch',
        'default_focus_minutes' => 45,
        'default_countdown_seconds' => 600,
        'use_24_hour_clock' => true,
        'timer_sound_enabled' => false,
    ]);

    $user->refresh();
    expect($user->default_timer_mode->value)->toBe('stopwatch')
        ->and($user->default_focus_minutes)->toBe(45)
        ->and($user->use_24_hour_clock)->toBeTrue()
        ->and($user->timer_sound_enabled)->toBeFalse();
});
