@props(['href' => null, 'label' => null])

<a href="{{ $href }}" class="group relative grid h-44 w-44 place-items-center rounded-full focus-visible:outline-offset-8">
    <span class="timer-ticks animate-bezel absolute inset-0 rounded-full text-line transition-colors duration-300 group-hover:text-accent/60" aria-hidden="true"></span>

    <span class="absolute inset-[13px] rounded-full border border-line bg-surface-raised shadow-md transition duration-300 group-hover:border-accent/40 group-hover:shadow-xl" aria-hidden="true"></span>

    <span class="absolute inset-[26px] rounded-full bg-linear-to-br from-accent to-violet-500 text-white shadow-inner transition duration-300 group-hover:scale-[1.04]" aria-hidden="true"></span>

    <svg class="relative h-10 w-10 text-white transition duration-300 group-hover:scale-110" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="M8 5.14v13.72a1 1 0 0 0 1.5.86l11-6.86a1 1 0 0 0 0-1.72L9.5 4.28A1 1 0 0 0 8 5.14Z" />
    </svg>

    <span class="sr-only">{{ $label ?? __('Start a timer') }}</span>
</a>
