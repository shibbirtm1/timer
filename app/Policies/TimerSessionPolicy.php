<?php

namespace App\Policies;

use App\Models\TimerSession;
use App\Models\User;

class TimerSessionPolicy
{
    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, TimerSession $timerSession): bool
    {
        return $timerSession->user_id === $user->id;
    }
}
