@props(['active'])

@php
$classes = ($active ?? false)
            ? 'text-sm font-medium text-ink'
            : 'text-sm font-medium text-ink-muted transition hover:text-ink';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
