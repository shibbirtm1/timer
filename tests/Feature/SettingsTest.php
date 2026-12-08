<?php

use App\Enums\TimerMode;
use App\Models\User;

test('guests are redirected to login from settings', function () {
    $this->get('/settings')->assertRedirect(route('login'));
});

test('the settings page renders the user defaults', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->get('/settings');

    $response->assertOk()
        ->assertSee('Default mode')
        ->assertSee('Focus block length');
});

test('a user can update their timer settings', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->patch('/settings', [
        'default_timer_mode' => 'countdown',
        'default_focus_minutes' => 50,
        'default_countdown_seconds' => 600,
        'use_24_hour_clock' => true,
        'timer_sound_enabled' => false,
    ]);

    $response->assertRedirect(route('settings.edit'));

    $user->refresh();
    expect($user->default_timer_mode)->toBe(TimerMode::Countdown)
        ->and($user->default_focus_minutes)->toBe(50)
        ->and($user->default_countdown_seconds)->toBe(600)
        ->and($user->use_24_hour_clock)->toBeTrue()
        ->and($user->timer_sound_enabled)->toBeFalse();
});

test('an invalid default mode is rejected', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->patch('/settings', [
        'default_timer_mode' => 'nope',
        'default_focus_minutes' => 25,
        'default_countdown_seconds' => 1500,
        'use_24_hour_clock' => false,
        'timer_sound_enabled' => true,
    ]);

    $response->assertSessionHasErrors('default_timer_mode');
    expect($user->refresh()->default_timer_mode)->toBe(TimerMode::Focus);
});

test('the timer page uses the saved default mode', function () {
    $user = User::factory()->create([
        'default_timer_mode' => 'countdown',
        'default_focus_minutes' => 30,
        'default_countdown_seconds' => 900,
    ]);

    $response = $this->actingAs($user)->get('/timer');

    $response->assertOk()
        ->assertSee("initialMode: 'countdown'", false)
        ->assertSee('countdownSeconds: 900', false);
});
