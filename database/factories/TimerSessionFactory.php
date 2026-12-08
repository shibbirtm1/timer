<?php

namespace Database\Factories;

use App\Enums\TimerMode;
use App\Models\TimerSession;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TimerSession>
 */
class TimerSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startedAt = fake()->dateTimeBetween('-1 month', 'now');
        $durationSeconds = fake()->numberBetween(60, 3600);

        return [
            'user_id' => User::factory(),
            'mode' => TimerMode::Focus,
            'label' => null,
            'duration_seconds' => $durationSeconds,
            'target_seconds' => 1500,
            'started_at' => $startedAt,
            'ended_at' => (clone $startedAt)->modify("+{$durationSeconds} seconds"),
        ];
    }
}
