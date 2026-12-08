<?php

namespace App\Contracts\Repositories;

use App\Models\TimerSession;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TimerSessionRepository
{
    /**
     * Paginate the user's sessions, newest first.
     */
    public function paginateForUser(User $user, int $perPage = 15): LengthAwarePaginator;

    /**
     * Find a session owned by the given user.
     */
    public function findForUser(User $user, int $id): ?TimerSession;

    /**
     * Create a session for the user with the given attributes.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function createForUser(User $user, array $attributes): TimerSession;

    /**
     * Delete a session.
     */
    public function delete(TimerSession $session): bool;

    /**
     * Sum the user's session duration for a mode since a given time.
     */
    public function sumDurationForModeSince(User $user, string $mode, \DateTimeInterface $since): int;

    /**
     * Count the user's sessions since a given time.
     */
    public function countSince(User $user, \DateTimeInterface $since): int;

    /**
     * Get the user's longest session duration in seconds.
     */
    public function longestDurationForUser(User $user): int;
}
