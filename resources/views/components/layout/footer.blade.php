<footer class="border-t border-line bg-surface-raised">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br from-accent to-violet-400 text-white shadow-sm">
                    <x-logo class="h-5 w-5" />
                </span>
                <div>
                    <p class="text-base font-semibold tracking-tight text-ink">{{ config('app.name', 'Timer') }}</p>
                    <p class="text-sm text-ink-muted">{{ __('Focus, countdown, and stopwatch, together.') }}</p>
                </div>
            </div>

            <nav class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm" aria-label="Footer">
                <a href="{{ route('home') }}" class="text-ink-muted transition hover:text-ink">{{ __('Home') }}</a>
                <a href="{{ route('timer') }}" class="text-ink-muted transition hover:text-ink">{{ __('Timer') }}</a>
                @auth
                    <a href="{{ route('history.index') }}" class="text-ink-muted transition hover:text-ink">{{ __('History') }}</a>
                    <a href="{{ route('settings.edit') }}" class="text-ink-muted transition hover:text-ink">{{ __('Settings') }}</a>
                    <a href="{{ route('profile.edit') }}" class="text-ink-muted transition hover:text-ink">{{ __('Profile') }}</a>
                @endauth
                <a href="https://github.com/shibbirtm1/timer" target="_blank" rel="noopener noreferrer" class="text-ink-muted transition hover:text-ink">{{ __('Source') }}</a>
            </nav>
        </div>

        <div class="mt-8 flex flex-col items-center justify-between gap-2 border-t border-line pt-6 text-xs text-ink-muted sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Timer') }}. {{ __('Built with Laravel and Tailwind CSS.') }}</p>
            <p>{{ __('Open source under the MIT license.') }}</p>
        </div>
    </div>
</footer>
