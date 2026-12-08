<?php

use App\Models\TimerSession;
use App\Models\User;

test('guests are redirected to login when storing a session', function () {
    $response = $this->post('/sessions', validSessionPayload());

    $response->assertRedirect(route('login'));
    expect(TimerSession::count())->toBe(0);
});

describe('validation', function () {
    test('mode must be a valid timer mode', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/sessions', validSessionPayload(['mode' => 'nope']));

        $response->assertSessionHasErrors('mode');
        expect(TimerSession::count())->toBe(0);
    });

    test('duration must be at least one second', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/sessions', validSessionPayload(['duration_seconds' => 0]));

        $response->assertSessionHasErrors('duration_seconds');
        expect(TimerSession::count())->toBe(0);
    });

    test('ended_at must not be before started_at', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/sessions', validSessionPayload([
            'started_at' => now()->subMinutes(5)->toIso8601String(),
            'ended_at' => now()->subMinutes(10)->toIso8601String(),
        ]));

        $response->assertSessionHasErrors('ended_at');
        expect(TimerSession::count())->toBe(0);
    });

    test('label may not exceed one hundred characters', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/sessions', validSessionPayload([
            'label' => str_repeat('a', 101),
        ]));

        $response->assertSessionHasErrors('label');
        expect(TimerSession::count())->toBe(0);
    });
});

test('a valid session is stored for the authenticated user', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->postJson('/sessions', validSessionPayload([
        'mode' => 'countdown',
        'label' => 'Deep work',
        'duration_seconds' => 1500,
        'target_seconds' => 1500,
    ]));

    $response->assertCreated();

    $session = TimerSession::sole();
    expect($session->user_id)->toBe($user->id)
        ->and($session->mode->value)->toBe('countdown')
        ->and($session->label)->toBe('Deep work')
        ->and($session->duration_seconds)->toBe(1500);
});

test('a non json store redirects to history', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/sessions', validSessionPayload());

    $response->assertRedirect(route('history.index'));
    expect(TimerSession::count())->toBe(1);
});

test('history shows only the acting user sessions', function () {
    $user = User::factory()->create();
    $other = User::factory()->create();

    $own = TimerSession::factory()->for($user)->create(['label' => 'Mine']);
    TimerSession::factory()->for($other)->create(['label' => 'Theirs']);

    $response = $this->actingAs($user)->get('/history');

    $response->assertOk()
        ->assertSee('Mine')
        ->assertDontSee('Theirs');

    expect($own->user_id)->toBe($user->id);
});

test('a user cannot delete another user session', function () {
    $user = User::factory()->create();
    $session = TimerSession::factory()->for(User::factory())->create();

    $response = $this->actingAs($user)->delete("/sessions/{$session->id}");

    $response->assertNotFound();
    expect(TimerSession::find($session->id))->not->toBeNull();
});

test('a user can delete their own session', function () {
    $user = User::factory()->create();
    $session = TimerSession::factory()->for($user)->create();

    $response = $this->actingAs($user)->delete("/sessions/{$session->id}");

    $response->assertRedirect(route('history.index'));
    expect(TimerSession::find($session->id))->toBeNull();
});

function validSessionPayload(array $overrides = []): array
{
    return array_merge([
        'mode' => 'focus',
        'label' => null,
        'duration_seconds' => 1500,
        'target_seconds' => 1500,
        'started_at' => now()->subMinutes(25)->toIso8601String(),
        'ended_at' => now()->toIso8601String(),
    ], $overrides);
}
