@props(['invalid' => false])

<input {{ $attributes->merge([
    'class' => 'block w-full rounded-xl border bg-surface-raised px-3 py-2 text-ink placeholder:text-ink-muted/70 focus:outline-none '.
        ($invalid ? 'border-red-500 focus:border-red-500' : 'border-line focus:border-accent'),
]) }}>
