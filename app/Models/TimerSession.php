<?php

namespace App\Models;

use App\Enums\TimerMode;
use Database\Factories\TimerSessionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['mode', 'label', 'duration_seconds', 'target_seconds', 'started_at', 'ended_at'])]
class TimerSession extends Model
{
    /** @use HasFactory<TimerSessionFactory> */
    use HasFactory;

    /**
     * Get the user that owns the session.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'mode' => TimerMode::class,
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }
}
