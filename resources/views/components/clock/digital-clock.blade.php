<div
    x-data="digitalClock"
    x-init="init()"
    role="timer"
    aria-live="off"
    {{ $attributes->merge(['class' => 'numeric flex items-baseline justify-center gap-2 leading-none text-ink']) }}
>
    <span class="text-7xl sm:text-8xl" x-text="time">--:--:--</span>
    <span class="text-3xl font-medium text-ink-muted sm:text-4xl" x-text="period"></span>
</div>
