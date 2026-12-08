@props(['href' => null, 'label'])

<a href="{{ $href }}" class="group relative inline-flex items-center gap-3 overflow-hidden rounded-xl border border-line bg-surface-raised px-5 py-3 text-ink shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-accent/50 hover:shadow-md">
    <span class="relative flex h-2 w-2 shrink-0" aria-hidden="true">
        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-accent/70"></span>
        <span class="relative inline-flex h-2 w-2 rounded-full bg-accent"></span>
    </span>

    <span class="uppercase tracking-[0.18em] text-sm font-medium">{{ $label }}</span>

    <span class="h-6 w-px bg-line" aria-hidden="true"></span>

    <span class="numeric text-sm tabular-nums text-ink-muted" aria-hidden="true">00:00</span>

    <span class="absolute inset-x-0 bottom-0 h-px bg-linear-to-r from-transparent via-accent/60 to-transparent opacity-0 transition duration-300 group-hover:opacity-100" aria-hidden="true"></span>
</a>
