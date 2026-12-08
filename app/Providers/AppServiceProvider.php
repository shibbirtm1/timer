<?php

namespace App\Providers;

use App\Contracts\Repositories\TimerSessionRepository;
use App\Contracts\Repositories\UserSettingsRepository;
use App\Repositories\EloquentTimerSessionRepository;
use App\Repositories\EloquentUserSettingsRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(TimerSessionRepository::class, EloquentTimerSessionRepository::class);
        $this->app->bind(UserSettingsRepository::class, EloquentUserSettingsRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
