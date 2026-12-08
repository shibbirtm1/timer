<?php

namespace App\Contracts\Repositories;

use App\Models\User;

interface UserSettingsRepository
{
    /**
     * Persist the given settings for the user.
     *
     * @param  array<string, mixed>  $settings
     */
    public function updateSettings(User $user, array $settings): User;
}
