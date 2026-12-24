@php
    use App\Enums\TransactionType;
    use App\Support\RapCashCatalog;

    $currency = $user->currency ?? 'IDR';

    $walletsPayload = $wallets->map(fn ($wallet): array => [
        'id' => $wallet->id,
        'name' => $wallet->name,
        'type' => $wallet->type->value,
        'typeLabel' => $wallet->type->label(),
        'balance' => (float) $wallet->balance,
        'formattedBalance' => RapCashCatalog::formatMoney($wallet->balance, $currency),
        'icon' => $wallet->icon ?: 'wallet',
        'color' => RapCashCatalog::safeHexColor($wallet->color),
    ])->values();

    $categoriesPayload = $categories->map(fn ($category): array => [
        'id' => $category->id,
        'name' => $category->name,
        'type' => $category->type->value,
        'icon' => $category->icon ?: 'tag',
        'color' => RapCashCatalog::safeHexColor($category->color),
    ])->values();

    $groupedTransactions = $transactions->getCollection()->groupBy(
        fn ($item) => $item->transaction_date->toDateString()
    );

    $todayStr = now()->toDateString();
    $yesterdayStr = now()->subDay()->toDateString();
    $netCashflow = $summary['income'] - $summary['expense'];
@endphp

<x-app-layout title="Riwayat Transaksi - RapCash">
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="min-w-0">
                <h1 class="font-display text-xl font-bold leading-[1.18] tracking-tight text-emerald-950 sm:text-2xl dark:text-emerald-50">
                    Riwayat Transaksi
                </h1>
                <p class="prose-measure mt-0.5 text-sm text-emerald-900/75 dark:text-emerald-100/75">
                    Telusuri arus kas masuk, keluar, dan transfer antar dompet Anda.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="{{ route('transactions.export', $exportQuery) }}"
                    class="glass-pill inline-flex min-h-11 min-w-11 items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-emerald-900 transition hover:-translate-y-0.5 hover:border-emerald-500/35 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 dark:text-emerald-100 dark:focus-visible:ring-offset-emerald-950"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0l-4-4m4 4l4-4M4 17v2a2 2 0 002 2h12a2 2 0 002-2v-2" />
                    </svg>
                    <span>Ekspor CSV</span>
                </a>

                <button
                    type="button"
                    x-data
                    @click="$dispatch('open-modal', 'quick-add-transaction')"
                    class="btn-glass-primary inline-flex min-h-11 items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-emerald-950"
                >
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>
                    <span>Catat Transaksi</span>
                </button>
            </div>
        </div>
    </x-slot>

    <div
        x-data="{
            showMobileFilters: @js($filters['has_active']),
            datePreset: @js($filters['date_preset']),
        }"
        class="py-6 sm:py-8"
    >
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Filtered Summary Cards -->
            <section aria-label="Ringkasan transaksi terfilter" class="grid gap-3 sm:grid-cols-3">
                <div class="glass-card min-w-0 rounded-2xl p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-emerald-900/70 sm:text-sm dark:text-emerald-100/75">Total Pemasukan</span>
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-700 dark:text-emerald-300" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-6 6m6-6l6 6" />
                            </svg>
                        </span>
                    </div>
                    <p class="tabular-nums-money mt-2 break-words font-mono text-xl font-bold text-emerald-600 sm:text-2xl dark:text-emerald-400">
                        {{ RapCashCatalog::formatMoney($summary['income'], $currency) }}
                    </p>
                </div>

                <div class="glass-card min-w-0 rounded-2xl p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-emerald-900/70 sm:text-sm dark:text-emerald-100/75">Total Pengeluaran</span>
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-rose-500/15 text-rose-700 dark:text-rose-300" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m0 0l6-6m-6 6l-6-6" />
                            </svg>
                        </span>
                    </div>
                    <p class="tabular-nums-money mt-2 break-words font-mono text-xl font-bold text-rose-600 sm:text-2xl dark:text-rose-400">
                        {{ RapCashCatalog::formatMoney($summary['expense'], $currency) }}
                    </p>
                </div>

                <div class="glass-card min-w-0 rounded-2xl p-4 sm:p-5">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-medium text-emerald-900/70 sm:text-sm dark:text-emerald-100/75">
                            Selisih Bersih (<span class="tabular-nums-money">{{ $summary['count'] }}</span> transaksi)
                        </span>
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-sky-500/15 text-sky-700 dark:text-sky-300" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4" />
                            </svg>
                        </span>
                    </div>
                    <p class="tabular-nums-money mt-2 break-words font-mono text-xl font-bold sm:text-2xl {{ $netCashflow >= 0 ? 'text-emerald-950 dark:text-emerald-50' : 'text-rose-600 dark:text-rose-400' }}">
                        {{ $netCashflow > 0 ? '+' : '' }}{{ RapCashCatalog::formatMoney($netCashflow, $currency) }}
                    </p>
                </div>
            </section>

            <!-- Search & Filters Panel -->
            <section aria-label="Pencarian dan filter transaksi" class="glass-card rounded-3xl p-4 sm:p-5">
                <form method="GET" action="{{ route('transactions.index') }}" class="space-y-4">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div class="relative min-w-0 basis-full sm:basis-0 sm:flex-1">
                            <label for="filter_search" class="sr-only">Cari catatan transaksi</label>
                            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-emerald-900/50 dark:text-emerald-200/50" aria-hidden="true">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="11" cy="11" r="7" />
                                    <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
                                </svg>
                            </span>
                            <input
                                id="filter_search"
                                name="search"
                                type="search"
                                value="{{ $filters['search'] }}"
                                placeholder="Cari catatan transaksi (misal: kopi, gaji)"
                                class="glass-input pl-10"
                            />
                        </div>

                        <button
                            type="button"
                            @click="showMobileFilters = !showMobileFilters"
                            :aria-expanded="showMobileFilters.toString()"
                            class="tonal-pill inline-flex min-h-11 items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold text-emerald-900 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:hidden dark:text-emerald-100"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M6 12h12m-9 6h6" />
                            </svg>
                            <span>Filter</span>
                        </button>

                        <button
                            type="submit"
                            class="btn-glass-primary inline-flex min-h-11 items-center justify-center rounded-full px-5 py-2 text-xs font-semibold text-white transition-[background-color,transform] duration-150 hover:-translate-y-0.5 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 sm:text-sm dark:focus-visible:ring-offset-emerald-950"
                        >
                            Terapkan
                        </button>

                        @if ($filters['has_active'])
                            <a
                                href="{{ route('transactions.index') }}"
                                class="tonal-pill inline-flex min-h-11 items-center justify-center rounded-full px-4 py-2 text-xs font-semibold text-emerald-900/85 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/85 dark:hover:text-emerald-50"
                            >
                                Reset
                            </a>
                        @endif
                    </div>

                    <div :class="showMobileFilters ? 'block' : 'hidden sm:block'" class="space-y-3 border-t border-emerald-950/10 pt-3.5 dark:border-white/10">
                        <!-- Date Presets -->
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-xs font-semibold text-emerald-900/75 dark:text-emerald-200/75">Periode:</span>
                            @foreach ([
                                'all' => 'Semua Waktu',
                                'today' => 'Hari Ini',
                                'week' => 'Minggu Ini',
                                'month' => 'Bulan Ini',
                                'custom' => 'Kustom',
                            ] as $presetKey => $presetLabel)
                                <label
                                    class="inline-flex min-h-11 cursor-pointer items-center rounded-full border px-3.5 py-1 text-xs font-semibold transition-[color,background-color,border-color,transform] duration-150 active:scale-[0.97] focus-within:ring-2 focus-within:ring-emerald-500 sm:min-h-8 sm:px-3"
                                    :class="datePreset === '{{ $presetKey }}'
                                        ? 'border-emerald-500 bg-emerald-500 text-white shadow-sm'
                                        : 'border-emerald-950/10 bg-white/55 text-emerald-900/80 hover:border-emerald-500/35 dark:border-white/10 dark:bg-emerald-950/40 dark:text-emerald-100/80'"
                                >
                                    <input
                                        type="radio"
                                        name="date_preset"
                                        value="{{ $presetKey }}"
                                        x-model="datePreset"
                                        class="sr-only"
                                    >
                                    <span>{{ $presetLabel }}</span>
                                </label>
                            @endforeach
                        </div>

                        <!-- Custom Date Inputs -->
                        <div x-show="datePreset === 'custom'" x-cloak class="grid grid-cols-1 gap-3 md:grid-cols-2 lg:max-w-lg">
                            <div class="min-w-0">
                                <x-input-label for="filter_date_from" value="Dari Tanggal" />
                                <input
                                    id="filter_date_from"
                                    name="date_from"
                                    type="date"
                                    value="{{ $filters['date_from'] }}"
                                    class="glass-input mt-1"
                                />
                            </div>

                            <div class="min-w-0">
                                <x-input-label for="filter_date_to" value="Sampai Tanggal" />
                                <input
                                    id="filter_date_to"
                                    name="date_to"
                                    type="date"
                                    value="{{ $filters['date_to'] }}"
                                    class="glass-input mt-1"
                                />
                            </div>
                        </div>

                        <!-- Type, Wallet, Category Dropdowns -->
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                            <div class="min-w-0">
                                <x-input-label for="filter_type" value="Tipe Transaksi" />
                                <select id="filter_type" name="type" class="glass-input mt-1">
                                    <option value="all" @selected($filters['type'] === 'all')>Semua Tipe</option>
                                    @foreach ($transactionTypes as $transactionType)
                                        <option value="{{ $transactionType->value }}" @selected($filters['type'] === $transactionType->value)>
                                            {{ $transactionType->label() }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="min-w-0">
                                <x-input-label for="filter_wallet_id" value="Dompet" />
                                <select id="filter_wallet_id" name="wallet_id" class="glass-input mt-1">
                                    <option value="">Semua Dompet</option>
                                    @foreach ($wallets as $wallet)
                                        <option value="{{ $wallet->id }}" @selected($filters['wallet_id'] === $wallet->id)>
                                            {{ $wallet->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="min-w-0">
                                <x-input-label for="filter_category_id" value="Kategori" />
                                <select id="filter_category_id" name="category_id" class="glass-input mt-1">
                                    <option value="">Semua Kategori</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}" @selected($filters['category_id'] === $category->id)>
                                            {{ $category->name }} ({{ $category->type->label() }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </form>
            </section>

            <!-- Transactions List -->
            @if ($transactions->isEmpty())
                <div class="glass-card rounded-3xl p-10 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-300">
                        <x-nav-icon name="transactions" class="h-7 w-7" />
                    </div>

                    @if ($filters['has_active'])
                        <h2 class="mt-4 font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                            Tidak ada transaksi yang cocok
                        </h2>
                        <p class="prose-measure mx-auto mt-1 max-w-md text-sm text-emerald-900/70 dark:text-emerald-100/70">
                            Coba ubah kata kunci pencarian atau reset filter untuk melihat transaksi lainnya.
                        </p>
                        <div class="mt-5">
                            <a
                                href="{{ route('transactions.index') }}"
                                class="tonal-pill inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold text-emerald-900 hover:border-emerald-500/40 dark:text-emerald-100"
                            >
                                Reset Semua Filter
                            </a>
                        </div>
                    @else
                        <h2 class="mt-4 font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                            Belum ada transaksi tercatat
                        </h2>
                        <p class="prose-measure mx-auto mt-1 max-w-md text-sm text-emerald-900/70 dark:text-emerald-100/70">
                            Mulai catat pemasukan, pengeluaran harian, atau transfer antar dompet Anda dalam hitungan detik.
                        </p>
                        <div class="mt-5">
                            <button
                                type="button"
                                @click="$dispatch('open-modal', 'quick-add-transaction')"
                                class="btn-glass-primary inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                            >
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                                </svg>
                                <span>Catat Transaksi Pertama</span>
                            </button>
                        </div>
                    @endif
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($groupedTransactions as $dateKey => $dayTransactions)
                        @php
                            $dateObj = \Illuminate\Support\Carbon::parse($dateKey);
                            $dateLabel = match ($dateKey) {
                                $todayStr => 'Hari Ini, '.$dateObj->translatedFormat('d M Y'),
                                $yesterdayStr => 'Kemarin, '.$dateObj->translatedFormat('d M Y'),
                                default => $dateObj->translatedFormat('l, d M Y'),
                            };
                        @endphp

                        <section class="glass-card overflow-hidden rounded-3xl" aria-label="Transaksi tanggal {{ $dateLabel }}">
                            <header class="flex items-center justify-between border-b border-emerald-950/10 bg-emerald-950/[0.025] px-5 py-3 dark:border-white/10 dark:bg-white/[0.025]">
                                <h2 class="tabular-nums-money font-display text-sm font-bold text-emerald-900/85 dark:text-emerald-100/90">
                                    {{ $dateLabel }}
                                </h2>
                                <span class="tabular-nums-money text-xs font-medium text-emerald-900/60 dark:text-emerald-200/65">
                                    {{ $dayTransactions->count() }} transaksi
                                </span>
                            </header>

                            <ul role="list" class="divide-y divide-emerald-950/10 md:hidden dark:divide-white/10">
                                @foreach ($dayTransactions as $tx)
                                    @php
                                        $isTransfer = $tx->type === TransactionType::Transfer;
                                        $isIncome = $tx->type === TransactionType::Income;
                                        $safeColor = $isTransfer
                                            ? '#0EA5E9'
                                            : RapCashCatalog::safeHexColor($tx->category?->color);
                                        $iconName = $isTransfer
                                            ? 'transfer'
                                            : ($tx->category?->icon ?: 'tag');
                                        $primaryTitle = $tx->note
                                            ?: ($isTransfer ? 'Transfer Antar Dompet' : ($tx->category?->name ?? 'Tanpa Kategori'));
                                        $amountPrefix = $isTransfer ? '' : ($isIncome ? '+' : '-');
                                        $amountColorClass = $isTransfer
                                            ? 'text-sky-600 dark:text-sky-400'
                                            : ($isIncome ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400');

                                        $txPayload = [
                                            'id' => $tx->id,
                                            'type' => $tx->type->value,
                                            'wallet_id' => $tx->wallet_id,
                                            'target_wallet_id' => $tx->target_wallet_id,
                                            'category_id' => $tx->category_id,
                                            'amount' => (float) $tx->amount,
                                            'formattedAmount' => RapCashCatalog::formatMoney($tx->amount, $currency),
                                            'transaction_date' => $tx->transaction_date->toDateString(),
                                            'note' => $tx->note ?? '',
                                            'summaryTitle' => $primaryTitle,
                                            'walletLabel' => $isTransfer
                                                ? ($tx->wallet?->name ?? 'Dompet Dihapus').' ke '.($tx->targetWallet?->name ?? 'Dompet Dihapus')
                                                : ($tx->wallet?->name ?? 'Dompet Dihapus'),
                                        ];
                                    @endphp

                                    <li class="flex flex-col gap-3 px-4 py-3.5 transition hover:bg-emerald-950/[0.02] dark:hover:bg-white/[0.02]">
                                        <div class="flex min-w-0 items-center gap-3.5">
                                            <span
                                                class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border"
                                                style="background-color: {{ $safeColor }}1A; border-color: {{ $safeColor }}38; color: {{ $safeColor }};"
                                            >
                                                @if ($isTransfer)
                                                    <x-nav-icon name="transactions" class="h-5 w-5" />
                                                @else
                                                    <x-financial-icon :name="$iconName" class="h-5 w-5" />
                                                @endif
                                            </span>

                                            <div class="min-w-0 flex-1">
                                                <p class="truncate text-sm font-semibold text-emerald-950 dark:text-emerald-50">
                                                    {{ $primaryTitle }}
                                                </p>

                                                <div class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-emerald-900/65 dark:text-emerald-200/70">
                                                    @if (! $isTransfer)
                                                        <span class="max-w-[140px] truncate font-medium">{{ $tx->category?->name ?? 'Tanpa Kategori' }}</span>
                                                        <span aria-hidden="true">•</span>
                                                    @endif
                                                    <span class="inline-flex max-w-full items-center gap-1 truncate rounded-full bg-emerald-950/[0.05] px-2 py-0.5 text-[11px] font-medium dark:bg-white/[0.07]">
                                                        {{ $txPayload['walletLabel'] }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex items-center justify-between gap-3">
                                            <p class="tabular-nums-money min-w-0 truncate font-mono text-sm font-bold {{ $amountColorClass }}">
                                                {{ $amountPrefix }}{{ RapCashCatalog::formatMoney($tx->amount, $currency) }}
                                            </p>

                                            <div class="flex shrink-0 items-center gap-1.5">
                                                <button
                                                    type="button"
                                                    @click="$dispatch('open-transaction-edit', @js($txPayload))"
                                                    aria-label="Ubah transaksi {{ $primaryTitle }}"
                                                    class="tonal-pill inline-flex min-h-11 min-w-11 items-center justify-center rounded-full px-3.5 text-xs font-semibold text-emerald-900/80 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
                                                >
                                                    Ubah
                                                </button>

                                                <button
                                                    type="button"
                                                    @click="$dispatch('open-transaction-delete', @js($txPayload))"
                                                    aria-label="Hapus transaksi {{ $primaryTitle }}"
                                                    class="tonal-pill inline-flex min-h-11 min-w-11 items-center justify-center rounded-full px-3.5 text-xs font-semibold text-rose-600 hover:border-rose-500/40 hover:bg-rose-500/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 dark:text-rose-400"
                                                >
                                                    Hapus
                                                </button>
                                            </div>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>

                            <!-- Desktop Operational Table -->
                            <div class="hidden overflow-x-auto md:block">
                                <table class="w-full border-collapse text-left">
                                    <thead>
                                        <tr class="border-b border-emerald-950/10 text-xs font-semibold uppercase tracking-wide text-emerald-900/65 dark:border-white/10 dark:text-emerald-200/70">
                                            <th scope="col" class="px-5 py-2.5">Transaksi</th>
                                            <th scope="col" class="px-4 py-2.5">Kategori</th>
                                            <th scope="col" class="px-4 py-2.5">Dompet</th>
                                            <th scope="col" class="px-4 py-2.5 text-right">Nominal</th>
                                            <th scope="col" class="px-5 py-2.5 text-right">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-emerald-950/10 text-sm dark:divide-white/10">
                                        @foreach ($dayTransactions as $tx)
                                            @php
                                                $isTransfer = $tx->type === TransactionType::Transfer;
                                                $isIncome = $tx->type === TransactionType::Income;
                                                $safeColor = $isTransfer
                                                    ? '#0EA5E9'
                                                    : RapCashCatalog::safeHexColor($tx->category?->color);
                                                $iconName = $isTransfer
                                                    ? 'transfer'
                                                    : ($tx->category?->icon ?: 'tag');
                                                $primaryTitle = $tx->note
                                                    ?: ($isTransfer ? 'Transfer Antar Dompet' : ($tx->category?->name ?? 'Tanpa Kategori'));
                                                $amountPrefix = $isTransfer ? '' : ($isIncome ? '+' : '-');
                                                $amountColorClass = $isTransfer
                                                    ? 'text-sky-600 dark:text-sky-400'
                                                    : ($isIncome ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400');

                                                $txPayload = [
                                                    'id' => $tx->id,
                                                    'type' => $tx->type->value,
                                                    'wallet_id' => $tx->wallet_id,
                                                    'target_wallet_id' => $tx->target_wallet_id,
                                                    'category_id' => $tx->category_id,
                                                    'amount' => (float) $tx->amount,
                                                    'formattedAmount' => RapCashCatalog::formatMoney($tx->amount, $currency),
                                                    'transaction_date' => $tx->transaction_date->toDateString(),
                                                    'note' => $tx->note ?? '',
                                                    'summaryTitle' => $primaryTitle,
                                                    'walletLabel' => $isTransfer
                                                        ? ($tx->wallet?->name ?? 'Dompet Dihapus').' ke '.($tx->targetWallet?->name ?? 'Dompet Dihapus')
                                                        : ($tx->wallet?->name ?? 'Dompet Dihapus'),
                                                ];
                                            @endphp

                                            <tr class="transition hover:bg-emerald-950/[0.02] dark:hover:bg-white/[0.02]">
                                                <td class="px-5 py-3.5">
                                                    <div class="flex min-w-0 items-center gap-3">
                                                        <span
                                                            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border"
                                                            style="background-color: {{ $safeColor }}1A; border-color: {{ $safeColor }}38; color: {{ $safeColor }};"
                                                        >
                                                            @if ($isTransfer)
                                                                <x-nav-icon name="transactions" class="h-5 w-5" />
                                                            @else
                                                                <x-financial-icon :name="$iconName" class="h-5 w-5" />
                                                            @endif
                                                        </span>
                                                        <span class="max-w-[16rem] truncate font-semibold text-emerald-950 dark:text-emerald-50">
                                                            {{ $primaryTitle }}
                                                        </span>
                                                    </div>
                                                </td>
                                                <td class="px-4 py-3.5 text-xs font-medium text-emerald-900/80 dark:text-emerald-100/80">
                                                    {{ $isTransfer ? 'Transfer' : ($tx->category?->name ?? 'Tanpa Kategori') }}
                                                </td>
                                                <td class="px-4 py-3.5">
                                                    <span class="inline-flex max-w-[13rem] items-center truncate rounded-full bg-emerald-950/[0.05] px-2.5 py-1 text-xs font-medium text-emerald-900/80 dark:bg-white/[0.07] dark:text-emerald-100/85">
                                                        {{ $txPayload['walletLabel'] }}
                                                    </span>
                                                </td>
                                                <td class="tabular-nums-money whitespace-nowrap px-4 py-3.5 text-right font-mono font-bold {{ $amountColorClass }}">
                                                    {{ $amountPrefix }}{{ RapCashCatalog::formatMoney($tx->amount, $currency) }}
                                                </td>
                                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                                    <div class="inline-flex items-center justify-end gap-1.5">
                                                        <button
                                                            type="button"
                                                            @click="$dispatch('open-transaction-edit', @js($txPayload))"
                                                            aria-label="Ubah transaksi {{ $primaryTitle }}"
                                                            class="tonal-pill inline-flex min-h-9 items-center justify-center rounded-full px-3 text-xs font-semibold text-emerald-900/80 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
                                                        >
                                                            Ubah
                                                        </button>

                                                        <button
                                                            type="button"
                                                            @click="$dispatch('open-transaction-delete', @js($txPayload))"
                                                            aria-label="Hapus transaksi {{ $primaryTitle }}"
                                                            class="tonal-pill inline-flex min-h-9 items-center justify-center rounded-full px-3 text-xs font-semibold text-rose-600 hover:border-rose-500/40 hover:bg-rose-500/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 dark:text-rose-400"
                                                        >
                                                            Hapus
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </section>
                    @endforeach

                    @if ($transactions->hasPages())
                        <div class="pt-2">
                            {{ $transactions->links('components.pagination') }}
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    @include('transactions.partials.transaction-edit-modal')
    @include('transactions.partials.delete-transaction-modal')
</x-app-layout>
