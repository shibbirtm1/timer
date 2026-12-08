<x-app-layout>
    <div class="mx-auto max-w-6xl px-4 py-10 sm:px-6 lg:px-8">
        <div
            x-data="timerWorkspace({
                guest: @js(auth()->guest()),
                initialMode: @js($initialMode),
                presets: @js(collect([15, $focusMinutes, 50])->unique()->sort()->values()->all()),
                focusMinutes: @js($focusMinutes),
                countdownSeconds: @js($countdownSeconds),
                soundEnabled: @js($soundEnabled),
                userId: @js(auth()->id()),
            })"
            class="space-y-6"
        >
            <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h1 class="text-2xl font-semibold tracking-tight text-ink">{{ __('Timers') }}</h1>
                    <p class="mt-1 text-sm text-ink-muted">{{ __('Show the timers you need and run them side by side. They keep running if you refresh.') }}</p>
                </div>

                <p x-show="guest" class="text-sm text-ink-muted">
                    <a href="{{ route('login') }}" class="font-medium text-accent hover:underline">{{ __('Sign in') }}</a>
                    {{ __('to save sessions to your history.') }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2" role="group" aria-label="{{ __('Choose visible timers') }}">
                <span class="mr-1 text-xs font-medium uppercase tracking-wide text-ink-muted">{{ __('Show') }}</span>

                @foreach (['focus' => 'Focus', 'countdown' => 'Countdown', 'stopwatch' => 'Stopwatch'] as $value => $label)
                    <button
                        type="button"
                        @click="toggleVisibility('{{ $value }}')"
                        :aria-pressed="isVisible('{{ $value }}')"
                        :disabled="isVisible('{{ $value }}') && visible.length === 1"
                        :class="isVisible('{{ $value }}')
                            ? 'border-accent bg-accent-soft text-accent'
                            : 'border-line bg-surface-raised text-ink-muted hover:text-ink'"
                        class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-sm font-medium transition disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <svg x-show="isVisible('{{ $value }}')" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M16.7 5.3a1 1 0 0 1 0 1.4l-7.5 7.5a1 1 0 0 1-1.4 0L3.3 9.7a1 1 0 1 1 1.4-1.4l3.8 3.8 6.8-6.8a1 1 0 0 1 1.4 0Z" clip-rule="evenodd" />
                        </svg>
                        <svg x-show="!isVisible('{{ $value }}')" class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M4 10h12" stroke-linecap="round" />
                        </svg>
                        <span>{{ $label }}</span>
                        <span
                            x-show="isRunning('{{ $value }}')"
                            x-cloak
                            class="ml-0.5 inline-flex h-1.5 w-1.5 rounded-full bg-emerald-500"
                            aria-hidden="true"
                        ></span>
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                <div x-show="isVisible('focus')" x-cloak class="flex">
                    <x-timer.card mode="focus" title="Focus" accent="accent" class="w-full">
                        <x-slot name="icon">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                        </x-slot>

                        <div class="flex flex-wrap items-center justify-center gap-1.5">
                            <template x-for="minutes in presets" :key="minutes">
                                <button
                                    type="button"
                                    @click="setPreset(minutes)"
                                    :disabled="isRunning('focus') || elapsedMs('focus') > 0"
                                    :class="timers.focus.targetSeconds === minutes * 60 ? 'border-accent text-accent' : 'border-line text-ink-muted hover:text-ink'"
                                    class="rounded-full border px-3 py-1 text-xs font-medium transition disabled:opacity-40"
                                    x-text="`${minutes} min`"
                                ></button>
                            </template>

                            <form
                                class="flex items-center gap-1 rounded-full border border-line bg-surface-raised pl-2.5 pr-1"
                                @submit.prevent="setCustomFocus(customFocus)"
                            >
                                <label for="custom-focus" class="text-[10px] font-semibold uppercase tracking-wide text-ink-muted">{{ __('Custom') }}</label>
                                <input
                                    id="custom-focus"
                                    type="number"
                                    min="1"
                                    max="180"
                                    step="1"
                                    inputmode="numeric"
                                    placeholder="45"
                                    x-model="customFocus"
                                    :disabled="isRunning('focus') || elapsedMs('focus') > 0"
                                    class="numeric w-12 border-0 bg-transparent py-1 text-center text-xs text-ink placeholder:text-ink-muted/60 focus:outline-none disabled:opacity-40"
                                >
                                <button
                                    type="submit"
                                    :disabled="isRunning('focus') || elapsedMs('focus') > 0"
                                    class="grid h-6 w-6 place-items-center rounded-full bg-accent text-white transition hover:bg-accent-hover disabled:opacity-40"
                                    :aria-label="{{ __('Apply custom focus time') }}"
                                >
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path d="M8.5 4.5 15 11l-6.5 6.5-1.4-1.4L12.2 11 7.1 5.9l1.4-1.4Z" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </x-timer.card>
                </div>

                <div x-show="isVisible('countdown')" x-cloak class="flex">
                    <x-timer.card mode="countdown" title="Countdown" accent="countdown" class="w-full">
                        <x-slot name="icon">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 3v3M12 18v3M3 12h3M18 12h3" /><circle cx="12" cy="12" r="5" /></svg>
                        </x-slot>

                        <div class="flex items-end justify-center gap-1.5">
                            <label class="flex flex-col items-center text-[10px] uppercase tracking-wide text-ink-muted">
                                {{ __('H') }}
                                <input type="number" min="0" max="23" x-model.number="countdownInput.hours" @input="syncCountdownTarget()" :disabled="isRunning('countdown') || elapsedMs('countdown') > 0" class="numeric mt-1 w-14 rounded-lg border border-line bg-surface-raised px-2 py-1.5 text-center text-sm text-ink disabled:opacity-40" />
                            </label>
                            <label class="flex flex-col items-center text-[10px] uppercase tracking-wide text-ink-muted">
                                {{ __('M') }}
                                <input type="number" min="0" max="59" x-model.number="countdownInput.minutes" @input="syncCountdownTarget()" :disabled="isRunning('countdown') || elapsedMs('countdown') > 0" class="numeric mt-1 w-14 rounded-lg border border-line bg-surface-raised px-2 py-1.5 text-center text-sm text-ink disabled:opacity-40" />
                            </label>
                            <label class="flex flex-col items-center text-[10px] uppercase tracking-wide text-ink-muted">
                                {{ __('S') }}
                                <input type="number" min="0" max="59" x-model.number="countdownInput.seconds" @input="syncCountdownTarget()" :disabled="isRunning('countdown') || elapsedMs('countdown') > 0" class="numeric mt-1 w-14 rounded-lg border border-line bg-surface-raised px-2 py-1.5 text-center text-sm text-ink disabled:opacity-40" />
                            </label>
                        </div>
                    </x-timer.card>
                </div>

                <div x-show="isVisible('stopwatch')" x-cloak class="flex">
                    <x-timer.card mode="stopwatch" title="Stopwatch" accent="stopwatch" class="w-full">
                        <x-slot name="icon">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v3M10 5h4M12 21a8 8 0 108 0a8 8 0 10-8 0" /><path d="M12 12l2 2" /></svg>
                        </x-slot>

                        <p class="text-center text-xs text-ink-muted">{{ __('Counts up with millisecond precision.') }}</p>
                    </x-timer.card>
                </div>
            </div>

            <x-timer.expanded mode="focus" title="Focus" gradient="from-accent to-violet-500">
                <x-slot name="icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" /></svg>
                </x-slot>

                <div x-show="!isRunning('focus') && elapsedMs('focus') === 0" x-cloak class="flex flex-wrap items-center justify-center gap-2">
                    <template x-for="minutes in presets" :key="minutes">
                        <button
                            type="button"
                            @click="setPreset(minutes)"
                            :class="timers.focus.targetSeconds === minutes * 60 ? 'border-accent text-accent' : 'border-line text-ink-muted hover:text-ink'"
                            class="rounded-full border px-4 py-1.5 text-sm font-medium transition"
                            x-text="`${minutes} min`"
                        ></button>
                    </template>

                    <form class="flex items-center gap-1 rounded-full border border-line bg-surface-raised pl-3 pr-1" @submit.prevent="setCustomFocus(customFocus)">
                        <label for="expanded-custom-focus" class="text-[10px] font-semibold uppercase tracking-wide text-ink-muted">{{ __('Custom') }}</label>
                        <input id="expanded-custom-focus" type="number" min="1" max="180" inputmode="numeric" placeholder="45" x-model="customFocus" class="numeric w-14 border-0 bg-transparent py-1.5 text-center text-sm text-ink placeholder:text-ink-muted/60 focus:outline-none">
                        <button type="submit" class="grid h-6 w-6 place-items-center rounded-full bg-accent text-white transition hover:bg-accent-hover" :aria-label="{{ __('Apply custom focus time') }}">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M8.5 4.5 15 11l-6.5 6.5-1.4-1.4L12.2 11 7.1 5.9l1.4-1.4Z" /></svg>
                        </button>
                    </form>
                </div>
            </x-timer.expanded>

            <x-timer.expanded mode="countdown" title="Countdown" gradient="from-sky-400 to-blue-500">
                <x-slot name="icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 3v3M12 18v3M3 12h3M18 12h3" /><circle cx="12" cy="12" r="5" /></svg>
                </x-slot>

                <div x-show="!isRunning('countdown') && elapsedMs('countdown') === 0" x-cloak class="flex items-end justify-center gap-2">
                    <label class="flex flex-col items-center text-[10px] uppercase tracking-wide text-ink-muted">
                        {{ __('H') }}
                        <input type="number" min="0" max="23" x-model.number="countdownInput.hours" @input="syncCountdownTarget()" class="numeric mt-1 w-16 rounded-lg border border-line bg-surface-raised px-2 py-2 text-center text-base text-ink" />
                    </label>
                    <label class="flex flex-col items-center text-[10px] uppercase tracking-wide text-ink-muted">
                        {{ __('M') }}
                        <input type="number" min="0" max="59" x-model.number="countdownInput.minutes" @input="syncCountdownTarget()" class="numeric mt-1 w-16 rounded-lg border border-line bg-surface-raised px-2 py-2 text-center text-base text-ink" />
                    </label>
                    <label class="flex flex-col items-center text-[10px] uppercase tracking-wide text-ink-muted">
                        {{ __('S') }}
                        <input type="number" min="0" max="59" x-model.number="countdownInput.seconds" @input="syncCountdownTarget()" class="numeric mt-1 w-16 rounded-lg border border-line bg-surface-raised px-2 py-2 text-center text-base text-ink" />
                    </label>
                </div>
            </x-timer.expanded>

            <x-timer.expanded mode="stopwatch" title="Stopwatch" gradient="from-emerald-400 to-teal-500">
                <x-slot name="icon">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 2v3M10 5h4M12 21a8 8 0 108 0a8 8 0 10-8 0" /><path d="M12 12l2 2" /></svg>
                </x-slot>
            </x-timer.expanded>
        </div>
    </div>
</x-app-layout>
