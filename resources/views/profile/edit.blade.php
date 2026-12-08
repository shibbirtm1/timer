<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-semibold leading-tight text-ink">{{ __('Profile') }}</h1>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-10 sm:px-6 lg:px-8">
        <div class="rounded-[var(--radius-card)] border border-line bg-surface-raised p-6 shadow-sm sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="rounded-[var(--radius-card)] border border-line bg-surface-raised p-6 shadow-sm sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="rounded-[var(--radius-card)] border border-line bg-surface-raised p-6 shadow-sm sm:p-8">
            <div class="max-w-xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
