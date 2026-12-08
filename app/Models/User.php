<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\TimerMode;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'default_timer_mode',
    'default_focus_minutes',
    'default_countdown_seconds',
    'use_24_hour_clock',
    'timer_sound_enabled',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Default timer settings, mirrored from the database defaults.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'default_timer_mode' => 'focus',
        'default_focus_minutes' => 25,
        'default_countdown_seconds' => 1500,
        'use_24_hour_clock' => false,
        'timer_sound_enabled' => true,
    ];

    /**
     * Get the timer sessions owned by the user.
     */
    public function timerSessions(): HasMany
    {
        return $this->hasMany(TimerSession::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'default_timer_mode' => TimerMode::class,
            'use_24_hour_clock' => 'boolean',
            'timer_sound_enabled' => 'boolean',
        ];
    }
}
