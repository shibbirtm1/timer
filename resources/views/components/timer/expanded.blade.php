@props(['mode', 'title', 'gradient'])

<div
    x-show="expanded === '{{ $mode }}'"
    x-cloak
    x-transition.opacity.duration.200ms
    class="fixed inset-0 z-50 flex flex-col bg-surface/95 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-label="{{ $title }} timer"
    @keydown.escape.window="collapse()"
>
    <div class="pointer-events-none absolute inset-x-0 top-0 h-72 bg-radial from-accent/20 via-accent/5 to-transparent blur-2xl" aria-hidden="true"></div>

    <div class="relative flex items-center justify-between px-5 py-4 sm:px-8">
        <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-linear-to-br {{ $gradient }} text-white shadow-sm">
                {{ $icon }}
            </span>
            <h2 class="text-lg font-semibold text-ink">{{ $title }}</h2>
            <span
                class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                :class="isRunning('{{ $mode }}')
                    ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300'
                    : 'bg-surface-sunken text-ink-muted'"
            >
                <span class="h-1.5 w-1.5 rounded-full" :class="isRunning('{{ $mode }}') ? 'bg-emerald-500' : 'bg-ink-muted/50'"></span>
                <span x-text="isRunning('{{ $mode }}') ? '{{ __('Running') }}' : '{{ __('Idle') }}'"></span>
            </span>
        </div>

        <button
            type="button"
            @click="collapse()"
            class="grid h-10 w-10 place-items-center rounded-full border border-line bg-surface-raised text-ink-muted transition hover:text-ink hover:shadow-sm"
            aria-label="{{ __('Close') }}"
            title="{{ __('Close') }}"
        >
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                <path d="M6 6l12 12M18 6L6 18" />
            </svg>
        </button>
    </div>

    <div class="relative flex flex-1 flex-col items-center justify-center gap-8 px-5 pb-10 text-center">
        <div class="numeric flex items-end justify-center gap-3 leading-none text-ink">
            <span class="sr-only" x-text="displayTime('{{ $mode }}')"></span>

            <span class="flex items-end text-[22vw] sm:text-[12rem] lg:text-[15rem]" aria-hidden="true">
                <template x-for="(char, index) in displayChars('{{ $mode }}')" :key="index">
                    <span
                        class="inline-block text-center"
                        :class="char === ':' ? 'w-[0.28em]' : 'w-[0.56em]'"
                        x-text="char"
                    ></span>
                </template>
            </span>

            <span
                class="mb-4 flex items-end text-4xl font-medium text-ink-muted sm:mb-8 sm:text-6xl"
                x-show="millisChars('{{ $mode }}').length > 0"
                x-cloak
                aria-hidden="true"
            >
                <span class="text-ink-muted/50">.</span>
                <template x-for="(char, index) in millisChars('{{ $mode }}')" :key="`ms-${index}`">
                    <span class="inline-block w-[0.62em] text-center" x-text="char"></span>
                </template>
            </span>
        </div>

        <div class="h-2 w-full max-w-2xl overflow-hidden rounded-full bg-surface-sunken">
            <div class="h-full rounded-full bg-linear-to-r {{ $gradient }} transition-[width] duration-150" :style="`width: ${progress('{{ $mode }}') * 100}%`"></div>
        </div>

        <div class="flex flex-wrap items-center justify-center gap-3">
            <x-ui.button size="lg" @click="toggle('{{ $mode }}')">
                <span x-text="isRunning('{{ $mode }}') ? '{{ __('Pause') }}' : '{{ __('Start') }}'"></span>
            </x-ui.button>

            <x-ui.button size="lg" variant="secondary" @click="finish('{{ $mode }}')" x-bind:disabled="elapsedMs('{{ $mode }}') < 1000">
                {{ __('Finish') }}
            </x-ui.button>

            <x-ui.button size="lg" variant="ghost" @click="reset('{{ $mode }}')" x-bind:disabled="elapsedMs('{{ $mode }}') === 0">
                {{ __('Reset') }}
            </x-ui.button>
        </div>

        <div x-show="messages.{{ $mode }}" x-cloak class="text-sm">
            <span
                :class="messages.{{ $mode }}?.type === 'success' ? 'text-emerald-600 dark:text-emerald-300' : 'text-ink-muted'"
                x-text="messages.{{ $mode }}?.text"
            ></span>
        </div>

        {{ $slot }}
    </div>
</div>
