@php
    use App\Enums\TransactionType;
    use App\Support\RapCashCatalog;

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

    $todayStr = now()->toDateString();
    $yesterdayStr = now()->subDay()->toDateString();
@endphp

<x-app-layout title="Beranda Keuangan - RapCash">
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="min-w-0">
                <h1 class="font-display text-xl font-bold leading-[1.18] tracking-tight text-emerald-950 sm:text-2xl dark:text-emerald-50">
                    Beranda Keuangan
                </h1>
                <p class="prose-measure mt-0.5 text-sm text-emerald-900/75 dark:text-emerald-100/75">
                    Ringkasan saldo dan arus kas {{ $currentMonthLabel }} untuk {{ $user->name }}.
                </p>
            </div>

            <button
                type="button"
                x-data
                @click="$dispatch('open-modal', 'quick-add-transaction')"
                class="btn-glass-primary hidden min-h-11 items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 sm:inline-flex dark:focus-visible:ring-offset-emerald-950"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                <span>Catat Transaksi</span>
            </button>
        </div>
    </x-slot>

    <div
        x-data="dashboardAnalytics({
            currency: @js($currency),
            cashflow: @js($cashflowSeries),
            expenseCategories: @js($expenseByCategory),
        })"
        class="py-6 sm:py-8"
    >
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Hero Kartu Saldo Utama -->
            <section class="glass-card rounded-3xl p-6 sm:p-8" aria-labelledby="dashboard-total-balance-heading">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between lg:gap-6">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2.5">
                            <h2 id="dashboard-total-balance-heading" class="text-sm font-medium text-emerald-900/75 dark:text-emerald-100/75">
                                Total Saldo Gabungan ({{ $wallets->count() }} Dompet)
                            </h2>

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
                            <span x-cloak x-show="hideBalances">{{ $currency }} •••••••</span>
                        </p>

                        @if ($wallets->isNotEmpty())
                            <div class="mt-4 flex flex-wrap items-center gap-2">
                                @foreach ($wallets->take(4) as $wallet)
                                    @php
                                        $walletColor = RapCashCatalog::safeHexColor($wallet->color);
                                    @endphp
                                    <span class="tonal-pill inline-flex max-w-full min-w-0 items-center gap-2 rounded-full px-3 py-1.5 text-xs font-medium text-emerald-950 dark:text-emerald-50">
                                        <span class="h-2 w-2 shrink-0 rounded-full" style="background-color: {{ $walletColor }};" aria-hidden="true"></span>
                                        <span class="max-w-[120px] truncate">{{ $wallet->name }}</span>
                                        <span class="tabular-nums-money shrink-0 font-mono font-semibold text-emerald-900/80 dark:text-emerald-200/85">
                                            <span x-show="!hideBalances">{{ RapCashCatalog::formatMoney($wallet->balance, $currency) }}</span>
                                            <span x-cloak x-show="hideBalances">••••</span>
                                        </span>
                                    </span>
                                @endforeach

                                @if ($wallets->count() > 4)
                                    <a
                                        href="{{ route('wallets.index') }}"
                                        class="tonal-pill inline-flex min-h-11 items-center rounded-full px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:border-emerald-500/40 sm:min-h-8 dark:text-emerald-300"
                                    >
                                        +{{ $wallets->count() - 4 }} dompet lainnya
                                    </a>
                                @endif
                            </div>
                        @else
                            <p class="prose-measure mt-3 text-sm text-emerald-900/70 dark:text-emerald-100/75">
                                Belum ada dompet terdaftar. Tambahkan dompet untuk mulai melacak saldo Anda.
                            </p>
                        @endif
                    </div>

                    <div class="flex shrink-0 flex-wrap items-center gap-2.5">
                        <a
                            href="{{ route('wallets.index') }}"
                            class="tonal-pill inline-flex min-h-11 items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold text-emerald-900 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:text-sm dark:text-emerald-100 dark:hover:text-emerald-50"
                        >
                            <span>Kelola Dompet</span>
                        </a>

                        <a
                            href="{{ route('transactions.index') }}"
                            class="tonal-pill inline-flex min-h-11 items-center gap-2 rounded-full px-4 py-2 text-xs font-semibold text-emerald-900 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:text-sm dark:text-emerald-100 dark:hover:text-emerald-50"
                        >
                            <span>Riwayat Transaksi</span>
                        </a>
                    </div>
                </div>
            </section>

            <!-- 2 Kartu Mini Ringkasan Bulan Ini -->
            <section aria-label="Ringkasan bulan {{ $currentMonthLabel }}" class="grid gap-4 sm:grid-cols-2">
                <article class="glass-card min-w-0 rounded-2xl p-5 sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="text-sm font-medium text-emerald-900/75 dark:text-emerald-100/75">
                                Pemasukan Bulan Ini
                            </h2>
                            <p class="mt-0.5 text-xs text-emerald-900/75 dark:text-emerald-200/75">
                                {{ $currentMonthLabel }}
                            </p>
                        </div>

                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-emerald-500/15 text-emerald-700 dark:text-emerald-300" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-6 6m6-6l6 6" />
                            </svg>
                        </span>
                    </div>

                    <p class="tabular-nums-money mt-4 break-words font-mono text-2xl font-bold tracking-tight text-emerald-600 sm:text-3xl dark:text-emerald-400">
                        <span x-show="!hideBalances">{{ RapCashCatalog::formatMoney($monthlySummary['income'], $currency) }}</span>
                        <span x-cloak x-show="hideBalances">{{ $currency }} •••••••</span>
                    </p>
                </article>

                <article class="glass-card min-w-0 rounded-2xl p-5 sm:p-6">
                    <div class="flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="text-sm font-medium text-emerald-900/75 dark:text-emerald-100/75">
                                Pengeluaran Bulan Ini
                            </h2>
                            <p class="mt-0.5 text-xs text-emerald-900/75 dark:text-emerald-200/75">
                                {{ $currentMonthLabel }}
                            </p>
                        </div>

                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-rose-500/15 text-rose-700 dark:text-rose-300" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m0 0l6-6m-6 6l-6-6" />
                            </svg>
                        </span>
                    </div>

                    <p class="tabular-nums-money mt-4 break-words font-mono text-2xl font-bold tracking-tight text-rose-600 sm:text-3xl dark:text-rose-400">
                        <span x-show="!hideBalances">{{ RapCashCatalog::formatMoney($monthlySummary['expense'], $currency) }}</span>
                        <span x-cloak x-show="hideBalances">{{ $currency }} •••••••</span>
                    </p>
                </article>
            </section>

            <!-- Grafik Arus Kas & Donut Pengeluaran Kategori -->
            <section aria-label="Visualisasi arus kas dan kategori pengeluaran" class="grid gap-6 lg:grid-cols-12">
                <!-- Grafik Arus Kas (Mingguan / Bulanan) -->
                <article class="glass-card flex min-w-0 flex-col justify-between rounded-3xl p-5 sm:p-6 lg:col-span-7">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="font-display text-base font-bold text-emerald-950 sm:text-lg dark:text-emerald-50">
                                Grafik Arus Kas
                            </h2>
                            <p class="mt-0.5 text-xs text-emerald-900/75 dark:text-emerald-200/75" x-text="cashflowPeriod === 'weekly' ? 'Perbandingan pemasukan dan pengeluaran 7 hari terakhir' : 'Perbandingan pemasukan dan pengeluaran 6 bulan terakhir'"></p>
                        </div>

                        <div role="tablist" aria-label="Periode grafik arus kas" class="tonal-pill inline-flex items-center gap-1 rounded-full p-1">
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="(cashflowPeriod === 'weekly').toString()"
                                @click="setCashflowPeriod('weekly')"
                                :class="cashflowPeriod === 'weekly' ? 'bg-emerald-500 text-white shadow-sm' : 'text-emerald-900/80 hover:text-emerald-950 dark:text-emerald-100/80 dark:hover:text-emerald-50'"
                                class="min-h-11 rounded-full px-3.5 py-1.5 text-xs font-semibold transition-[color,background-color,transform] duration-150 active:scale-[0.98] sm:min-h-9 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                            >
                                Mingguan
                            </button>

                            <button
                                type="button"
                                role="tab"
                                :aria-selected="(cashflowPeriod === 'monthly').toString()"
                                @click="setCashflowPeriod('monthly')"
                                :class="cashflowPeriod === 'monthly' ? 'bg-emerald-500 text-white shadow-sm' : 'text-emerald-900/80 hover:text-emerald-950 dark:text-emerald-100/80 dark:hover:text-emerald-50'"
                                class="min-h-11 rounded-full px-3.5 py-1.5 text-xs font-semibold transition-[color,background-color,transform] duration-150 active:scale-[0.98] sm:min-h-9 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                            >
                                Bulanan
                            </button>
                        </div>
                    </div>

                    <div class="mt-5 flex-1">
                        <div x-show="hasCashflowData()" class="relative h-64 w-full sm:h-72">
                            <canvas
                                x-ref="cashflowCanvas"
                                role="img"
                                aria-label="Grafik batang perbandingan pemasukan dan pengeluaran"
                            ></canvas>
                        </div>

                        <div x-cloak x-show="!hasCashflowData()" class="flex h-64 flex-col items-center justify-center rounded-2xl border border-dashed border-emerald-950/15 px-6 text-center sm:h-72 dark:border-white/15">
                            <p class="text-sm font-semibold text-emerald-950 dark:text-emerald-50">
                                Belum ada arus kas pada periode ini
                            </p>
                            <p class="prose-measure mt-1 max-w-sm text-xs text-emerald-900/70 dark:text-emerald-200/70">
                                Catat pemasukan atau pengeluaran untuk melihat tren arus kas secara visual.
                            </p>
                            <button
                                type="button"
                                @click="$dispatch('open-modal', 'quick-add-transaction')"
                                class="btn-glass-primary mt-4 inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                            >
                                Catat Transaksi
                            </button>
                        </div>
                    </div>
                </article>

                <!-- Donut Chart Pengeluaran per Kategori -->
                <article class="glass-card cq-panel flex min-w-0 flex-col justify-between rounded-3xl p-5 sm:p-6 lg:col-span-5">
                    <div>
                        <h2 class="font-display text-base font-bold text-emerald-950 sm:text-lg dark:text-emerald-50">
                            Pengeluaran per Kategori
                        </h2>
                        <p class="mt-0.5 text-xs text-emerald-900/75 dark:text-emerald-200/75">
                            Komposisi pengeluaran {{ $currentMonthLabel }}
                        </p>
                    </div>

                    @if (count($expenseByCategory) > 0)
                        <div class="cq-donut-layout mt-5 flex flex-1 flex-col justify-between gap-5">
                            <div class="relative mx-auto h-48 w-48 shrink-0">
                                <canvas
                                    x-ref="categoryDonutCanvas"
                                    role="img"
                                    aria-label="Diagram donat komposisi pengeluaran per kategori bulan ini"
                                ></canvas>

                                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center px-4 text-center">
                                    <span class="text-[11px] font-medium text-emerald-900/65 dark:text-emerald-200/70">
                                        Total Keluar
                                    </span>
                                    <span class="tabular-nums-money mt-0.5 max-w-full truncate font-mono text-sm font-bold text-emerald-950 dark:text-emerald-50">
                                        <span x-show="!hideBalances">{{ RapCashCatalog::formatMoney($monthlySummary['expense'], $currency) }}</span>
                                        <span x-cloak x-show="hideBalances">•••••</span>
                                    </span>
                                </div>
                            </div>

                            <ul role="list" class="cq-donut-legend divide-y divide-emerald-950/10 text-xs dark:divide-white/10">
                                @foreach ($expenseByCategory as $catItem)
                                    <li class="flex items-center justify-between gap-3 py-2">
                                        <div class="flex min-w-0 items-center gap-2.5">
                                            <span
                                                class="h-2.5 w-2.5 shrink-0 rounded-full"
                                                style="background-color: {{ $catItem['color'] }};"
                                                aria-hidden="true"
                                            ></span>
                                            <span class="truncate font-medium text-emerald-950 dark:text-emerald-50">
                                                {{ $catItem['name'] }}
                                            </span>
                                        </div>

                                        <div class="flex shrink-0 items-center gap-2.5">
                                            <span class="tabular-nums-money font-mono text-[11px] text-emerald-900/65 dark:text-emerald-200/70">
                                                {{ number_format($catItem['percentage'], 1, ',', '.') }}%
                                            </span>
                                            <span class="tabular-nums-money font-mono font-semibold text-emerald-950 dark:text-emerald-50">
                                                <span x-show="!hideBalances">{{ RapCashCatalog::formatMoney($catItem['amount'], $currency) }}</span>
                                                <span x-cloak x-show="hideBalances">••••</span>
                                            </span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <div class="mt-5 flex h-64 flex-col items-center justify-center rounded-2xl border border-dashed border-emerald-950/15 px-6 text-center dark:border-white/15">
                            <p class="text-sm font-semibold text-emerald-950 dark:text-emerald-50">
                                Belum ada pengeluaran bulan ini
                            </p>
                            <p class="prose-measure mt-1 max-w-xs text-xs text-emerald-900/70 dark:text-emerald-200/70">
                                Komposisi pengeluaran per kategori akan muncul setelah transaksi pengeluaran dicatat pada {{ $currentMonthLabel }}.
                            </p>
                        </div>
                    @endif
                </article>
            </section>

            <!-- Pemantauan Anggaran Bulan Ini -->
            @php
                $budgetSummary = $budgetOverview['summary'] ?? ['count' => 0, 'warningCount' => 0, 'exceededCount' => 0];
                $budgetItems = collect($budgetOverview['items'] ?? []);
                $attentionBudgetsCount = ($budgetSummary['warningCount'] ?? 0) + ($budgetSummary['exceededCount'] ?? 0);
            @endphp
            <section class="glass-card rounded-3xl p-5 sm:p-6" aria-labelledby="dashboard-budget-heading">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <div>
                            <h2 id="dashboard-budget-heading" class="font-display text-base font-bold text-emerald-950 sm:text-lg dark:text-emerald-50">
                                Pemantauan Anggaran {{ $currentMonthLabel }}
                            </h2>
                            <p class="mt-0.5 text-xs text-emerald-900/75 dark:text-emerald-200/75">
                                @if (($budgetSummary['count'] ?? 0) === 0)
                                    Belum ada batas anggaran yang ditetapkan bulan ini.
                                @elseif ($attentionBudgetsCount > 0)
                                    {{ $attentionBudgetsCount }} dari {{ $budgetSummary['count'] }} kategori memerlukan perhatian.
                                @else
                                    Seluruh {{ $budgetSummary['count'] }} anggaran kategori berada di batas aman.
                                @endif
                            </p>
                        </div>

                        @if ($attentionBudgetsCount > 0)
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-500/15 px-3 py-1 text-xs font-semibold text-amber-800 dark:bg-amber-500/20 dark:text-amber-300">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                                </svg>
                                <span>{{ $attentionBudgetsCount }} Peringatan Limit</span>
                            </span>
                        @endif
                    </div>

                    <a
                        href="{{ route('budgets.index') }}"
                        class="tonal-pill inline-flex min-h-11 items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold text-emerald-800 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:min-h-9 dark:text-emerald-200 dark:hover:text-emerald-50"
                    >
                        <span>{{ ($budgetSummary['count'] ?? 0) > 0 ? 'Kelola Anggaran' : 'Atur Anggaran' }}</span>
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                @if ($budgetItems->isNotEmpty())
                    <div class="mt-5 grid gap-x-6 gap-y-4 sm:grid-cols-2">
                        @foreach ($budgetItems->take(4) as $budgetItem)
                            @php
                                $bWarning = $budgetItem['status'] === 'warning';
                                $bExceeded = $budgetItem['status'] === 'exceeded';
                                $bBarClass = $bExceeded ? 'bg-rose-500' : ($bWarning ? 'bg-amber-500' : 'bg-emerald-500');
                                $bPctClass = $bExceeded
                                    ? 'text-rose-600 dark:text-rose-400'
                                    : ($bWarning ? 'text-amber-700 dark:text-amber-300' : 'text-emerald-700 dark:text-emerald-300');
                            @endphp
                            <div class="min-w-0 border-t border-emerald-950/10 pt-3.5 dark:border-white/10">
                                <div class="flex items-center justify-between gap-2">
                                    <div class="flex min-w-0 items-center gap-2.5">
                                        <span
                                            class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl border"
                                            style="background-color: {{ $budgetItem['categoryColor'] }}1A; border-color: {{ $budgetItem['categoryColor'] }}3D; color: {{ $budgetItem['categoryColor'] }};"
                                        >
                                            <x-financial-icon :name="$budgetItem['categoryIcon']" class="h-4 w-4" />
                                        </span>
                                        <span class="truncate text-sm font-semibold text-emerald-950 dark:text-emerald-50">
                                            {{ $budgetItem['categoryName'] }}
                                        </span>
                                    </div>

                                    <span class="tabular-nums-money shrink-0 font-mono text-xs font-bold {{ $bPctClass }}">
                                        {{ number_format($budgetItem['percentage'], 1, ',', '.') }}%
                                    </span>
                                </div>

                                <div
                                    class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-emerald-950/10 dark:bg-white/10"
                                    role="progressbar"
                                    aria-valuenow="{{ min(100, (int) round($budgetItem['percentage'])) }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100"
                                    aria-label="Progres anggaran {{ $budgetItem['categoryName'] }}"
                                >
                                    <div class="h-full rounded-full transition-[width] duration-300 {{ $bBarClass }}" style="width: {{ $budgetItem['progressWidth'] }}%;"></div>
                                </div>

                                <div class="mt-2 flex items-center justify-between gap-2 text-xs text-emerald-900/75 dark:text-emerald-200/75">
                                    <span class="tabular-nums-money font-mono">
                                        <span x-show="!hideBalances">{{ RapCashCatalog::formatMoney($budgetItem['spent'], $currency) }}</span>
                                        <span x-cloak x-show="hideBalances">••••</span>
                                        /
                                        <span x-show="!hideBalances">{{ RapCashCatalog::formatMoney($budgetItem['limit'], $currency) }}</span>
                                        <span x-cloak x-show="hideBalances">••••</span>
                                    </span>
                                    <span class="font-semibold {{ $bPctClass }}">{{ $budgetItem['statusLabel'] }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>

            <!-- Daftar Transaksi Terakhir -->
            <section class="glass-card overflow-hidden rounded-3xl" aria-labelledby="recent-transactions-heading">
                <header class="flex flex-wrap items-center justify-between gap-3 border-b border-emerald-950/10 px-5 py-4 sm:px-6 dark:border-white/10">
                    <div>
                        <h2 id="recent-transactions-heading" class="font-display text-base font-bold text-emerald-950 sm:text-lg dark:text-emerald-50">
                            Transaksi Terakhir
                        </h2>
                        <p class="mt-0.5 text-xs text-emerald-900/65 dark:text-emerald-200/70">
                            Menampilkan hingga 8 aktivitas keuangan terbaru.
                        </p>
                    </div>

                    <a
                        href="{{ route('transactions.index') }}"
                        class="tonal-pill inline-flex min-h-11 items-center gap-1.5 rounded-full px-3.5 py-1.5 text-xs font-semibold text-emerald-800 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:min-h-9 dark:text-emerald-200 dark:hover:text-emerald-50"
                    >
                        <span>Lihat Semua</span>
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </header>

                @if ($recentTransactions->isEmpty())
                    <div class="px-6 py-10 text-center">
                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-300">
                            <x-nav-icon name="transactions" class="h-6 w-6" />
                        </div>
                        <h3 class="mt-4 font-display text-base font-bold text-emerald-950 dark:text-emerald-50">
                            Belum ada transaksi tercatat
                        </h3>
                        <p class="prose-measure mx-auto mt-1 max-w-md text-sm text-emerald-900/70 dark:text-emerald-100/70">
                            Mulai catat pemasukan, pengeluaran harian, atau transfer antar dompet Anda.
                        </p>
                        <div class="mt-5">
                            <button
                                type="button"
                                @click="$dispatch('open-modal', 'quick-add-transaction')"
                                class="btn-glass-primary inline-flex min-h-11 items-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                            >
                                Catat Transaksi Pertama
                            </button>
                        </div>
                    </div>
                @else
                    @php
                        $preparedRecentTransactions = $recentTransactions->map(function ($tx) use ($currency, $todayStr, $yesterdayStr) {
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

                            $dateStr = $tx->transaction_date->toDateString();
                            $dateObj = $tx->transaction_date->copy()->locale('id');
                            $shortDate = match ($dateStr) {
                                $todayStr => 'Hari ini',
                                $yesterdayStr => 'Kemarin',
                                default => $dateObj->translatedFormat('d M Y'),
                            };

                            $walletLabel = $isTransfer
                                ? ($tx->wallet?->name ?? 'Dompet Dihapus').' ke '.($tx->targetWallet?->name ?? 'Dompet Dihapus')
                                : ($tx->wallet?->name ?? 'Dompet Dihapus');

                            return [
                                'model' => $tx,
                                'isTransfer' => $isTransfer,
                                'safeColor' => $safeColor,
                                'iconName' => $iconName,
                                'primaryTitle' => $primaryTitle,
                                'amountPrefix' => $amountPrefix,
                                'amountColorClass' => $amountColorClass,
                                'shortDate' => $shortDate,
                                'walletLabel' => $walletLabel,
                                'formattedAmount' => RapCashCatalog::formatMoney($tx->amount, $currency),
                                'payload' => [
                                    'id' => $tx->id,
                                    'type' => $tx->type->value,
                                    'typeLabel' => $tx->type->label(),
                                    'wallet_id' => $tx->wallet_id,
                                    'target_wallet_id' => $tx->target_wallet_id,
                                    'category_id' => $tx->category_id,
                                    'categoryName' => $tx->category?->name ?? 'Tanpa Kategori',
                                    'amount' => (float) $tx->amount,
                                    'amountPrefix' => $amountPrefix,
                                    'formattedAmount' => RapCashCatalog::formatMoney($tx->amount, $currency),
                                    'transaction_date' => $dateStr,
                                    'formattedDate' => $dateObj->translatedFormat('l, d F Y'),
                                    'note' => $tx->note ?? '',
                                    'summaryTitle' => $primaryTitle,
                                    'walletLabel' => $walletLabel,
                                ],
                            ];
                        });
                    @endphp

                    <!-- Mobile Stacked List Rows -->
                    <ul role="list" class="divide-y divide-emerald-950/10 md:hidden dark:divide-white/10">
                        @foreach ($preparedRecentTransactions as $item)
                            <li class="flex flex-col gap-3 px-4 py-3.5 transition hover:bg-emerald-950/[0.02] dark:hover:bg-white/[0.02]">
                                <div class="flex min-w-0 items-center gap-3.5">
                                    <span
                                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border"
                                        style="background-color: {{ $item['safeColor'] }}1A; border-color: {{ $item['safeColor'] }}38; color: {{ $item['safeColor'] }};"
                                    >
                                        @if ($item['isTransfer'])
                                            <x-nav-icon name="transactions" class="h-5 w-5" />
                                        @else
                                            <x-financial-icon :name="$item['iconName']" class="h-5 w-5" />
                                        @endif
                                    </span>

                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-semibold text-emerald-950 dark:text-emerald-50">
                                            {{ $item['primaryTitle'] }}
                                        </p>

                                        <div class="mt-0.5 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-emerald-900/65 dark:text-emerald-200/70">
                                            <span class="tabular-nums-money">{{ $item['shortDate'] }}</span>
                                            <span aria-hidden="true">•</span>
                                            @if (! $item['isTransfer'])
                                                <span class="max-w-[140px] truncate font-medium">{{ $item['payload']['categoryName'] }}</span>
                                                <span aria-hidden="true">•</span>
                                            @endif
                                            <span class="inline-flex max-w-full items-center truncate rounded-full bg-emerald-950/[0.05] px-2 py-0.5 text-[11px] font-medium dark:bg-white/[0.07]">
                                                {{ $item['walletLabel'] }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between gap-3">
                                    <p class="tabular-nums-money min-w-0 truncate font-mono text-sm font-bold {{ $item['amountColorClass'] }}">
                                        <span x-show="!hideBalances">{{ $item['amountPrefix'] }}{{ $item['formattedAmount'] }}</span>
                                        <span x-cloak x-show="hideBalances">{{ $currency }} •••••</span>
                                    </p>

                                    <div class="flex shrink-0 items-center gap-1.5">
                                        <button
                                            type="button"
                                            @click="$dispatch('open-transaction-detail', @js($item['payload']))"
                                            aria-label="Lihat detail transaksi {{ $item['primaryTitle'] }}"
                                            class="tonal-pill inline-flex min-h-11 min-w-11 items-center justify-center rounded-full px-3.5 text-xs font-semibold text-emerald-900/80 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
                                        >
                                            Detail
                                        </button>

                                        <button
                                            type="button"
                                            @click="$dispatch('open-transaction-edit', @js($item['payload']))"
                                            aria-label="Ubah transaksi {{ $item['primaryTitle'] }}"
                                            class="tonal-pill inline-flex min-h-11 min-w-11 items-center justify-center rounded-full px-3.5 text-xs font-semibold text-emerald-900/80 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
                                        >
                                            Ubah
                                        </button>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Tablet & Desktop Operational Table -->
                    <div class="hidden overflow-x-auto md:block">
                        <table class="w-full border-collapse text-left">
                            <thead>
                                <tr class="border-b border-emerald-950/10 bg-emerald-950/[0.02] text-xs font-semibold uppercase tracking-wide text-emerald-900/65 dark:border-white/10 dark:bg-white/[0.02] dark:text-emerald-200/70">
                                    <th scope="col" class="px-6 py-3">Transaksi</th>
                                    <th scope="col" class="px-4 py-3">Kategori</th>
                                    <th scope="col" class="px-4 py-3">Dompet</th>
                                    <th scope="col" class="px-4 py-3 text-right">Nominal</th>
                                    <th scope="col" class="px-6 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-950/10 text-sm dark:divide-white/10">
                                @foreach ($preparedRecentTransactions as $item)
                                    <tr class="transition hover:bg-emerald-950/[0.02] dark:hover:bg-white/[0.02]">
                                        <td class="px-6 py-3.5">
                                            <div class="flex min-w-0 items-center gap-3">
                                                <span
                                                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl border"
                                                    style="background-color: {{ $item['safeColor'] }}1A; border-color: {{ $item['safeColor'] }}38; color: {{ $item['safeColor'] }};"
                                                >
                                                    @if ($item['isTransfer'])
                                                        <x-nav-icon name="transactions" class="h-5 w-5" />
                                                    @else
                                                        <x-financial-icon :name="$item['iconName']" class="h-5 w-5" />
                                                    @endif
                                                </span>
                                                <div class="min-w-0">
                                                    <p class="max-w-[16rem] truncate font-semibold text-emerald-950 dark:text-emerald-50">
                                                        {{ $item['primaryTitle'] }}
                                                    </p>
                                                    <p class="tabular-nums-money text-xs text-emerald-900/65 dark:text-emerald-200/70">
                                                        {{ $item['shortDate'] }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3.5 text-xs font-medium text-emerald-900/80 dark:text-emerald-100/80">
                                            {{ $item['isTransfer'] ? 'Transfer' : $item['payload']['categoryName'] }}
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <span class="inline-flex max-w-[13rem] items-center truncate rounded-full bg-emerald-950/[0.05] px-2.5 py-1 text-xs font-medium text-emerald-900/80 dark:bg-white/[0.07] dark:text-emerald-100/85">
                                                {{ $item['walletLabel'] }}
                                            </span>
                                        </td>
                                        <td class="tabular-nums-money whitespace-nowrap px-4 py-3.5 text-right font-mono font-bold {{ $item['amountColorClass'] }}">
                                            <span x-show="!hideBalances">{{ $item['amountPrefix'] }}{{ $item['formattedAmount'] }}</span>
                                            <span x-cloak x-show="hideBalances">{{ $currency }} •••••</span>
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-3.5 text-right">
                                            <div class="inline-flex items-center justify-end gap-1.5">
                                                <button
                                                    type="button"
                                                    @click="$dispatch('open-transaction-detail', @js($item['payload']))"
                                                    aria-label="Lihat detail transaksi {{ $item['primaryTitle'] }}"
                                                    class="tonal-pill inline-flex min-h-9 items-center justify-center rounded-full px-3 text-xs font-semibold text-emerald-900/80 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
                                                >
                                                    Detail
                                                </button>

                                                <button
                                                    type="button"
                                                    @click="$dispatch('open-transaction-edit', @js($item['payload']))"
                                                    aria-label="Ubah transaksi {{ $item['primaryTitle'] }}"
                                                    class="tonal-pill inline-flex min-h-9 items-center justify-center rounded-full px-3 text-xs font-semibold text-emerald-900/80 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
                                                >
                                                    Ubah
                                                </button>
                                            </div>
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

    @include('dashboard.partials.transaction-detail-modal')
    @include('transactions.partials.transaction-edit-modal')
    @include('transactions.partials.delete-transaction-modal')
</x-app-layout>
