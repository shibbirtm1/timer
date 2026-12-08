@props([
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
    'href' => null,
])

@php
    $variants = [
        'primary' => 'bg-linear-to-br from-accent to-violet-500 text-white shadow-sm hover:from-accent-hover hover:to-violet-600',
        'secondary' => 'border border-line bg-surface-raised text-ink hover:bg-surface-sunken',
        'ghost' => 'text-ink-muted hover:bg-surface-sunken hover:text-ink',
        'danger' => 'bg-red-600 text-white hover:bg-red-500',
    ];

    $sizes = [
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-4 py-2 text-sm',
        'lg' => 'px-6 py-3 text-base',
    ];

    $classes = 'inline-flex items-center justify-center gap-2 rounded-full font-medium transition disabled:cursor-not-allowed disabled:opacity-50 '.$variants[$variant].' '.$sizes[$size];
    $tag = $href ? 'a' : 'button';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @else type="{{ $type }}" @endif {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</{{ $tag }}>
