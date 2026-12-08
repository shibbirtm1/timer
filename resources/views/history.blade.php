@php
    $message = match (session('status')) {
        'session-saved' => 'Session saved to your history.',
        'session-deleted' => 'Session deleted.',
        default => null,
    };
@endphp

<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold leading-tight text-ink">{{ __('History') }}</h1>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        @if ($message)
            <x-ui.badge variant="success">{{ $message }}</x-ui.badge>
        @endif

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-ui.stat label="Focus today" :value="$focusTodaySeconds" format="duration" />
            <x-ui.stat label="Focus this week" :value="$focusWeekSeconds" format="duration" />
            <x-ui.stat label="Sessions this week" :value="$sessionsThisWeek" format="number" />
            <x-ui.stat label="Longest session" :value="$longestSessionSeconds" format="duration" />
        </div>

        <x-timer.session-list :sessions="$sessions" />
    </div>
</x-app-layout>
