@php
    $navItems = [
        [
            'key' => 'dashboard',
            'label' => 'Beranda',
            'route' => 'dashboard',
            'pattern' => 'dashboard',
            'icon' => 'home',
            'mobileDock' => true,
        ],
        [
            'key' => 'transactions',
            'label' => 'Transaksi',
            'route' => 'transactions.index',
            'pattern' => 'transactions.*',
            'icon' => 'transactions',
            'mobileDock' => true,
        ],
        [
            'key' => 'wallets',
            'label' => 'Dompet',
            'route' => 'wallets.index',
            'pattern' => 'wallets.*',
            'icon' => 'wallets',
            'mobileDock' => true,
        ],
        [
            'key' => 'categories',
            'label' => 'Kategori',
            'route' => 'categories.index',
            'pattern' => 'categories.*',
            'icon' => 'categories',
            'mobileDock' => false,
        ],
        [
            'key' => 'budgets',
            'label' => 'Anggaran',
            'route' => 'budgets.index',
            'pattern' => 'budgets.*',
            'icon' => 'budgets',
            'mobileDock' => true,
        ],
        [
            'key' => 'profile',
            'label' => 'Profil',
            'route' => 'profile.edit',
            'pattern' => 'profile.*',
            'icon' => 'profile',
            'mobileDock' => true,
        ],
    ];

    $mobileDockItems = array_values(array_filter($navItems, fn ($item) => $item['mobileDock']));
@endphp

<!-- Desktop Clean Minimalist Sidebar -->
<aside class="glass-sidebar hidden lg:fixed lg:inset-y-0 lg:left-0 lg:z-30 lg:flex lg:w-72 lg:flex-col lg:justify-between lg:px-4 lg:py-5">
    <div>
        <div class="flex items-center justify-between px-2">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-2xl py-1 pr-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500">
                <x-application-logo class="h-9 w-9 shrink-0 rounded-xl shadow-emerald-soft" />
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
                class="glass-pill inline-flex h-9 w-9 items-center justify-center rounded-full text-emerald-900 transition-[border-color,transform] duration-150 hover:-translate-y-0.5 hover:border-emerald-500/35 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
            >
                <svg x-show="!$store.theme.dark" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                </svg>
                <svg x-cloak x-show="$store.theme.dark" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" />
                    <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
                </svg>
            </button>
        </div>

        <div class="mt-5 px-1">
            <button
                type="button"
                x-data
                @click="$dispatch('open-modal', 'quick-add-transaction')"
                class="btn-glass-primary inline-flex w-full items-center justify-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 active:translate-y-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-emerald-950"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                <span>Catat Transaksi</span>
            </button>
        </div>

        <nav aria-label="Navigasi sidebar" class="mt-6 space-y-1">
            @foreach ($navItems as $item)
                @php
                    $available = Route::has($item['route']);
                    $active = $available && request()->routeIs($item['pattern']);
                @endphp

                @if ($available)
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($active) aria-current="page" @endif
                        class="flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 {{ $active ? 'bg-emerald-500/15 font-semibold text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-200' : 'text-emerald-950/75 hover:bg-emerald-950/5 hover:text-emerald-950 dark:text-emerald-100/75 dark:hover:bg-white/5 dark:hover:text-emerald-50' }}"
                    >
                        <x-nav-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @else
                    <button
                        type="button"
                        x-data
                        @click="$store.toast.info('Menu {{ $item['label'] }} belum tersedia.', 'Informasi')"
                        class="flex w-full items-center justify-between rounded-2xl px-3.5 py-2.5 text-left text-sm font-medium text-emerald-950/55 transition hover:bg-emerald-950/[0.04] hover:text-emerald-950/80 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/50 dark:hover:bg-white/[0.04] dark:hover:text-emerald-100/80"
                    >
                        <span class="flex items-center gap-3">
                            <x-nav-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
                            <span>{{ $item['label'] }}</span>
                        </span>
                        <span class="rounded-full bg-emerald-950/[0.06] px-2 py-0.5 text-[11px] font-medium text-emerald-900/65 dark:bg-white/[0.08] dark:text-emerald-200/70">
                            Segera
                        </span>
                    </button>
                @endif
            @endforeach
        </nav>
    </div>

    <div class="rounded-2xl border border-emerald-950/10 bg-white/70 p-3 dark:border-white/10 dark:bg-emerald-950/45">
        <div class="flex items-center gap-3">
            @if (Auth::user()->avatarUrl())
                <img src="{{ Auth::user()->avatarUrl() }}" alt="{{ Auth::user()->name }}" class="h-10 w-10 shrink-0 rounded-xl object-cover" />
            @else
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-xs font-bold text-white">
                    {{ Auth::user()->initials() }}
                </span>
            @endif

            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold text-emerald-950 dark:text-emerald-50">
                    {{ Auth::user()->name }}
                </p>
                <p class="truncate font-mono text-xs text-emerald-900/65 dark:text-emerald-200/70">
                    {{ Auth::user()->currency ?? 'IDR' }}
                </p>
            </div>
        </div>

        <div class="mt-3 flex items-center gap-2 border-t border-emerald-950/10 pt-2.5 dark:border-white/10">
            <a
                href="{{ route('profile.edit') }}"
                class="flex-1 rounded-xl px-2.5 py-1.5 text-center text-xs font-medium text-emerald-900/80 transition hover:bg-emerald-950/5 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:bg-white/5 dark:hover:text-emerald-50"
            >
                Pengaturan
            </a>

            <form method="POST" action="{{ route('logout') }}" class="flex-1">
                @csrf
                <button
                    type="submit"
                    class="w-full rounded-xl px-2.5 py-1.5 text-center text-xs font-medium text-rose-600 transition hover:bg-rose-500/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 dark:text-rose-400"
                >
                    Keluar
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Mobile Compact Floating Header -->
<header class="sticky top-0 z-30 px-4 pt-3 lg:hidden">
    <div class="glass-surface mx-auto flex max-w-2xl items-center justify-between rounded-full px-3.5 py-2">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-full pr-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500">
            <x-application-logo class="h-8 w-8 shrink-0 rounded-xl shadow-emerald-soft" />
            <span class="font-display text-base font-bold text-emerald-950 dark:text-emerald-50">
                RapCash
            </span>
        </a>

        <div class="flex items-center gap-2">
            <button
                type="button"
                x-data
                @click="$store.theme.toggle()"
                :aria-pressed="$store.theme.dark.toString()"
                :aria-label="$store.theme.dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                :title="$store.theme.dark ? 'Mode Terang' : 'Mode Gelap'"
                class="glass-pill inline-flex h-9 w-9 items-center justify-center rounded-full text-emerald-900 transition-[border-color,transform] duration-150 hover:border-emerald-500/35 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
            >
                <svg x-show="!$store.theme.dark" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                </svg>
                <svg x-cloak x-show="$store.theme.dark" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <circle cx="12" cy="12" r="4" />
                    <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
                </svg>
            </button>

            <x-dropdown align="right" width="48">
                <x-slot name="trigger">
                    <button
                        type="button"
                        aria-label="Menu akun pengguna"
                        class="glass-pill inline-flex h-9 items-center gap-1.5 rounded-full pl-1 pr-2.5 text-xs font-semibold text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-50"
                    >
                        @if (Auth::user()->avatarUrl())
                            <img src="{{ Auth::user()->avatarUrl() }}" alt="{{ Auth::user()->name }}" class="h-7 w-7 rounded-full object-cover" />
                        @else
                            <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-emerald-500 text-[11px] font-bold text-white">
                                {{ Auth::user()->initials() }}
                            </span>
                        @endif
                        <svg class="h-3.5 w-3.5 text-emerald-900/60 dark:text-emerald-200/70" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </x-slot>

                <x-slot name="content">
                    <div class="border-b border-emerald-950/10 px-4 py-2 dark:border-white/10">
                        <p class="truncate text-xs font-semibold text-emerald-950 dark:text-emerald-50">{{ Auth::user()->name }}</p>
                        <p class="truncate text-[11px] text-emerald-900/65 dark:text-emerald-200/70">{{ Auth::user()->email }}</p>
                    </div>

                    @if (Route::has('categories.index'))
                        <x-dropdown-link :href="route('categories.index')">
                            Kategori
                        </x-dropdown-link>
                    @endif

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
    </div>
