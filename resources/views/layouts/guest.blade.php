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
        <div class="mx-auto flex min-h-dvh max-w-6xl flex-col justify-between px-4 py-6 sm:px-6 lg:px-8">
            <header class="flex items-center justify-between gap-3">
                <a href="{{ url('/') }}" class="inline-flex min-h-11 items-center gap-3 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500">
                    <x-application-logo class="h-10 w-10 shrink-0 rounded-xl shadow-emerald-soft" />
                    <span class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                        RapCash
                    </span>
                </a>

                <button
                    type="button"
                    x-data
                    @click="$store.theme.toggle()"
                    :aria-pressed="$store.theme.dark.toString()"
                    :aria-label="$store.theme.dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                    :title="$store.theme.dark ? 'Mode Terang' : 'Mode Gelap'"
                    class="glass-pill inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-emerald-900 transition-[border-color,transform] duration-150 hover:border-emerald-500/40 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
                >
                    <svg x-show="!$store.theme.dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                    </svg>
                    <svg x-cloak x-show="$store.theme.dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
                    </svg>
                </button>
            </header>

            <main class="mx-auto my-8 w-full max-w-md">
                <div class="glass-card rounded-3xl p-6 sm:p-8">
                    {{ $slot }}
                </div>
            </main>

            <footer class="text-center text-xs text-emerald-900/65 dark:text-emerald-200/65">
                &copy; {{ date('Y') }} RapCash
            </footer>
        </div>
    </body>
</html>
