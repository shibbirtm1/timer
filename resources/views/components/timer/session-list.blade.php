@props(['sessions'])

<div {{ $attributes->merge(['class' => 'rounded-[var(--radius-card)] border border-line bg-surface-raised shadow-sm']) }}>
    @if ($sessions->isEmpty())
        <div class="p-10 text-center">
            <p class="text-ink-muted">{{ __('No sessions yet. Finish a timer to see it here.') }}</p>
        </div>
    @else
        <ul role="list" class="divide-y divide-line">
            @foreach ($sessions as $session)
                <li class="flex items-center justify-between gap-4 p-4 sm:p-5">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <x-ui.badge :variant="$session->mode->isCountdown() ? 'accent' : 'neutral'">
                                {{ $session->mode->label() }}
                            </x-ui.badge>
                            @if ($session->label)
                                <span class="truncate text-sm font-medium text-ink">{{ $session->label }}</span>
                            @endif
                        </div>
                        <p class="mt-1 text-xs text-ink-muted">
                            {{ $session->started_at->format('M j, Y · H:i') }}
                        </p>
                    </div>

                    <div class="flex items-center gap-4">
                        <span class="numeric text-lg font-semibold text-ink">
                            {{ sprintf('%02d:%02d:%02d', intdiv($session->duration_seconds, 3600), intdiv($session->duration_seconds % 3600, 60), $session->duration_seconds % 60) }}
                        </span>

                        <form method="POST" action="{{ route('sessions.destroy', $session) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm text-ink-muted transition hover:text-red-600">
                                {{ __('Delete') }}
                            </button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>

        @if ($sessions->hasPages())
            <div class="border-t border-line p-4">
                {{ $sessions->links() }}
            </div>
        @endif
    @endif
</div>
