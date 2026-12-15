<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="glass-canvas">
            <div class="relative z-10 flex min-h-screen flex-col items-center justify-center px-4 py-12">
                <a href="/" class="mb-8 inline-flex items-center gap-3">
                    <x-application-logo class="h-12 w-12 drop-shadow-md" />
                    <span class="bg-gradient-to-r from-indigo-600 via-violet-600 to-fuchsia-500 bg-clip-text text-2xl font-extrabold tracking-tight text-transparent">
                        {{ config('app.name', 'Absensi') }}
                    </span>
                </a>

                <div class="w-full max-w-md glass-card p-8 sm:p-10">
                    {{ $slot }}
                </div>

                <p class="mt-8 text-center text-sm text-gray-400">
                    &copy; {{ date('Y') }} {{ config('app.name', 'Absensi Online') }} · Dibuat dengan 💜
                </p>
            </div>
        </div>
    </body>
</html>