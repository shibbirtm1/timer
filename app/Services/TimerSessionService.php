<?php

namespace App\Services;

use App\Contracts\Repositories\TimerSessionRepository;
use App\Models\TimerSession;
use App\Models\User;

class TimerSessionService
{
    public function __construct(
        private readonly TimerSessionRepository $sessions,
    ) {}

    /**
     * Record a completed timer session for the user.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function record(User $user, array $attributes): TimerSession
    {
        return $this->sessions->createForUser($user, $attributes);
    }

    /**
     * Delete a session owned by the user.
     */
    public function delete(User $user, TimerSession $session): bool
    {
        if ($session->user_id !== $user->id) {
            return false;
        }

        return $this->sessions->delete($session);
    }
}
