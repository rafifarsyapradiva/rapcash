@php
    use App\Support\RapCashCatalog;

    $currency = $user->currency ?? 'IDR';
    $walletsPayload = $wallets->map(fn ($wallet) => [
        'id' => $wallet->id,
        'name' => $wallet->name,
        'type' => $wallet->type->value,
        'typeLabel' => $wallet->type->label(),
        'balance' => (float) $wallet->balance,
        'formattedBalance' => RapCashCatalog::formatMoney($wallet->balance, $currency),
        'icon' => $wallet->icon ?: 'wallet',
        'color' => RapCashCatalog::safeHexColor($wallet->color),
        'transactionsCount' => (int) $wallet->transactions_count + (int) $wallet->incoming_transfers_count,
    ])->values();
@endphp

<x-app-layout title="Dompet & Sumber Dana - RapCash">
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="min-w-0">
                <h1 class="font-display text-xl font-bold leading-[1.18] tracking-tight text-emerald-950 sm:text-2xl dark:text-emerald-50">
                    Dompet &amp; Sumber Dana
                </h1>
                <p class="prose-measure mt-0.5 text-sm text-emerald-900/75 dark:text-emerald-100/75">
                    Kelola saldo tunai, rekening bank, dan e-wallet Anda dalam satu tempat.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if ($wallets->count() >= 2)
                    <button
                        type="button"
                        x-data
                        @click="$dispatch('open-wallet-transfer', { sourceId: {{ $wallets->first()->id }} })"
                        class="glass-pill inline-flex min-h-11 items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-sky-700 transition hover:-translate-y-0.5 hover:border-sky-500/35 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-sky-300"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4" />
                        </svg>
                        <span>Transfer Saldo</span>
                    </button>
                @endif

                <button
                    type="button"
                    x-data
                    @click="$dispatch('open-wallet-create')"
                    class="btn-glass-primary inline-flex min-h-11 items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-emerald-950"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>
                    <span>Tambah Dompet</span>
                </button>
            </div>
        </div>
    </x-slot>

    <div
        x-data="{
            activeType: 'all',
            hideBalances: false,
            typeCounts: {
                all: {{ $wallets->count() }},
                @foreach ($walletTypes as $walletType)
                    '{{ $walletType->value }}': {{ $wallets->where('type', $walletType)->count() }},
                @endforeach
            },
            init() {
                try {
                    this.hideBalances = localStorage.getItem('rapcash-hide-balances') === '1';
                } catch {
                    this.hideBalances = false;
                }
            },
            togglePrivacy() {
                this.hideBalances = !this.hideBalances;
                try {
                    localStorage.setItem('rapcash-hide-balances', this.hideBalances ? '1' : '0');
                } catch {
                    // Ignore storage restriction
                }
            }
        }"
        class="py-6 sm:py-8"
    >
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Hero Combined Balance Card -->
            <section class="glass-card rounded-3xl p-6 sm:p-8" aria-labelledby="total-wallets-balance-heading">
                <div class="flex flex-wrap items-start justify-between gap-6">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2.5">
                            <p id="total-wallets-balance-heading" class="text-sm font-medium text-emerald-900/75 dark:text-emerald-100/75">
                                Total Saldo Gabungan ({{ $wallets->count() }} Dompet)
                            </p>
                            <button
                                type="button"
                                @click="togglePrivacy()"
                                :aria-pressed="hideBalances.toString()"
                                :aria-label="hideBalances ? 'Tampilkan nominal saldo' : 'Sembunyikan nominal saldo'"
                                class="tonal-pill inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-emerald-900/75 hover:border-emerald-500/35 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
                            >
                                <svg x-show="!hideBalances" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12z" />
                                    <circle cx="12" cy="12" r="2.75" />
                                </svg>
                                <svg x-cloak x-show="hideBalances" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58a2.75 2.75 0 003.84 3.84M9.88 5.09A10.45 10.45 0 0112 4.9c6 0 9.75 7.1 9.75 7.1a17.65 17.65 0 01-3.16 4.19M6.23 6.23A17.4 17.4 0 002.25 12s3.75 6.75 9.75 6.75a10.4 10.4 0 004.12-.83" />
                                </svg>
                            </button>
                        </div>

                        <p class="tabular-nums-money mt-2 break-words font-mono text-3xl font-bold tracking-tight text-emerald-950 sm:text-4xl dark:text-emerald-50">
                            <span x-show="!hideBalances">{{ RapCashCatalog::formatMoney($totalBalance, $currency) }}</span>
                            <span x-cloak x-show="hideBalances" aria-hidden="true">{{ $currency }} •••••••</span>
                        </p>
                    </div>

                    <dl class="grid w-full grid-cols-2 gap-4 border-t border-emerald-950/10 pt-4 sm:w-auto sm:grid-cols-4 sm:gap-0 sm:divide-x sm:divide-emerald-950/10 sm:border-t-0 sm:pt-0 dark:border-white/10 sm:dark:divide-white/10">
                        @foreach ($walletTypes as $walletType)
                            @php
                                $typeSum = $wallets->where('type', $walletType)->sum(fn ($item) => (float) $item->balance);
                                $typeCount = $wallets->where('type', $walletType)->count();
                            @endphp
                            <div class="min-w-0 sm:px-4 sm:first:pl-0 sm:last:pr-0">
                                <dt class="text-[11px] font-medium text-emerald-900/75 dark:text-emerald-200/75">
                                    {{ $walletType->label() }} (<span class="tabular-nums-money">{{ $typeCount }}</span>)
                                </dt>
                                <dd class="tabular-nums-money mt-0.5 font-mono text-sm font-bold text-emerald-950 dark:text-emerald-50">
                                    <span x-show="!hideBalances">{{ RapCashCatalog::formatMoney($typeSum, $currency) }}</span>
                                    <span x-cloak x-show="hideBalances">•••••</span>
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </section>

            <!-- Liquid Glass Filter Switcher -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div role="tablist" aria-label="Filter tipe dompet" class="glass-surface inline-flex max-w-full flex-wrap items-center gap-1 rounded-3xl p-1 sm:rounded-full">
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="(activeType === 'all').toString()"
                        @click="activeType = 'all'"
                        :class="activeType === 'all' ? 'bg-emerald-500 text-white shadow-sm' : 'text-emerald-900/80 hover:text-emerald-950 dark:text-emerald-100/80 dark:hover:text-emerald-50'"
                        class="min-h-11 rounded-full px-3.5 py-1.5 text-xs font-semibold transition-[color,background-color,transform] duration-150 active:scale-[0.98] sm:min-h-9 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                    >
                        Semua ({{ $wallets->count() }})
                    </button>

                    @foreach ($walletTypes as $walletType)
                        @php
                            $countByType = $wallets->where('type', $walletType)->count();
                        @endphp
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(activeType === '{{ $walletType->value }}').toString()"
                            @click="activeType = '{{ $walletType->value }}'"
                            :class="activeType === '{{ $walletType->value }}' ? 'bg-emerald-500 text-white shadow-sm' : 'text-emerald-900/80 hover:text-emerald-950 dark:text-emerald-100/80 dark:hover:text-emerald-50'"
                            class="min-h-11 rounded-full px-3.5 py-1.5 text-xs font-semibold transition-[color,background-color,transform] duration-150 active:scale-[0.98] sm:min-h-9 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                        >
                            {{ $walletType->label() }} ({{ $countByType }})
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Wallet Cards Grid -->
            @if ($wallets->isEmpty())
                <div class="glass-card rounded-3xl p-10 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-300">
                        <x-financial-icon name="wallet" class="h-7 w-7" />
                    </div>
                    <h2 class="mt-4 font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                        Belum ada dompet tercatat
                    </h2>
                    <p class="prose-measure mx-auto mt-1 max-w-md text-sm text-emerald-900/70 dark:text-emerald-100/70">
                        Tambahkan sumber dana pertama Anda seperti Tunai, Rekening Bank, atau E-Wallet untuk mulai mengelola saldo.
                    </p>
                    <div class="mt-5">
                        <button
                            type="button"
                            @click="$dispatch('open-wallet-create')"
                            class="btn-glass-primary inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                            </svg>
                            <span>Tambah Dompet Pertama</span>
                        </button>
                    </div>
                </div>
            @else
                <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,17rem),1fr))] gap-4">
                    @foreach ($wallets as $wallet)
                        @php
                            $safeColor = RapCashCatalog::safeHexColor($wallet->color);
                            $iconName = $wallet->icon ?: 'wallet';
                            $relatedTxCount = (int) $wallet->transactions_count + (int) $wallet->incoming_transfers_count;
                            $walletData = [
                                'id' => $wallet->id,
                                'name' => $wallet->name,
                                'type' => $wallet->type->value,
                                'balance' => (float) $wallet->balance,
                                'icon' => $iconName,
                                'color' => $safeColor,
                                'transactionsCount' => $relatedTxCount,
                            ];
                        @endphp

                        <article
                            x-show="activeType === 'all' || activeType === '{{ $wallet->type->value }}'"
                            x-transition.opacity.duration.150ms
                            class="glass-card flex min-w-0 flex-col justify-between rounded-3xl p-5 transition hover:-translate-y-0.5"
                        >
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex min-w-0 items-center gap-3.5">
                                        <span
                                            class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl border"
                                            style="background-color: {{ $safeColor }}1A; border-color: {{ $safeColor }}3D; color: {{ $safeColor }};"
                                        >
                                            <x-financial-icon :name="$iconName" class="h-6 w-6" />
                                        </span>

                                        <div class="min-w-0">
                                            <h2 class="truncate font-display text-base font-bold text-emerald-950 dark:text-emerald-50">
                                                {{ $wallet->name }}
                                            </h2>
                                            <span class="mt-0.5 inline-flex items-center rounded-full bg-emerald-950/[0.06] px-2.5 py-0.5 text-[11px] font-semibold text-emerald-900/75 dark:bg-white/[0.08] dark:text-emerald-100/80">
                                                {{ $wallet->type->label() }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-5">
                                    <p class="text-xs font-medium text-emerald-900/65 dark:text-emerald-200/70">
                                        Saldo Saat Ini
                                    </p>
                                    <p class="tabular-nums-money mt-1 break-words font-mono text-2xl font-bold tracking-tight text-emerald-950 dark:text-emerald-50">
                                        <span x-show="!hideBalances">{{ RapCashCatalog::formatMoney($wallet->balance, $currency) }}</span>
                                        <span x-cloak x-show="hideBalances">{{ $currency }} ••••••</span>
                                    </p>
                                </div>
                            </div>

                            <div class="mt-5 flex flex-wrap items-center justify-between gap-2 border-t border-emerald-950/10 pt-3.5 dark:border-white/10">
                                <span class="tabular-nums-money text-xs text-emerald-900/65 dark:text-emerald-200/70">
                                    {{ $relatedTxCount }} aktivitas
                                </span>

                                <div class="flex items-center gap-1.5">
                                    @if ($wallets->count() >= 2)
                                        <button
                                            type="button"
                                            @click="$dispatch('open-wallet-transfer', { sourceId: {{ $wallet->id }} })"
                                            aria-label="Transfer dari {{ $wallet->name }}"
                                            class="tonal-pill inline-flex min-h-11 items-center gap-1 rounded-full px-3.5 py-1.5 text-xs font-semibold text-sky-700 hover:border-sky-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-50 sm:min-h-9 sm:px-3 dark:text-sky-300"
                                        >
                                            <span>Transfer</span>
                                        </button>
                                    @endif

                                    <button
                                        type="button"
                                        @click="$dispatch('open-wallet-edit', @js($walletData))"
                                        aria-label="Ubah dompet {{ $wallet->name }}"
                                        class="tonal-pill inline-flex h-11 w-11 items-center justify-center rounded-full text-emerald-900/80 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:h-9 sm:w-9 dark:text-emerald-100/80 dark:hover:text-emerald-50"
                                    >
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.86 4.49a2.1 2.1 0 012.97 2.97L7.5 19.79 3 21l1.21-4.5L16.86 4.49z" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        @click="$dispatch('open-wallet-delete', @js($walletData))"
                                        aria-label="Hapus dompet {{ $wallet->name }}"
                                        class="tonal-pill inline-flex h-11 w-11 items-center justify-center rounded-full text-rose-600 hover:border-rose-500/40 hover:bg-rose-500/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 sm:h-9 sm:w-9 dark:text-rose-400"
                                    >
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div
                    x-cloak
                    x-show="typeCounts[activeType] === 0"
                    x-transition.opacity.duration.150ms
                    class="glass-card rounded-3xl p-8 text-center"
                >
                    <p class="font-display text-base font-bold text-emerald-950 dark:text-emerald-50">
                        Belum ada dompet pada kategori tipe ini
                    </p>
                    <p class="prose-measure mt-1 text-sm text-emerald-900/75 dark:text-emerald-100/75">
                        Tambahkan dompet baru atau lihat seluruh daftar dompet Anda.
                    </p>
                    <div class="mt-4 flex flex-wrap items-center justify-center gap-2.5">
                        <button
                            type="button"
                            @click="activeType = 'all'"
                            class="tonal-pill inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold text-emerald-900 hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
                        >
                            Tampilkan Semua Dompet
                        </button>
                        <button
                            type="button"
                            @click="$dispatch('open-wallet-create')"
                            class="btn-glass-primary inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                        >
                            Tambah Dompet
                        </button>
                    </div>
                </div>
            @endif

            <!-- Recent Wallet Transfers -->
            <section class="glass-card rounded-3xl p-5 sm:p-6" aria-labelledby="recent-transfers-heading">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 id="recent-transfers-heading" class="font-display text-base font-bold text-emerald-950 dark:text-emerald-50">
                            Riwayat Transfer Antar Dompet Terbaru
                        </h2>
                        <p class="prose-measure mt-0.5 text-xs text-emerald-900/70 dark:text-emerald-100/70">
                            Transfer memindahkan saldo antar dompet tanpa mengubah total kekayaan atau catatan pengeluaran.
                        </p>
                    </div>
                </div>

                @if ($recentTransfers->isEmpty())
                    <p class="mt-4 rounded-2xl border border-emerald-950/10 bg-white/50 px-4 py-4 text-sm text-emerald-900/70 dark:border-white/10 dark:bg-emerald-950/35 dark:text-emerald-100/70">
                        Belum ada transfer antar dompet yang tercatat.
                    </p>
                @else
                    <!-- Mobile Stacked List Rows -->
                    <ul role="list" class="mt-4 divide-y divide-emerald-950/10 md:hidden dark:divide-white/10">
                        @foreach ($recentTransfers as $transfer)
                            <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-1 last:pb-1">
                                <div class="flex min-w-0 flex-1 items-center gap-3">
                                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-500/15 text-sky-600 dark:text-sky-300">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4" />
                                        </svg>
                                    </span>

                                    <div class="min-w-0 flex-1">
                                        <p class="flex items-center gap-1.5 truncate text-sm font-semibold text-emerald-950 dark:text-emerald-50">
                                            <span class="truncate">{{ $transfer->wallet?->name ?? 'Dompet Dihapus' }}</span>
                                            <svg class="h-3.5 w-3.5 shrink-0 text-sky-600 dark:text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
                                            </svg>
                                            <span class="truncate">{{ $transfer->targetWallet?->name ?? 'Dompet Dihapus' }}</span>
                                        </p>
                                        <p class="truncate text-xs text-emerald-900/65 dark:text-emerald-200/70">
                                            <span class="tabular-nums-money">{{ $transfer->transaction_date?->translatedFormat('d M Y') }}</span>
                                            @if ($transfer->note)
                                                · {{ $transfer->note }}
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <span class="tabular-nums-money shrink-0 font-mono text-sm font-bold text-sky-600 dark:text-sky-300">
                                    <span x-show="!hideBalances">{{ RapCashCatalog::formatMoney($transfer->amount, $currency) }}</span>
                                    <span x-cloak x-show="hideBalances">•••••</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Desktop Operational Table -->
                    <div class="mt-4 hidden overflow-x-auto md:block">
                        <table class="w-full border-collapse text-left">
                            <thead>
                                <tr class="border-b border-emerald-950/10 text-xs font-semibold uppercase tracking-wide text-emerald-900/65 dark:border-white/10 dark:text-emerald-200/70">
                                    <th scope="col" class="py-2.5 pr-4">Tanggal</th>
                                    <th scope="col" class="px-4 py-2.5">Rute Transfer</th>
                                    <th scope="col" class="px-4 py-2.5">Catatan</th>
                                    <th scope="col" class="py-2.5 pl-4 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-950/10 text-sm dark:divide-white/10">
                                @foreach ($recentTransfers as $transfer)
                                    <tr class="transition hover:bg-emerald-950/[0.02] dark:hover:bg-white/[0.02]">
                                        <td class="tabular-nums-money whitespace-nowrap py-3 pr-4 text-xs font-medium text-emerald-900/75 dark:text-emerald-200/75">
                                            {{ $transfer->transaction_date?->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex min-w-0 items-center gap-1.5 font-semibold text-emerald-950 dark:text-emerald-50">
                                                <span class="max-w-[10rem] truncate">{{ $transfer->wallet?->name ?? 'Dompet Dihapus' }}</span>
                                                <svg class="h-3.5 w-3.5 shrink-0 text-sky-600 dark:text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
                                                </svg>
                                                <span class="max-w-[10rem] truncate">{{ $transfer->targetWallet?->name ?? 'Dompet Dihapus' }}</span>
                                            </div>
                                        </td>
                                        <td class="max-w-[14rem] truncate px-4 py-3 text-xs text-emerald-900/70 dark:text-emerald-200/75">
                                            {{ $transfer->note ?: '-' }}
                                        </td>
                                        <td class="tabular-nums-money whitespace-nowrap py-3 pl-4 text-right font-mono font-bold text-sky-600 dark:text-sky-300">
                                            <span x-show="!hideBalances">{{ RapCashCatalog::formatMoney($transfer->amount, $currency) }}</span>
                                            <span x-cloak x-show="hideBalances">•••••</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>
        </div>
    </div>

    @include('wallets.partials.wallet-form-modal', ['walletsPayload' => $walletsPayload])
    @include('wallets.partials.transfer-modal', ['walletsPayload' => $walletsPayload])
    @include('wallets.partials.delete-wallet-modal')
</x-app-layout>
