@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-accent bg-surface-sunken px-4 py-2 text-start text-base font-medium text-ink'
            : 'block w-full border-l-4 border-transparent px-4 py-2 text-start text-base font-medium text-ink-muted transition hover:bg-surface-sunken hover:text-ink';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
