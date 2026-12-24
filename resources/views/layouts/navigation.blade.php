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

<!-- Tablet Icon-Rail (md:) & Desktop Full Sidebar (lg:) -->
<aside class="glass-sidebar hidden md:fixed md:inset-y-0 md:left-0 md:z-30 md:flex md:w-20 md:flex-col md:justify-between md:px-2.5 md:py-5 lg:w-72 lg:px-4">
    <div class="min-w-0">
        <div class="flex flex-col items-center gap-3 lg:flex-row lg:items-center lg:justify-between lg:px-2">
            <a href="{{ route('dashboard') }}" class="flex min-h-11 items-center gap-3 rounded-2xl py-1 lg:pr-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500" title="RapCash">
                <x-application-logo class="h-9 w-9 shrink-0 rounded-xl shadow-emerald-soft" />
                <span class="hidden font-display text-lg font-bold text-emerald-950 lg:inline dark:text-emerald-50">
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
                class="glass-pill inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-emerald-900 transition-[border-color,transform] duration-150 hover:-translate-y-0.5 hover:border-emerald-500/35 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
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

        <div class="mt-5 px-0.5 lg:px-1">
            <button
                type="button"
                x-data
                @click="$dispatch('open-modal', 'quick-add-transaction')"
                aria-label="Catat Transaksi"
                title="Catat Transaksi"
                class="btn-glass-primary inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full px-2 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 active:translate-y-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 lg:px-4 dark:focus-visible:ring-offset-emerald-950"
            >
                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                <span class="hidden lg:inline">Catat Transaksi</span>
            </button>
        </div>

        <nav aria-label="Navigasi sidebar" class="mt-6 space-y-1.5 lg:space-y-1">
            @foreach ($navItems as $item)
                @php
                    $available = Route::has($item['route']);
                    $active = $available && request()->routeIs($item['pattern']);
                @endphp

                @if ($available)
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($active) aria-current="page" @endif
                        title="{{ $item['label'] }}"
                        class="flex min-h-11 min-w-0 flex-col items-center justify-center gap-1 rounded-2xl px-1.5 py-2 text-[10px] font-medium transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 lg:flex-row lg:justify-start lg:gap-3 lg:px-3.5 lg:py-2.5 lg:text-sm {{ $active ? 'bg-emerald-500/15 font-semibold text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-200' : 'text-emerald-950/75 hover:bg-emerald-950/5 hover:text-emerald-950 dark:text-emerald-100/75 dark:hover:bg-white/5 dark:hover:text-emerald-50' }}"
                    >
                        <x-nav-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
                        <span class="max-w-full truncate">{{ $item['label'] }}</span>
                    </a>
                @else
                    <button
                        type="button"
                        x-data
                        @click="$store.toast.info('Menu {{ $item['label'] }} belum tersedia.', 'Informasi')"
                        title="{{ $item['label'] }}"
                        class="flex min-h-11 w-full min-w-0 flex-col items-center justify-center gap-1 rounded-2xl px-1.5 py-2 text-center text-[10px] font-medium text-emerald-950/55 transition hover:bg-emerald-950/[0.04] hover:text-emerald-950/80 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 lg:flex-row lg:justify-between lg:px-3.5 lg:py-2.5 lg:text-left lg:text-sm dark:text-emerald-100/50 dark:hover:bg-white/[0.04] dark:hover:text-emerald-100/80"
                    >
                        <span class="flex min-w-0 flex-col items-center gap-1 lg:flex-row lg:gap-3">
                            <x-nav-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
                            <span class="max-w-full truncate">{{ $item['label'] }}</span>
                        </span>
                        <span class="hidden rounded-full bg-emerald-950/[0.06] px-2 py-0.5 text-[11px] font-medium text-emerald-900/65 lg:inline-flex dark:bg-white/[0.08] dark:text-emerald-200/70">
                            Segera
                        </span>
                    </button>
                @endif
            @endforeach
        </nav>
    </div>

    <div class="rounded-2xl border border-emerald-950/10 bg-white/70 p-2 lg:p-3 dark:border-white/10 dark:bg-emerald-950/45">
        <div class="flex flex-col items-center gap-2 lg:flex-row lg:gap-3">
            @if (Auth::user()->avatarUrl())
                <img src="{{ Auth::user()->avatarUrl() }}" alt="{{ Auth::user()->name }}" class="aspect-square h-10 w-10 shrink-0 rounded-xl object-cover" />
            @else
                <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-500 text-xs font-bold text-white">
                    {{ Auth::user()->initials() }}
                </span>
            @endif

            <div class="hidden min-w-0 flex-1 lg:block">
                <p class="truncate text-sm font-semibold text-emerald-950 dark:text-emerald-50">
                    {{ Auth::user()->name }}
                </p>
                <p class="truncate font-mono text-xs text-emerald-900/65 dark:text-emerald-200/70">
                    {{ Auth::user()->currency ?? 'IDR' }}
                </p>
            </div>
        </div>

        <div class="mt-2 flex items-center justify-center border-t border-emerald-950/10 pt-2 lg:mt-3 lg:gap-2 lg:pt-2.5 dark:border-white/10">
            <a
                href="{{ route('profile.edit') }}"
                class="hidden min-h-11 flex-1 items-center justify-center rounded-xl px-2.5 py-1.5 text-center text-xs font-medium text-emerald-900/80 transition hover:bg-emerald-950/5 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 lg:inline-flex dark:text-emerald-100/80 dark:hover:bg-white/5 dark:hover:text-emerald-50"
            >
                Pengaturan
            </a>

            <form method="POST" action="{{ route('logout') }}" class="flex w-full justify-center lg:flex-1">
                @csrf
                <button
                    type="submit"
                    title="Keluar"
                    aria-label="Keluar"
                    class="inline-flex min-h-11 w-full items-center justify-center rounded-xl px-2 py-1.5 text-center text-xs font-medium text-rose-600 transition hover:bg-rose-500/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 dark:text-rose-400"
                >
                    <svg class="h-4 w-4 lg:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3-3l-3-3m3 3l-3 3m3-3H9" />
                    </svg>
                    <span class="hidden lg:inline">Keluar</span>
                </button>
            </form>
        </div>
    </div>
