<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#F6FAF7">

        <title>{{ $title ?? config('app.name', 'RapCash') }}</title>

        <x-font-assets />
        <x-theme-init />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-canvas min-h-dvh overflow-x-clip">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-emerald-600 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg"
        >
            Langsung ke konten utama
        </a>

        <div class="min-h-dvh">
            @include('layouts.navigation')

            <div class="flex min-h-dvh flex-col md:pl-20 lg:pl-72">
                @isset($header)
                    <header class="mx-auto w-full max-w-6xl px-4 pt-5 sm:px-6 lg:px-8 lg:pt-7">
                        <div class="glass-surface rounded-2xl px-5 py-4 sm:px-6">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <main id="main-content" class="flex-1 pb-28 md:pb-12">
                    {{ $slot }}
                </main>
            </div>
        </div>

        <x-quick-add-fab />
        <x-quick-add-modal />
        <x-toast-container />
    </body>
</html>
