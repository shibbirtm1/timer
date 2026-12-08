<?php

namespace App\Repositories;

use App\Contracts\Repositories\TimerSessionRepository;
use App\Models\TimerSession;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class EloquentTimerSessionRepository implements TimerSessionRepository
{
    /**
     * Paginate the user's sessions, newest first.
     */
    public function paginateForUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return $user->timerSessions()
            ->latest('started_at')
            ->latest('id')
            ->paginate($perPage);
    }

    /**
     * Find a session owned by the given user.
     */
    public function findForUser(User $user, int $id): ?TimerSession
    {
        return $user->timerSessions()->find($id);
    }

    /**
     * Create a session for the user with the given attributes.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function createForUser(User $user, array $attributes): TimerSession
    {
        return $user->timerSessions()->create($attributes);
    }

    /**
     * Delete a session.
     */
    public function delete(TimerSession $session): bool
    {
        return (bool) $session->delete();
    }

    /**
     * Sum the user's session duration for a mode since a given time.
     */
    public function sumDurationForModeSince(User $user, string $mode, \DateTimeInterface $since): int
    {
        return (int) $user->timerSessions()
            ->where('mode', $mode)
            ->where('started_at', '>=', $since)
            ->sum('duration_seconds');
    }

    /**
     * Count the user's sessions since a given time.
     */
    public function countSince(User $user, \DateTimeInterface $since): int
    {
        return $user->timerSessions()
            ->where('started_at', '>=', $since)
            ->count();
    }

    /**
     * Get the user's longest session duration in seconds.
     */
    public function longestDurationForUser(User $user): int
    {
        return (int) $user->timerSessions()->max('duration_seconds');
    }
}