</header>

<!-- Mobile Floating Liquid Glass Bottom Navigation -->
<nav aria-label="Navigasi bawah" class="fixed inset-x-3 bottom-[calc(0.75rem+env(safe-area-inset-bottom))] z-40 sm:inset-x-6 lg:hidden">
    <div class="glass-dock mx-auto grid max-w-md grid-cols-5 items-center gap-1 rounded-full px-2 py-1.5">
        @foreach ($mobileDockItems as $item)
            @php
                $available = Route::has($item['route']);
                $active = $available && request()->routeIs($item['pattern']);
            @endphp

            @if ($available)
                <a
                    href="{{ route($item['route']) }}"
                    @if ($active) aria-current="page" @endif
                    class="flex min-h-[44px] flex-col items-center justify-center gap-0.5 rounded-full px-1 py-1 text-[11px] transition-[color,background-color,transform] duration-150 active:scale-[0.97] focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 {{ $active ? 'bg-emerald-500/15 font-semibold text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-200' : 'font-medium text-emerald-950/75 hover:text-emerald-950 dark:text-emerald-100/75 dark:hover:text-emerald-50' }}"
                >
                    <x-nav-icon :name="$item['icon']" class="h-5 w-5" />
                    <span class="truncate">{{ $item['label'] }}</span>
                </a>
            @else
                <button
                    type="button"
                    x-data
                    @click="$store.toast.info('Menu {{ $item['label'] }} akan aktif setelah modul terkait dibuat.', 'Segera Hadir')"
                    class="flex min-h-[44px] flex-col items-center justify-center gap-0.5 rounded-full px-1 py-1 text-[11px] font-medium text-emerald-950/50 transition hover:bg-emerald-950/[0.04] hover:text-emerald-950/80 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/50 dark:hover:bg-white/[0.04] dark:hover:text-emerald-100/80"
                >
                    <x-nav-icon :name="$item['icon']" class="h-5 w-5" />
                    <span class="truncate">{{ $item['label'] }}</span>
                </button>
            @endif
        @endforeach
    </div>
</nav>
