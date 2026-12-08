@props([])

<div role="tablist" aria-label="Timer mode" {{ $attributes->merge(['class' => 'inline-flex rounded-full border border-line bg-surface-sunken p-1']) }}>
    <template x-for="option in modes" :key="option.value">
        <button
            type="button"
            role="tab"
            :aria-selected="mode === option.value"
            @click="selectMode(option.value)"
            :class="mode === option.value ? 'bg-surface-raised text-ink shadow-sm' : 'text-ink-muted hover:text-ink'"
            class="rounded-full px-4 py-1.5 text-sm font-medium transition"
            x-text="option.label"
        ></button>
    </template>
</div>
