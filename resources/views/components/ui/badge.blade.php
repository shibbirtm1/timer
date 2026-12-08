@props(['variant' => 'neutral'])

@php
    $variants = [
        'neutral' => 'bg-surface-sunken text-ink-muted',
        'accent' => 'bg-accent-soft text-accent',
        'success' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-3 py-1 text-xs font-medium '.$variants[$variant]]) }}>
    {{ $slot }}
</span>
