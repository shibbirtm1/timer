<x-app-layout>
    <div class="mx-auto max-w-3xl px-4 py-10 sm:px-6 lg:px-8">
        <div
            x-data="timerWorkspace({ guest: @js(auth()->guest()), initialMode: @js($initialMode) })"
            class="space-y-6"
        >
            <div class="flex flex-col items-center gap-6 text-center">
                <x-timer.mode-tabs />

                <div
                    role="timer"
                    aria-live="polite"
                    class="numeric text-8xl leading-none text-ink sm:text-9xl"
                    x-text="displayTime()"
                >00:00:00</div>

                <div class="h-1.5 w-full max-w-md overflow-hidden rounded-full bg-surface-sunken">
                    <div class="h-full rounded-full bg-linear-to-r from-accent via-violet-400 to-sky-400 transition-[width] duration-150" :style="`width: ${progress() * 100}%`"></div>
                </div>

                <div x-show="mode === 'focus'" class="flex gap-2" x-cloak>
                    <template x-for="minutes in presets" :key="minutes">
                        <button
                            type="button"
                            @click="setPreset(minutes)"
                            :class="targetSeconds === minutes * 60 ? 'border-accent text-accent' : 'border-line text-ink-muted hover:text-ink'"
                            class="rounded-full border px-4 py-1.5 text-sm font-medium transition"
                            x-text="`${minutes} min`"
                        ></button>
                    </template>
                </div>

                <div x-show="mode === 'countdown'" class="flex items-end gap-2" x-cloak>
                    <label class="flex flex-col text-xs text-ink-muted">
                        {{ __('Hours') }}
                        <input type="number" min="0" max="23" x-model.number="countdown.hours" @input="syncCountdownTarget()" class="numeric mt-1 w-16 rounded-lg border border-line bg-surface-raised px-3 py-2 text-center text-ink" />
                    </label>
                    <label class="flex flex-col text-xs text-ink-muted">
                        {{ __('Minutes') }}
                        <input type="number" min="0" max="59" x-model.number="countdown.minutes" @input="syncCountdownTarget()" class="numeric mt-1 w-16 rounded-lg border border-line bg-surface-raised px-3 py-2 text-center text-ink" />
                    </label>
                    <label class="flex flex-col text-xs text-ink-muted">
                        {{ __('Seconds') }}
                        <input type="number" min="0" max="59" x-model.number="countdown.seconds" @input="syncCountdownTarget()" class="numeric mt-1 w-16 rounded-lg border border-line bg-surface-raised px-3 py-2 text-center text-ink" />
                    </label>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-3">
                    <x-ui.button size="lg" @click="toggle()">
                        <span x-text="running ? '{{ __('Pause') }}' : '{{ __('Start') }}'"></span>
                    </x-ui.button>

                    <x-ui.button size="lg" variant="secondary" @click="finishNow()" x-bind:disabled="elapsedMs === 0">
                        {{ __('Finish & save') }}
                    </x-ui.button>

                    <x-ui.button size="lg" variant="ghost" @click="resetTimer()" x-bind:disabled="elapsedMs === 0">
                        {{ __('Reset') }}
                    </x-ui.button>
                </div>

                <div x-show="flash" x-cloak class="text-sm" :class="flash?.type === 'success' ? 'text-emerald-600' : 'text-ink-muted'">
                    <span x-text="flash?.message"></span>
                </div>

                <p x-show="guest" class="text-sm text-ink-muted">
                    {{ __('You can run any timer as a guest. Sign in to save sessions to your history.') }}
                    <a href="{{ route('login') }}" class="font-medium text-accent hover:underline">{{ __('Sign in') }}</a>
                </p>
            </div>

            <x-ui.card :title="__('Session label')" :description="__('Optional. Give this session a name before you finish it.')" x-show="!guest" x-cloak>
                <x-ui.input type="text" maxlength="100" placeholder="{{ __('e.g. Deep work — API design') }}" x-model="label" />
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
