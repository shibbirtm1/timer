@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block w-full rounded-xl border border-line bg-surface-raised px-3 py-2 text-ink placeholder:text-ink-muted/70 focus:border-accent focus:outline-none']) }}>
