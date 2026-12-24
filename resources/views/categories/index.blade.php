@php
    use App\Enums\CategoryType;
    use App\Support\RapCashCatalog;
@endphp

<x-app-layout title="Manajemen Kategori - RapCash">
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="min-w-0">
                <h1 class="font-display text-xl font-bold leading-[1.18] tracking-tight text-emerald-950 sm:text-2xl dark:text-emerald-50">
                    Manajemen Kategori
                </h1>
                <p class="prose-measure mt-0.5 text-sm text-emerald-900/75 dark:text-emerald-100/75">
                    Atur kategori pemasukan dan pengeluaran lengkap dengan ikon visual serta warna pilihan Anda.
                </p>
            </div>

            <button
                type="button"
                x-data
                @click="$dispatch('open-category-create')"
                class="btn-glass-primary inline-flex min-h-11 items-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-emerald-950"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                <span>Tambah Kategori</span>
            </button>
        </div>
    </x-slot>

    <div
        x-data="{
            activeType: 'all',
            customCounts: {
                all: {{ $customCategories->count() }},
                expense: {{ $customCategories->where('type', CategoryType::Expense)->count() }},
                income: {{ $customCategories->where('type', CategoryType::Income)->count() }},
            },
            defaultCounts: {
                all: {{ $defaultCategories->count() }},
                expense: {{ $defaultCategories->where('type', CategoryType::Expense)->count() }},
                income: {{ $defaultCategories->where('type', CategoryType::Income)->count() }},
            }
        }"
        class="py-6 sm:py-8"
    >
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            <!-- Liquid Glass Filter Switcher -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div role="tablist" aria-label="Filter tipe kategori" class="glass-surface inline-flex max-w-full flex-wrap items-center gap-1 rounded-3xl p-1 sm:rounded-full">
                    <button
                        type="button"
                        role="tab"
                        :aria-selected="(activeType === 'all').toString()"
                        @click="activeType = 'all'"
                        :class="activeType === 'all' ? 'bg-emerald-500 text-white shadow-sm' : 'text-emerald-900/80 hover:text-emerald-950 dark:text-emerald-100/80 dark:hover:text-emerald-50'"
                        class="min-h-11 rounded-full px-4 py-1.5 text-xs font-semibold transition-[color,background-color,transform] duration-150 active:scale-[0.98] sm:min-h-9 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                    >
                        Semua ({{ $categories->count() }})
                    </button>

                    <button
                        type="button"
                        role="tab"
                        :aria-selected="(activeType === 'expense').toString()"
                        @click="activeType = 'expense'"
                        :class="activeType === 'expense' ? 'bg-rose-500 text-white shadow-sm' : 'text-emerald-900/80 hover:text-emerald-950 dark:text-emerald-100/80 dark:hover:text-emerald-50'"
                        class="min-h-11 rounded-full px-4 py-1.5 text-xs font-semibold transition-[color,background-color,transform] duration-150 active:scale-[0.98] sm:min-h-9 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500"
                    >
                        Pengeluaran ({{ $categories->where('type', CategoryType::Expense)->count() }})
                    </button>

                    <button
                        type="button"
                        role="tab"
                        :aria-selected="(activeType === 'income').toString()"
                        @click="activeType = 'income'"
                        :class="activeType === 'income' ? 'bg-emerald-500 text-white shadow-sm' : 'text-emerald-900/80 hover:text-emerald-950 dark:text-emerald-100/80 dark:hover:text-emerald-50'"
                        class="min-h-11 rounded-full px-4 py-1.5 text-xs font-semibold transition-[color,background-color,transform] duration-150 active:scale-[0.98] sm:min-h-9 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                    >
                        Pemasukan ({{ $categories->where('type', CategoryType::Income)->count() }})
                    </button>
                </div>
            </div>

            <!-- Custom User Categories (Flat single-level cards on canvas — no card soup) -->
            <section class="space-y-4" aria-labelledby="custom-categories-heading">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-emerald-950/10 pb-3 dark:border-white/10">
                    <div>
                        <h2 id="custom-categories-heading" class="font-display text-base font-bold text-emerald-950 dark:text-emerald-50">
                            Kategori Kustom Anda
                        </h2>
                        <p class="prose-measure mt-0.5 text-xs text-emerald-900/70 dark:text-emerald-100/70">
                            Kategori pribadi yang dapat diubah atau dihapus kapan saja sesuai kebutuhan Anda.
                        </p>
                    </div>
                    <span class="tonal-pill tabular-nums-money rounded-full px-3 py-1 text-xs font-semibold text-emerald-800 dark:text-emerald-200">
                        {{ $customCategories->count() }} Kustom
                    </span>
                </div>

                @if ($customCategories->isEmpty())
                    <div class="glass-card rounded-3xl p-8 text-center">
                        <p class="text-sm font-semibold text-emerald-950 dark:text-emerald-50">
                            Belum ada kategori kustom
                        </p>
                        <p class="prose-measure mx-auto mt-1 max-w-md text-xs text-emerald-900/70 dark:text-emerald-100/70">
                            Buat kategori khusus seperti Kopi, Freelance, atau Cicilan dengan ikon &amp; warna favorit Anda.
                        </p>
                        <button
                            type="button"
                            @click="$dispatch('open-category-create')"
                            class="tonal-pill mt-4 inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-xs font-semibold text-emerald-800 hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-200"
                        >
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                            </svg>
                            <span>Tambah Kategori Kustom</span>
                        </button>
                    </div>
                @else
                    <div class="grid grid-cols-[repeat(auto-fit,minmax(min(100%,15rem),1fr))] gap-3.5">
                        @foreach ($customCategories as $category)
                            @php
                                $safeColor = RapCashCatalog::safeHexColor($category->color);
                                $iconName = $category->icon ?: 'tag';
                                $categoryData = [
                                    'id' => $category->id,
                                    'name' => $category->name,
                                    'type' => $category->type->value,
                                    'icon' => $iconName,
                                    'color' => $safeColor,
                                    'transactionsCount' => (int) $category->transactions_count,
                                ];
                            @endphp

                            <article
                                x-show="activeType === 'all' || activeType === '{{ $category->type->value }}'"
                                x-transition.opacity.duration.150ms
                                class="glass-card flex min-w-0 items-center justify-between gap-3 rounded-2xl p-4 transition hover:-translate-y-0.5"
                            >
                                <div class="flex min-w-0 items-center gap-3">
                                    <span
                                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border"
                                        style="background-color: {{ $safeColor }}1A; border-color: {{ $safeColor }}3D; color: {{ $safeColor }};"
                                    >
                                        <x-financial-icon :name="$iconName" class="h-5 w-5" />
                                    </span>

                                    <div class="min-w-0">
                                        <h3 class="truncate text-sm font-bold text-emerald-950 dark:text-emerald-50">
                                            {{ $category->name }}
                                        </h3>
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $category->type === CategoryType::Income ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-rose-500/15 text-rose-700 dark:text-rose-300' }}">
                                                {{ $category->type->label() }}
                                            </span>
                                            <span class="tabular-nums-money text-[11px] text-emerald-900/75 dark:text-emerald-200/75">
                                                {{ $category->transactions_count }} transaksi
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex shrink-0 items-center gap-1">
                                    <button
                                        type="button"
                                        @click="$dispatch('open-category-edit', @js($categoryData))"
                                        aria-label="Ubah kategori {{ $category->name }}"
                                        class="tonal-pill inline-flex h-11 w-11 items-center justify-center rounded-full text-emerald-900/80 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:h-9 sm:w-9 dark:text-emerald-100/80 dark:hover:text-emerald-50"
                                    >
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.86 4.49a2.1 2.1 0 012.97 2.97L7.5 19.79 3 21l1.21-4.5L16.86 4.49z" />
                                        </svg>
                                    </button>

                                    <button
                                        type="button"
                                        @click="$dispatch('open-category-delete', @js($categoryData))"
                                        aria-label="Hapus kategori {{ $category->name }}"
                                        class="tonal-pill inline-flex h-11 w-11 items-center justify-center rounded-full text-rose-600 hover:border-rose-500/40 hover:bg-rose-500/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 sm:h-9 sm:w-9 dark:text-rose-400"
                                    >
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" />
                                        </svg>
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div
                        x-cloak
                        x-show="customCounts[activeType] === 0"
                        x-transition.opacity.duration.150ms
                        class="glass-card rounded-3xl p-6 text-center"
                    >
                        <p class="text-sm font-medium text-emerald-950 dark:text-emerald-50">
                            Belum ada kategori kustom untuk tipe ini
                        </p>
                        <p class="prose-measure mx-auto mt-1 text-xs text-emerald-900/75 dark:text-emerald-100/75">
                            Tambahkan kategori kustom baru atau tampilkan seluruh tipe kategori.
                        </p>
                        <div class="mt-3 flex flex-wrap items-center justify-center gap-2">
                            <button
                                type="button"
                                @click="activeType = 'all'"
                                class="tonal-pill inline-flex items-center rounded-full px-3.5 py-1.5 text-xs font-semibold text-emerald-900 hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
                            >
                                Tampilkan Semua
                            </button>
                            <button
                                type="button"
                                @click="$dispatch('open-category-create')"
                                class="btn-glass-primary inline-flex items-center rounded-full px-3.5 py-1.5 text-xs font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                            >
                                Tambah Kategori
                            </button>
                        </div>
                    </div>
                @endif
            </section>

            <!-- System Default Categories (Single card with clean borderless tonal items — no card soup) -->
            <section class="glass-card rounded-3xl p-5 sm:p-6" aria-labelledby="default-categories-heading">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-emerald-950/10 pb-4 dark:border-white/10">
                    <div>
                        <h2 id="default-categories-heading" class="font-display text-base font-bold text-emerald-950 dark:text-emerald-50">
                            Kategori Bawaan Sistem
                        </h2>
                        <p class="prose-measure mt-0.5 text-xs text-emerald-900/70 dark:text-emerald-100/70">
                            Kategori standar RapCash yang langsung tersedia untuk semua pengguna dan bersifat tetap.
                        </p>
                    </div>
                    <span class="tabular-nums-money rounded-full bg-emerald-950/[0.06] px-3 py-1 text-xs font-semibold text-emerald-900/75 dark:bg-white/[0.08] dark:text-emerald-100/80">
                        {{ $defaultCategories->count() }} Bawaan
                    </span>
                </div>

                @if ($defaultCategories->isEmpty())
                    <p class="mt-4 text-sm text-emerald-900/70 dark:text-emerald-100/70">
                        Belum ada kategori bawaan sistem.
                    </p>
                @else
                    <div class="mt-4 grid grid-cols-[repeat(auto-fit,minmax(min(100%,15rem),1fr))] gap-2.5">
                        @foreach ($defaultCategories as $category)
                            @php
                                $safeColor = RapCashCatalog::safeHexColor($category->color);
                                $iconName = $category->icon ?: 'tag';
                            @endphp

                            <article
                                x-show="activeType === 'all' || activeType === '{{ $category->type->value }}'"
                                x-transition.opacity.duration.150ms
                                class="flex min-w-0 items-center justify-between gap-3 rounded-2xl bg-emerald-950/[0.03] p-3 dark:bg-white/[0.04]"
                            >
                                <div class="flex items-center gap-3 min-w-0">
                                    <span
                                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl"
                                        style="background-color: {{ $safeColor }}1A; color: {{ $safeColor }};"
                                    >
                                        <x-financial-icon :name="$iconName" class="h-5 w-5" />
                                    </span>

                                    <div class="min-w-0">
                                        <h3 class="truncate text-sm font-semibold text-emerald-950 dark:text-emerald-50">
                                            {{ $category->name }}
                                        </h3>
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                            <span class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $category->type === CategoryType::Income ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-rose-500/15 text-rose-700 dark:text-rose-300' }}">
                                                {{ $category->type->label() }}
                                            </span>
                                            <span class="rounded-full bg-emerald-950/[0.06] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-emerald-900/75 dark:bg-white/[0.08] dark:text-emerald-200/75">
                                                Bawaan
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div
                        x-cloak
                        x-show="defaultCounts[activeType] === 0"
                        x-transition.opacity.duration.150ms
                        class="mt-4 border-t border-emerald-950/10 pt-5 text-center dark:border-white/10"
                    >
                        <p class="text-sm font-medium text-emerald-950 dark:text-emerald-50">
                            Tidak ada kategori bawaan pada tipe ini
                        </p>
                        <button
                            type="button"
                            @click="activeType = 'all'"
                            class="tonal-pill mt-3 inline-flex items-center rounded-full px-3.5 py-1.5 text-xs font-semibold text-emerald-900 hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
                        >
                            Tampilkan Semua
                        </button>
                    </div>
                @endif
            </section>
        </div>
    </div>

    @include('categories.partials.category-form-modal')
    @include('categories.partials.delete-category-modal')
</x-app-layout>
