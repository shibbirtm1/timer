<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-full border border-line bg-surface-raised px-4 py-2 text-sm font-medium text-ink transition hover:bg-surface-sunken disabled:opacity-25']) }}>
    {{ $slot }}
</button>
