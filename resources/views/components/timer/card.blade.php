@props(['mode', 'title', 'accent', 'active' => false])

@php
    $accents = [
        'focus' => 'from-accent to-violet-500',
        'countdown' => 'from-sky-400 to-blue-500',
        'stopwatch' => 'from-emerald-400 to-teal-500',
    ];
    $gradient = $accents[$mode] ?? $accents['focus'];
@endphp

<section
    :class="isRunning('{{ $mode }}') && 'ring-2 ring-accent/30'"
    {{ $attributes->merge(['class' => 'flex flex-col gap-4 rounded-[var(--radius-card)] border border-line bg-surface-raised p-5 shadow-sm']) }}
>
    <header class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2.5">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-linear-to-br {{ $gradient }} text-white shadow-sm">
                {{ $icon }}
            </span>
            <h2 class="text-base font-semibold text-ink">{{ $title }}</h2>
        </div>

        <div class="flex items-center gap-1.5">
            <span
                class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                :class="isRunning('{{ $mode }}')
                    ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300'
                    : 'bg-surface-sunken text-ink-muted'"
            >
                <span class="h-1.5 w-1.5 rounded-full" :class="isRunning('{{ $mode }}') ? 'bg-emerald-500' : 'bg-ink-muted/50'"></span>
                <span x-text="isRunning('{{ $mode }}') ? '{{ __('Running') }}' : '{{ __('Idle') }}'"></span>
            </span>

            <button
                type="button"
                @click="expand('{{ $mode }}')"
                class="grid h-8 w-8 place-items-center rounded-lg border border-line bg-surface-raised text-ink-muted transition hover:-translate-y-0.5 hover:border-accent/50 hover:text-accent hover:shadow-sm"
                :aria-label="{{ __('Expand :title timer', ['title' => $title]) }}"
                title="{{ __('Expand') }}"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 4H5a1 1 0 0 0-1 1v4M15 4h4a1 1 0 0 1 1 1v4M9 20H5a1 1 0 0 1-1-1v-4M15 20h4a1 1 0 0 0 1-1v-4" />
                </svg>
            </button>
        </div>
    </header>

    <div class="numeric flex items-end justify-center gap-1.5 leading-none text-ink" role="timer" aria-live="polite">
        <span class="sr-only" x-text="displayTime('{{ $mode }}')"></span>

        <span class="flex items-end text-5xl sm:text-6xl" aria-hidden="true">
            <template x-for="(char, index) in displayChars('{{ $mode }}')" :key="index">
                <span
                    class="inline-block text-center"
                    :class="char === ':' ? 'w-[0.3em]' : 'w-[0.58em]'"
                    x-text="char"
                ></span>
            </template>
        </span>

        <span
            class="mb-0.5 flex items-end text-xl font-medium text-ink-muted sm:text-2xl"
            x-show="millisChars('{{ $mode }}').length > 0"
            x-cloak
            aria-hidden="true"
        >
            <span class="text-ink-muted/50">.</span>
            <template x-for="(char, index) in millisChars('{{ $mode }}')" :key="`ms-${index}`">
                <span class="inline-block w-[0.6em] text-center" x-text="char"></span>
            </template>
        </span>
    </div>

    <div class="h-1 w-full overflow-hidden rounded-full bg-surface-sunken">
        <div class="h-full rounded-full bg-linear-to-r {{ $gradient }} transition-[width] duration-150" :style="`width: ${progress('{{ $mode }}') * 100}%`"></div>
    </div>

    {{ $slot }}

    <div class="flex flex-wrap items-center justify-center gap-2">
        <x-ui.button size="sm" @click="toggle('{{ $mode }}')">
            <span x-text="isRunning('{{ $mode }}') ? '{{ __('Pause') }}' : '{{ __('Start') }}'"></span>
        </x-ui.button>

        <x-ui.button size="sm" variant="secondary" @click="finish('{{ $mode }}')" x-bind:disabled="elapsedMs('{{ $mode }}') < 1000">
            {{ __('Finish') }}
        </x-ui.button>

        <x-ui.button size="sm" variant="ghost" @click="reset('{{ $mode }}')" x-bind:disabled="elapsedMs('{{ $mode }}') === 0">
            {{ __('Reset') }}
        </x-ui.button>
    </div>

    <div x-show="messages.{{ $mode }}" x-cloak class="text-center text-xs">
        <span
            :class="messages.{{ $mode }}?.type === 'success' ? 'text-emerald-600 dark:text-emerald-300' : 'text-ink-muted'"
            x-text="messages.{{ $mode }}?.text"
        ></span>
    </div>

    <div x-show="!guest" x-cloak>
        <x-ui.input
            type="text"
            maxlength="100"
            placeholder="{{ __('Session label (optional)') }}"
            x-model="timers.{{ $mode }}.label"
            @change="persistState()"
            class="text-sm"
        />
    </div>
</section>
