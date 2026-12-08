<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center bg-surface px-4 py-10">
            <a href="{{ route('home') }}" class="mb-8 text-2xl font-semibold tracking-tight text-ink">
                {{ config('app.name', 'Timer') }}
            </a>

            <div class="w-full max-w-md rounded-[var(--radius-card)] border border-line bg-surface-raised p-6 shadow-sm sm:p-8">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
