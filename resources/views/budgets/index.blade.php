@php
    use App\Support\RapCashCatalog;

    $availableCategoriesPayload = $availableCategories->map(fn ($category): array => [
        'id' => $category->id,
        'name' => $category->name,
        'icon' => $category->icon ?: 'tag',
        'color' => RapCashCatalog::safeHexColor($category->color, '#10B981'),
    ])->values();

    $attentionCount = $summary['warningCount'] + $summary['exceededCount'];
    $overallProgressWidth = min(100.0, max(0.0, $summary['overallPercentage']));
@endphp

<x-app-layout title="Anggaran Bulanan - RapCash">
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="min-w-0">
                <h1 class="font-display text-xl font-bold leading-[1.18] tracking-tight text-emerald-950 sm:text-2xl dark:text-emerald-50">
                    Anggaran Bulanan
                </h1>
                <p class="prose-measure mt-0.5 text-sm text-emerald-900/75 dark:text-emerald-100/75">
                    Tetapkan batas pengeluaran per kategori untuk {{ $periodLabel }} dan pantau sebelum limit terlewati.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if ($previousMonthCopyableCount > 0)
                    <form method="POST" action="{{ route('budgets.copy-previous') }}">
                        @csrf
                        <input type="hidden" name="month" value="{{ $month }}">
                        <input type="hidden" name="year" value="{{ $year }}">
                        <button
                            type="submit"
                            class="glass-pill inline-flex min-h-11 items-center gap-2 rounded-full px-4 py-2.5 text-xs font-semibold text-emerald-900 transition-[color,background-color,border-color,transform] duration-150 hover:-translate-y-0.5 hover:border-emerald-500/40 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:text-sm dark:text-emerald-100"
                        >
                            <svg class="h-4 w-4 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                <rect x="9" y="9" width="11" height="11" rx="2" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1" />
                            </svg>
                            <span>Salin Bulan Lalu ({{ $previousMonthCopyableCount }})</span>
                        </button>
                    </form>
                @endif

                <button
                    type="button"
                    x-data
                    @click="$dispatch('open-budget-create')"
                    @disabled($availableCategories->isEmpty())
                    class="btn-glass-primary inline-flex min-h-11 items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-white transition-[background-color,transform,opacity] duration-150 hover:-translate-y-0.5 active:scale-[0.98] focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 dark:focus-visible:ring-offset-emerald-950"
                >
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                    </svg>
                    <span>Tambah Anggaran</span>
                </button>
            </div>
        </div>
    </x-slot>

    <div
        x-data="{
            activeStatus: 'all',
            counts: {
                all: {{ $summary['count'] }},
                attention: {{ $attentionCount }},
                safe: {{ $summary['safeCount'] }},
            },
            matchesFilter(status) {
                if (this.activeStatus === 'all') return true;
                if (this.activeStatus === 'attention') return status === 'warning' || status === 'exceeded';
                return status === this.activeStatus;
            }
        }"
        class="py-6 sm:py-8"
    >
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Navigasi Periode Bulan & Filter Status -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="glass-surface inline-flex max-w-full items-center gap-1 rounded-full p-1">
                    <a
                        href="{{ route('budgets.index', ['month' => $prevMonth, 'year' => $prevYear]) }}"
                        aria-label="Bulan sebelumnya ({{ $prevPeriodLabel }})"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-full text-emerald-900/80 transition hover:bg-emerald-950/5 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:h-9 sm:w-9 dark:text-emerald-100/80 dark:hover:bg-white/10 dark:hover:text-emerald-50"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </a>

                    <span class="px-3 font-display text-sm font-bold text-emerald-950 dark:text-emerald-50">
                        {{ $periodLabel }}
                    </span>

                    <a
                        href="{{ route('budgets.index', ['month' => $nextMonth, 'year' => $nextYear]) }}"
                        aria-label="Bulan berikutnya"
                        class="inline-flex h-11 w-11 items-center justify-center rounded-full text-emerald-900/80 transition hover:bg-emerald-950/5 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:h-9 sm:w-9 dark:text-emerald-100/80 dark:hover:bg-white/10 dark:hover:text-emerald-50"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>

                @if ($summary['count'] > 0)
                    <div role="tablist" aria-label="Filter status anggaran" class="glass-surface inline-flex max-w-full flex-wrap items-center gap-1 rounded-3xl p-1 sm:rounded-full">
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(activeStatus === 'all').toString()"
                            @click="activeStatus = 'all'"
                            :class="activeStatus === 'all' ? 'bg-emerald-500 text-white shadow-sm' : 'text-emerald-900/80 hover:text-emerald-950 dark:text-emerald-100/80 dark:hover:text-emerald-50'"
                            class="min-h-11 rounded-full px-3.5 py-1.5 text-xs font-semibold transition-[color,background-color,transform] duration-150 active:scale-[0.98] sm:min-h-9 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                        >
                            Semua ({{ $summary['count'] }})
                        </button>

                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(activeStatus === 'attention').toString()"
                            @click="activeStatus = 'attention'"
                            :class="activeStatus === 'attention' ? 'bg-amber-500 text-white shadow-sm' : 'text-emerald-900/80 hover:text-emerald-950 dark:text-emerald-100/80 dark:hover:text-emerald-50'"
                            class="min-h-11 rounded-full px-3.5 py-1.5 text-xs font-semibold transition-[color,background-color,transform] duration-150 active:scale-[0.98] sm:min-h-9 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"
                        >
                            Perlu Perhatian ({{ $attentionCount }})
                        </button>

                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(activeStatus === 'safe').toString()"
                            @click="activeStatus = 'safe'"
                            :class="activeStatus === 'safe' ? 'bg-emerald-500 text-white shadow-sm' : 'text-emerald-900/80 hover:text-emerald-950 dark:text-emerald-100/80 dark:hover:text-emerald-50'"
                            class="min-h-11 rounded-full px-3.5 py-1.5 text-xs font-semibold transition-[color,background-color,transform] duration-150 active:scale-[0.98] sm:min-h-9 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                        >
                            Aman ({{ $summary['safeCount'] }})
                        </button>
                    </div>
                @endif
            </div>

            <!-- Kartu Ringkasan Anggaran -->
            <section aria-label="Ringkasan anggaran {{ $periodLabel }}" class="grid gap-4 sm:grid-cols-3">
                <article class="glass-card min-w-0 rounded-2xl p-5">
                    <p class="text-xs font-medium text-emerald-900/75 sm:text-sm dark:text-emerald-100/80">
                        Total Batas Anggaran
                    </p>
                    <p class="tabular-nums-money mt-2 font-mono text-2xl font-bold tracking-tight text-emerald-950 dark:text-emerald-50">
                        {{ RapCashCatalog::formatMoney($summary['totalLimit'], $currency) }}
                    </p>
                    <p class="mt-1 text-xs text-emerald-900/75 dark:text-emerald-200/75">
                        <span class="tabular-nums-money">{{ $summary['count'] }}</span> kategori dianggarkan
                    </p>
                </article>

                <article class="glass-card min-w-0 rounded-2xl p-5">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-xs font-medium text-emerald-900/75 sm:text-sm dark:text-emerald-100/80">
                            Total Terpakai
                        </p>
                        @if ($summary['count'] > 0)
                            <span class="tabular-nums-money rounded-full px-2.5 py-0.5 font-mono text-xs font-bold {{ $summary['overallPercentage'] > 100 ? 'bg-rose-500/15 text-rose-700 dark:text-rose-300' : ($summary['overallPercentage'] >= 80 ? 'bg-amber-500/15 text-amber-800 dark:text-amber-300' : 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300') }}">
                                {{ number_format($summary['overallPercentage'], 1, ',', '.') }}%
                            </span>
                        @endif
                    </div>
                    <p class="tabular-nums-money mt-2 break-words font-mono text-2xl font-bold tracking-tight text-emerald-950 dark:text-emerald-50">
                        {{ RapCashCatalog::formatMoney($summary['totalSpent'], $currency) }}
                    </p>
                    <div class="mt-2.5 h-2 w-full overflow-hidden rounded-full bg-emerald-950/10 dark:bg-white/10" role="progressbar" aria-valuenow="{{ min(100, (int) round($summary['overallPercentage'])) }}" aria-valuemin="0" aria-valuemax="100" aria-label="Total pemakaian anggaran bulan {{ $periodLabel }}">
                        <div
                            class="h-full rounded-full transition-[width] duration-300 {{ $summary['overallPercentage'] > 100 ? 'bg-rose-500' : ($summary['overallPercentage'] >= 80 ? 'bg-amber-500' : 'bg-emerald-500') }}"
                            style="width: {{ $overallProgressWidth }}%;"
                        ></div>
                    </div>
                </article>

                <article class="glass-card min-w-0 rounded-2xl p-5">
                    <p class="text-xs font-medium text-emerald-900/75 sm:text-sm dark:text-emerald-100/80">
                        {{ $summary['totalRemaining'] >= 0 ? 'Sisa Anggaran' : 'Kelebihan Pengeluaran' }}
                    </p>
                    <p class="tabular-nums-money mt-2 font-mono text-2xl font-bold tracking-tight {{ $summary['totalRemaining'] >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">
                        {{ RapCashCatalog::formatMoney(abs($summary['totalRemaining']), $currency) }}
                    </p>
                    <p class="mt-1 text-xs font-medium {{ $attentionCount > 0 ? 'text-amber-700 dark:text-amber-300' : 'text-emerald-900/75 dark:text-emerald-200/75' }}">
                        @if ($attentionCount > 0)
                            <span class="tabular-nums-money">{{ $attentionCount }}</span> kategori mencapai atau melewati 80% batas
                        @else
                            Semua kategori berada di batas aman
                        @endif
                    </p>
                </article>
            </section>

            <!-- Banner Peringatan Amber saat mendekati atau melebihi limit -->
            @if ($attentionCount > 0)
                <section
                    role="status"
                    aria-label="Peringatan batas anggaran"
                    class="rounded-3xl border border-amber-500/35 bg-amber-500/10 p-4 sm:p-5 dark:border-amber-400/30 dark:bg-amber-500/15"
                >
                    <div class="flex items-start gap-3.5">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-amber-500 text-white shadow-sm" aria-hidden="true">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                            </svg>
                        </span>

                        <div class="min-w-0 flex-1">
                            <h2 class="font-display text-sm font-bold text-amber-950 sm:text-base dark:text-amber-100">
                                Peringatan Batas Anggaran
                            </h2>
                            <p class="prose-measure mt-0.5 text-xs text-amber-900/90 sm:text-sm dark:text-amber-100/85">
                                @if ($summary['exceededCount'] > 0 && $summary['warningCount'] > 0)
                                    {{ $summary['exceededCount'] }} kategori telah melebihi batas bulanan dan {{ $summary['warningCount'] }} kategori mendekati batas (80% atau lebih).
                                @elseif ($summary['exceededCount'] > 0)
                                    {{ $summary['exceededCount'] }} kategori telah melebihi batas anggaran {{ $periodLabel }}. Pertimbangkan untuk meninjau pengeluaran kategori terkait.
                                @else
                                    {{ $summary['warningCount'] }} kategori sudah mencapai 80% atau lebih dari batas anggaran {{ $periodLabel }}.
                                @endif
                            </p>
                        </div>
                    </div>
                </section>
            @endif

            <!-- Daftar Anggaran per Kategori -->
            @if ($summary['count'] === 0)
                <div class="glass-card rounded-3xl p-10 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-300">
                        <x-nav-icon name="budgets" class="h-7 w-7" />
                    </div>
                    <h2 class="mt-4 font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                        Belum ada anggaran untuk {{ $periodLabel }}
                    </h2>
                    <p class="prose-measure mx-auto mt-1 max-w-md text-sm text-emerald-900/75 dark:text-emerald-100/75">
                        Tetapkan batas pengeluaran per kategori agar pengeluaran harian tetap terkendali sepanjang bulan.
                    </p>
                    <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
                        <button
                            type="button"
                            @click="$dispatch('open-budget-create')"
                            class="btn-glass-primary inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                        >
                            Tambah Anggaran Pertama
                        </button>

                        @if ($previousMonthCopyableCount > 0)
                            <form method="POST" action="{{ route('budgets.copy-previous') }}">
                                @csrf
                                <input type="hidden" name="month" value="{{ $month }}">
                                <input type="hidden" name="year" value="{{ $year }}">
                                <button
                                    type="submit"
                                    class="glass-pill inline-flex items-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold text-emerald-900 transition hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
                                >
                                    Salin dari {{ $prevPeriodLabel }}
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @else
                <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,19rem),1fr))] gap-4">
                    @foreach ($budgetItems as $item)
                        @php
                            $isWarning = $item['status'] === 'warning';
                            $isExceeded = $item['status'] === 'exceeded';
                            $barClass = $isExceeded ? 'bg-rose-500' : ($isWarning ? 'bg-amber-500' : 'bg-emerald-500');
                            $badgeClass = $isExceeded
                                ? 'bg-rose-500/15 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300'
                                : ($isWarning
                                    ? 'bg-amber-500/15 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300'
                                    : 'bg-emerald-500/15 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300');
                            $cardBorderClass = $isExceeded
                                ? 'border-rose-500/30 dark:border-rose-400/25'
                                : ($isWarning
                                    ? 'border-amber-500/35 dark:border-amber-400/30'
                                    : '');

                            $modalPayload = [
                                'id' => $item['id'],
                                'categoryId' => $item['categoryId'],
                                'categoryName' => $item['categoryName'],
                                'categoryIcon' => $item['categoryIcon'],
                                'categoryColor' => $item['categoryColor'],
                                'limit' => $item['limit'],
                                'formattedLimit' => RapCashCatalog::formatMoney($item['limit'], $currency),
                                'month' => $item['month'],
                                'year' => $item['year'],
                            ];
                        @endphp

                        <article
                            x-show="matchesFilter('{{ $item['status'] }}')"
                            x-transition.opacity.duration.150ms
                            class="glass-card flex min-w-0 flex-col justify-between rounded-3xl p-5 transition-[transform,border-color] duration-150 hover:-translate-y-0.5 {{ $cardBorderClass }}"
                        >
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <span
                                            class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border"
                                            style="background-color: {{ $item['categoryColor'] }}1A; border-color: {{ $item['categoryColor'] }}3D; color: {{ $item['categoryColor'] }};"
                                        >
                                            <x-financial-icon :name="$item['categoryIcon']" class="h-5 w-5" />
                                        </span>

                                        <div class="min-w-0">
                                            <h2 class="truncate font-display text-base font-bold text-emerald-950 dark:text-emerald-50">
                                                {{ $item['categoryName'] }}
                                            </h2>
                                            <p class="text-xs text-emerald-900/75 dark:text-emerald-200/75">
                                                Batas: <span class="tabular-nums-money font-mono font-semibold">{{ RapCashCatalog::formatMoney($item['limit'], $currency) }}</span>
                                            </p>
                                        </div>
                                    </div>

                                    <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold {{ $badgeClass }}">
                                        @if ($isWarning || $isExceeded)
                                            <svg class="h-3.5 w-3.5 {{ $isExceeded ? 'text-amber-500 dark:text-amber-300' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                                            </svg>
                                        @endif
                                        <span>{{ $item['statusLabel'] }}</span>
                                    </span>
                                </div>

                                <div class="mt-4">
                                    <div class="flex items-baseline justify-between gap-2 text-xs">
                                        <span class="text-emerald-900/75 dark:text-emerald-200/75">
                                            Terpakai:
                                            <strong class="tabular-nums-money font-mono text-sm text-emerald-950 dark:text-emerald-50">
                                                {{ RapCashCatalog::formatMoney($item['spent'], $currency) }}
                                            </strong>
                                        </span>

                                        <span class="tabular-nums-money font-mono text-xs font-bold {{ $isExceeded ? 'text-rose-600 dark:text-rose-400' : ($isWarning ? 'text-amber-700 dark:text-amber-300' : 'text-emerald-700 dark:text-emerald-300') }}">
                                            {{ number_format($item['percentage'], 1, ',', '.') }}%
                                        </span>
                                    </div>

                                    <div
                                        class="mt-2 h-2.5 w-full overflow-hidden rounded-full bg-emerald-950/10 dark:bg-white/10"
                                        role="progressbar"
                                        aria-valuenow="{{ min(100, (int) round($item['percentage'])) }}"
                                        aria-valuemin="0"
                                        aria-valuemax="100"
                                        aria-label="Progres anggaran {{ $item['categoryName'] }}"
                                    >
                                        <div
                                            class="h-full rounded-full transition-[width] duration-300 {{ $barClass }}"
                                            style="width: {{ $item['progressWidth'] }}%;"
                                        ></div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2 border-t border-emerald-950/10 pt-3.5 dark:border-white/10">
                                @if ($isExceeded)
                                    <span class="text-xs font-semibold text-rose-600 dark:text-rose-400">
                                        Melebihi <span class="tabular-nums-money font-mono">{{ RapCashCatalog::formatMoney($item['overAmount'], $currency) }}</span>
                                    </span>
                                @else
                                    <span class="text-xs text-emerald-900/75 dark:text-emerald-200/75">
                                        Sisa <strong class="tabular-nums-money font-mono text-emerald-950 dark:text-emerald-50">{{ RapCashCatalog::formatMoney($item['remaining'], $currency) }}</strong>
                                    </span>
                                @endif

                                <div class="flex items-center gap-1.5">
                                    <button
                                        type="button"
                                        @click="$dispatch('open-budget-edit', @js($modalPayload))"
                                        aria-label="Ubah batas anggaran {{ $item['categoryName'] }}"
                                        class="tonal-pill inline-flex min-h-11 items-center justify-center rounded-full px-3.5 text-xs font-semibold text-emerald-900/85 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:min-h-9 sm:px-3 dark:text-emerald-100/85 dark:hover:text-emerald-50"
                                    >
                                        Ubah Batas
                                    </button>

                                    <button
                                        type="button"
                                        @click="$dispatch('open-budget-delete', @js($modalPayload))"
                                        aria-label="Hapus anggaran {{ $item['categoryName'] }}"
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

                <!-- Filtered Empty State -->
                <div
                    x-cloak
                    x-show="(activeStatus === 'attention' && counts.attention === 0) || (activeStatus === 'safe' && counts.safe === 0)"
                    x-transition.opacity.duration.150ms
                    class="glass-card rounded-3xl p-8 text-center"
                >
                    <p class="font-display text-base font-bold text-emerald-950 dark:text-emerald-50" x-text="activeStatus === 'attention' ? 'Tidak ada kategori yang mendekati atau melebihi batas' : 'Belum ada kategori dengan status aman'"></p>
                    <p class="prose-measure mx-auto mt-1 text-sm text-emerald-900/75 dark:text-emerald-100/75">
                        Ubah filter status untuk melihat seluruh anggaran bulan {{ $periodLabel }}.
                    </p>
                    <button
                        type="button"
                        @click="activeStatus = 'all'"
                        class="tonal-pill mt-4 inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold text-emerald-900 hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
                    >
                        Tampilkan Semua Anggaran
                    </button>
                </div>
            @endif
        </div>
    </div>

    @include('budgets.partials.budget-form-modal', ['availableCategoriesPayload' => $availableCategoriesPayload])
    @include('budgets.partials.delete-budget-modal')
</x-app-layout>
