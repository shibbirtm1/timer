<?php

namespace App\Services;

use App\Contracts\Repositories\UserSettingsRepository;
use App\Models\User;

class UserSettingsService
{
    public function __construct(
        private readonly UserSettingsRepository $settings,
    ) {}

    /**
     * Update the user's timer settings.
     *
     * @param  array<string, mixed>  $settings
     */
    public function update(User $user, array $settings): User
    {
        return $this->settings->updateSettings($user, $settings);
    }
}
