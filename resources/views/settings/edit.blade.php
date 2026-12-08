<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold leading-tight text-ink">{{ __('Timer settings') }}</h1>
    </x-slot>

    <div class="mx-auto max-w-3xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
            @csrf
            @method('patch')

            <x-ui.card :title="__('Defaults')" :description="__('Choose how the timer starts each time you open it.')">
                <div class="space-y-5">
                    <div>
                        <p class="text-sm font-medium text-ink">{{ __('Default mode') }}</p>
                        <div class="mt-2 grid grid-cols-1 gap-3 sm:grid-cols-3">
                            @foreach (\App\Enums\TimerMode::cases() as $mode)
                                <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-line bg-surface-raised px-4 py-3 text-sm transition hover:border-accent/60">
                                    <input type="radio" name="default_timer_mode" value="{{ $mode->value }}" class="h-4 w-4 accent-accent" @checked(old('default_timer_mode', $user->default_timer_mode?->value) === $mode->value)>
                                    <span class="font-medium text-ink">{{ $mode->label() }}</span>
                                </label>
                            @endforeach
                        </div>
                        <x-input-error class="mt-2" :messages="$errors->get('default_timer_mode')" />
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <div>
                            <x-input-label for="default_focus_minutes" :value="__('Focus block length (minutes)')" />
                            <x-ui.input id="default_focus_minutes" name="default_focus_minutes" type="number" min="1" max="180" class="mt-1" :value="old('default_focus_minutes', $user->default_focus_minutes)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('default_focus_minutes')" />
                        </div>

                        <div>
                            <x-input-label for="default_countdown_seconds" :value="__('Countdown length (seconds)')" />
                            <x-ui.input id="default_countdown_seconds" name="default_countdown_seconds" type="number" min="1" max="86400" class="mt-1" :value="old('default_countdown_seconds', $user->default_countdown_seconds)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('default_countdown_seconds')" />
                        </div>
                    </div>
                </div>
            </x-ui.card>

            <x-ui.card :title="__('Display & sound')" :description="__('Preferences for how timers behave on this account.')">
                <div class="space-y-4">
                    <label class="flex items-start justify-between gap-4">
                        <span>
                            <span class="font-medium text-ink">{{ __('24-hour clock') }}</span>
                            <span class="block text-sm text-ink-muted">{{ __('Show the landing clock in 24-hour time instead of AM/PM.') }}</span>
                        </span>
                        <input type="hidden" name="use_24_hour_clock" value="0">
                        <input type="checkbox" name="use_24_hour_clock" value="1" class="mt-1 h-5 w-5 accent-accent" @checked(old('use_24_hour_clock', $user->use_24_hour_clock))>
                    </label>

                    <label class="flex items-start justify-between gap-4">
                        <span>
                            <span class="font-medium text-ink">{{ __('Timer completion sound') }}</span>
                            <span class="block text-sm text-ink-muted">{{ __('Play a short chime when a countdown or focus block ends.') }}</span>
                        </span>
                        <input type="hidden" name="timer_sound_enabled" value="0">
                        <input type="checkbox" name="timer_sound_enabled" value="1" class="mt-1 h-5 w-5 accent-accent" @checked(old('timer_sound_enabled', $user->timer_sound_enabled))>
                    </label>
                </div>
            </x-ui.card>

            <div class="flex items-center gap-4">
                <x-ui.button type="submit">{{ __('Save settings') }}</x-ui.button>

                <x-ui.button variant="ghost" :href="route('timer')">{{ __('Back to timer') }}</x-ui.button>

                @if (session('status') === 'settings-updated')
                    <p
                        x-data="{ show: true }"
                        x-show="show"
                        x-transition
                        x-init="setTimeout(() => show = false, 2000)"
                        class="text-sm text-ink-muted"
                    >{{ __('Saved.') }}</p>
                @endif
            </div>
        </form>
    </div>
</x-app-layout>