</aside>

<!-- Mobile Compact Floating Header -->
<header class="sticky top-0 z-30 px-4 pt-3 md:hidden">
    <div class="glass-surface mx-auto flex max-w-2xl items-center justify-between gap-2 rounded-full px-3 py-1.5">
        <a href="{{ route('dashboard') }}" class="flex min-h-11 min-w-0 items-center gap-2.5 rounded-full pr-2 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500">
            <x-application-logo class="h-8 w-8 shrink-0 rounded-xl shadow-emerald-soft" />
            <span class="truncate font-display text-base font-bold text-emerald-950 dark:text-emerald-50">
                RapCash
            </span>
        </a>

        <div class="flex shrink-0 items-center gap-1.5">
            <button
                type="button"
                x-data
                @click="$store.theme.toggle()"
                :aria-pressed="$store.theme.dark.toString()"
                :aria-label="$store.theme.dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                :title="$store.theme.dark ? 'Mode Terang' : 'Mode Gelap'"
                class="glass-pill inline-flex h-11 w-11 items-center justify-center rounded-full text-emerald-900 transition-[border-color,transform] duration-150 hover:border-emerald-500/35 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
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
                        class="glass-pill inline-flex min-h-11 items-center gap-1.5 rounded-full pl-1.5 pr-3 text-xs font-semibold text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-50"
                    >
                        @if (Auth::user()->avatarUrl())
                            <img src="{{ Auth::user()->avatarUrl() }}" alt="{{ Auth::user()->name }}" class="aspect-square h-8 w-8 rounded-full object-cover" />
                        @else
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-emerald-500 text-[11px] font-bold text-white">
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
<nav aria-label="Navigasi bawah" class="fixed inset-x-2 bottom-0 z-40 pb-[calc(0.75rem+env(safe-area-inset-bottom))] sm:inset-x-6 md:hidden">
    <div class="glass-dock mx-auto grid max-w-md grid-cols-5 items-center gap-0.5 rounded-full px-1.5 py-1.5 sm:gap-1 sm:px-2">
        @foreach ($mobileDockItems as $item)
            @php
                $available = Route::has($item['route']);
                $active = $available && request()->routeIs($item['pattern']);
            @endphp

            @if ($available)
                <a
                    href="{{ route($item['route']) }}"
                    @if ($active) aria-current="page" @endif
                    class="flex min-h-11 min-w-0 flex-col items-center justify-center gap-0.5 rounded-full px-0.5 py-1 text-[10px] leading-tight tracking-[-0.01em] transition-[color,background-color,transform] duration-150 active:scale-[0.97] focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:px-1 sm:text-[11px] {{ $active ? 'bg-emerald-500/15 font-semibold text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-200' : 'font-medium text-emerald-950/75 hover:text-emerald-950 dark:text-emerald-100/75 dark:hover:text-emerald-50' }}"
                >
                    <x-nav-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
                    <span class="max-w-full truncate">{{ $item['label'] }}</span>
                </a>
            @else
                <button
                    type="button"
                    x-data
                    @click="$store.toast.info('Menu {{ $item['label'] }} akan aktif setelah modul terkait dibuat.', 'Segera Hadir')"
                    class="flex min-h-11 min-w-0 flex-col items-center justify-center gap-0.5 rounded-full px-0.5 py-1 text-[10px] font-medium leading-tight tracking-[-0.01em] text-emerald-950/50 transition hover:bg-emerald-950/[0.04] hover:text-emerald-950/80 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:px-1 sm:text-[11px] dark:text-emerald-100/50 dark:hover:bg-white/[0.04] dark:hover:text-emerald-100/80"
                >
                    <x-nav-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
                    <span class="max-w-full truncate">{{ $item['label'] }}</span>
                </button>
            @endif
        @endforeach
    </div>
</nav>
