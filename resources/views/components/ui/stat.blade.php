@props(['label', 'value', 'format' => 'duration'])

@php
    if ($format === 'duration') {
        $seconds = (int) $value;
        $display = sprintf('%02d:%02d:%02d', intdiv($seconds, 3600), intdiv($seconds % 3600, 60), $seconds % 60);
    } else {
        $display = (string) $value;
    }
@endphp

<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-[var(--radius-card)] border border-line bg-surface-raised p-5 shadow-sm']) }}>
    <div class="pointer-events-none absolute inset-x-0 top-0 h-px bg-linear-to-r from-accent/70 via-violet-400/50 to-transparent"></div>
    <p class="text-sm text-ink-muted">{{ $label }}</p>
    <p class="numeric mt-2 text-3xl font-semibold text-ink">{{ $display }}</p>
</div>
