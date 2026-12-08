<x-app-layout>
    <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
        <section class="relative text-center">
            <div class="animate-glow pointer-events-none absolute left-1/2 top-16 h-72 w-72 -translate-x-1/2 rounded-full bg-radial from-accent/30 via-accent/10 to-transparent blur-2xl" aria-hidden="true"></div>

            <div class="animate-rise">
                <x-ui.badge variant="accent">{{ __('Focus, countdown, and stopwatch') }}</x-ui.badge>
            </div>

            <div class="animate-rise mt-8 flex justify-center [animation-delay:100ms]">
                <x-clock.digital-clock />
            </div>

            <h1 class="animate-rise mt-6 bg-linear-to-br from-ink via-ink to-accent bg-clip-text text-4xl font-semibold tracking-tight text-transparent sm:text-5xl [animation-delay:200ms]">
                {{ __('Time your focus, one session at a time.') }}
            </h1>
            <p class="animate-rise mx-auto mt-4 max-w-xl text-lg text-ink-muted [animation-delay:300ms]">
                {{ __('Run a focus block, a countdown, or a stopwatch. Sign in to keep a history of every session and watch your focus time add up.') }}
            </p>

            <div class="animate-rise mt-8 flex flex-wrap items-center justify-center gap-3 [animation-delay:400ms]">
                <x-ui.button size="lg" :href="route('timer')">{{ __('Start a timer') }}</x-ui.button>

                @auth
                    <x-ui.button size="lg" variant="secondary" :href="route('history.index')">{{ __('View history') }}</x-ui.button>
                @else
                    <x-ui.button size="lg" variant="secondary" :href="route('login')">{{ __('Sign in') }}</x-ui.button>
                @endauth
            </div>
        </section>

        <section class="mt-16 grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="animate-rise [animation-delay:500ms]">
                <x-ui.card
                    :href="route('timer', ['mode' => 'focus'])"
                    title="Focus"
                    description="Pomodoro-style blocks with 15, 25, or 50 minute presets."
                >
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-linear-to-br from-accent to-violet-400 text-white shadow-sm">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                        </span>
                        <p class="numeric text-3xl font-semibold text-ink">25:00</p>
                    </div>
                </x-ui.card>
            </div>

            <div class="animate-rise [animation-delay:600ms]">
                <x-ui.card
                    :href="route('timer', ['mode' => 'countdown'])"
                    title="Countdown"
                    description="Set any duration up to 24 hours and count it down."
                >
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-linear-to-br from-sky-400 to-blue-500 text-white shadow-sm">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 3v3M12 18v3M3 12h3M18 12h3" /><circle cx="12" cy="12" r="5" /></svg>
                        </span>
                        <p class="numeric text-3xl font-semibold text-ink">01:00:00</p>
                    </div>
                </x-ui.card>
            </div>

            <div class="animate-rise [animation-delay:700ms]">
                <x-ui.card
                    :href="route('timer', ['mode' => 'stopwatch'])"
                    title="Stopwatch"
                    description="Count up freely with millisecond precision, then save it."
                >
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-linear-to-br from-emerald-400 to-teal-500 text-white shadow-sm">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v3M10 5h4M12 21a8 8 0 108 0a8 8 0 10-8 0" /><path d="M12 12l2 2" /></svg>
                        </span>
                        <p class="numeric text-3xl font-semibold text-ink">00:00.000</p>
                    </div>
                </x-ui.card>
            </div>
        </section>
    </div>
</x-app-layout>
