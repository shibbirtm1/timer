<?php

namespace App\Repositories;

use App\Contracts\Repositories\UserSettingsRepository;
use App\Models\User;

class EloquentUserSettingsRepository implements UserSettingsRepository
{
    /**
     * Persist the given settings for the user.
     *
     * @param  array<string, mixed>  $settings
     */
    public function updateSettings(User $user, array $settings): User
    {
        $user->fill($settings);
        $user->save();

        return $user;
    }
}
