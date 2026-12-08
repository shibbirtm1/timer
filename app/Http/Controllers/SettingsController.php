<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSettingsRequest;
use App\Services\UserSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function __construct(
        private readonly UserSettingsService $settings,
    ) {}

    /**
     * Display the timer settings form.
     */
    public function edit(Request $request): View
    {
        return view('settings.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's timer settings.
     */
    public function update(UpdateSettingsRequest $request): RedirectResponse
    {
        $this->settings->update($request->user(), $request->validated());

        return to_route('settings.edit')->with('status', 'settings-updated');
    }
}
