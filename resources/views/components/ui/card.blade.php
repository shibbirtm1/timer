@props(['title' => null, 'description' => null, 'href' => null])

@php
    $base = 'block rounded-[var(--radius-card)] border border-line bg-surface-raised p-6 shadow-sm';
    $interactive = $href ? 'group transition duration-200 hover:-translate-y-0.5 hover:border-accent/60 hover:shadow-md' : '';
    $tag = $href ? 'a' : 'section';
@endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->merge(['class' => $base.' '.$interactive]) }}>
    @if ($title || isset($actions))
        <div class="mb-4 flex items-start justify-between gap-4">
            <div>
                @if ($title)
                    <h2 class="text-lg font-semibold text-ink">{{ $title }}</h2>
                @endif
                @if ($description)
                    <p class="mt-1 text-sm text-ink-muted">{{ $description }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="shrink-0">{{ $actions }}</div>
            @endisset
        </div>
    @endif

    {{ $slot }}

    @if ($href)
        <span class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-accent">
            {{ __('Open') }}
            <svg class="h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M3 10a.75.75 0 01.75-.75h10.638L10.23 5.29a.75.75 0 111.04-1.08l5.5 5.25a.75.75 0 010 1.08l-5.5 5.25a.75.75 0 11-1.04-1.08l4.158-3.96H3.75A.75.75 0 013 10z" clip-rule="evenodd" />
            </svg>
        </span>
    @endif
</{{ $tag }}>
