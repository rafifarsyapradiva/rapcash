<nav x-data="{ open: false }" class="sticky top-0 z-30 px-4 pt-4 sm:px-6 lg:px-8">
    <div :class="open ? 'rounded-3xl sm:rounded-full' : 'rounded-full'" class="glass-surface mx-auto max-w-6xl px-4 transition-all sm:px-5">
        <div class="flex h-14 justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500">
                    <x-application-logo class="h-9 w-9 rounded-xl shadow-emerald-soft" />
                    <span class="font-display text-lg font-bold tracking-tight text-emerald-950 dark:text-emerald-50">
                        RapCash
                    </span>
                </a>

                <div class="hidden items-center gap-1.5 sm:flex">
                    <a
                        href="{{ route('dashboard') }}"
                        class="rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-emerald-500/15 text-emerald-800 dark:text-emerald-200' : 'text-emerald-900/75 hover:bg-emerald-950/5 dark:text-emerald-100/75 dark:hover:bg-white/5' }}"
                    >
                        Dashboard
                    </a>
                    <a
                        href="{{ route('profile.edit') }}"
                        class="rounded-full px-3.5 py-1.5 text-sm font-medium transition {{ request()->routeIs('profile.edit') ? 'bg-emerald-500/15 text-emerald-800 dark:text-emerald-200' : 'text-emerald-900/75 hover:bg-emerald-950/5 dark:text-emerald-100/75 dark:hover:bg-white/5' }}"
                    >
                        Profil
                    </a>
                </div>
            </div>

            <div class="hidden items-center gap-2.5 sm:flex">
                <button
                    type="button"
                    @click="$store.theme.toggle()"
                    :aria-label="$store.theme.dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                    class="glass-pill inline-flex h-9 w-9 items-center justify-center rounded-full text-emerald-900 transition hover:-translate-y-0.5 hover:border-emerald-500/35 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
                >
                    <svg x-show="!$store.theme.dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                    </svg>
                    <svg x-cloak x-show="$store.theme.dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
                    </svg>
                </button>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button type="button" class="glass-pill inline-flex items-center gap-2 rounded-full py-1 pl-1.5 pr-3 text-sm font-medium text-emerald-950 transition hover:-translate-y-0.5 hover:border-emerald-500/35 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-50">
                            @if (Auth::user()->avatarUrl())
                                <img src="{{ Auth::user()->avatarUrl() }}" alt="{{ Auth::user()->name }}" class="h-7 w-7 rounded-full object-cover" />
                            @else
                                <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-xs font-bold text-white">
                                    {{ Auth::user()->initials() }}
                                </span>
                            @endif
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="h-4 w-4 text-emerald-900/60 dark:text-emerald-200/70" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Pengaturan Profil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Keluar
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="flex items-center gap-2 sm:hidden">
                <button
                    type="button"
                    @click="$store.theme.toggle()"
                    :aria-label="$store.theme.dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                    class="glass-pill inline-flex h-10 w-10 items-center justify-center rounded-xl text-emerald-900 dark:text-emerald-100"
                >
                    <svg x-show="!$store.theme.dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                    </svg>
                    <svg x-cloak x-show="$store.theme.dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <circle cx="12" cy="12" r="4" />
                        <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
                    </svg>
                </button>

                <button
                    type="button"
                    @click="open = ! open"
                    aria-label="Toggle menu navigasi"
                    class="glass-pill inline-flex h-10 w-10 items-center justify-center rounded-xl text-emerald-900 dark:text-emerald-100"
                >
                    <svg class="h-5 w-5" stroke="currentColor" fill="none" viewBox="0 0 24 24" aria-hidden="true">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <div x-cloak x-show="open" class="border-t border-emerald-900/10 pb-4 pt-3 sm:hidden dark:border-white/10">
            <div class="space-y-1">
                <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-emerald-950 hover:bg-emerald-500/10 dark:text-emerald-50">
                    Dashboard
                </a>
                <a href="{{ route('profile.edit') }}" class="block rounded-xl px-3 py-2 text-sm font-medium text-emerald-950 hover:bg-emerald-500/10 dark:text-emerald-50">
                    Pengaturan Profil
                </a>
            </div>

            <div class="mt-3 border-t border-emerald-900/10 pt-3 dark:border-white/10">
                <div class="flex items-center gap-3 px-3">
                    @if (Auth::user()->avatarUrl())
                        <img src="{{ Auth::user()->avatarUrl() }}" alt="{{ Auth::user()->name }}" class="h-9 w-9 rounded-xl object-cover" />
                    @else
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-500 text-xs font-bold text-white">
                            {{ Auth::user()->initials() }}
                        </span>
                    @endif
                    <div>
                        <div class="text-sm font-semibold text-emerald-950 dark:text-emerald-50">{{ Auth::user()->name }}</div>
                        <div class="text-xs text-emerald-900/65 dark:text-emerald-200/70">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="block w-full rounded-xl px-3 py-2 text-left text-sm font-medium text-rose-600 hover:bg-rose-500/10 dark:text-rose-400">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>
