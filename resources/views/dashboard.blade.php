<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="font-display text-xl font-bold tracking-tight text-emerald-950 sm:text-2xl dark:text-emerald-50">
                    Beranda Keuangan
                </h1>
                <p class="mt-0.5 text-sm text-emerald-900/70 dark:text-emerald-100/75">
                    Halo, {{ Auth::user()->name }}. Ringkasan saldo dan arus kas Anda siap dikelola.
                </p>
            </div>

            <button
                type="button"
                x-data
                @click="$dispatch('open-modal', 'quick-add-transaction')"
                class="btn-glass-primary hidden items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:inline-flex"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                </svg>
                <span>Catat Cepat</span>
            </button>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="mx-auto max-w-6xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="glass-card rounded-3xl p-6 sm:p-8">
                <div class="flex flex-wrap items-start justify-between gap-6">
                    <div>
                        <p class="text-sm font-medium text-emerald-900/70 dark:text-emerald-100/75">
                            Total Saldo Gabungan
                        </p>
                        <p class="tabular-nums-money mt-2 font-mono text-3xl font-bold tracking-tight text-emerald-950 sm:text-4xl dark:text-emerald-50">
                            {{ Auth::user()->currency ?? 'IDR' }} 0
                        </p>
                        <p class="mt-2 max-w-xl text-sm text-emerald-900/70 dark:text-emerald-100/75">
                            Kerangka App Shell Material You × Liquid Glass sudah aktif. Mulai dari tombol <span class="font-semibold text-emerald-700 dark:text-emerald-300">+</span> untuk mencoba modal Quick Add atau uji notifikasi global.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <x-secondary-button
                            x-data
                            @click="$store.toast.success('Notifikasi global RapCash aktif dan siap digunakan.', 'Toast Aktif')"
                        >
                            Uji Toast Notifikasi
                        </x-secondary-button>

                        <x-primary-button
                            type="button"
                            x-data
                            @click="$dispatch('open-modal', 'quick-add-transaction')"
                        >
                            Buka Quick Add
                        </x-primary-button>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div class="glass-card rounded-2xl p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-emerald-900/70 dark:text-emerald-100/75">Pemasukan Bulan Ini</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-emerald-500/15 text-emerald-700 dark:text-emerald-300" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m0 0l-6 6m6-6l6 6" />
                            </svg>
                        </span>
                    </div>
                    <p class="tabular-nums-money mt-3 font-mono text-2xl font-bold text-emerald-600 dark:text-emerald-400">
                        {{ Auth::user()->currency ?? 'IDR' }} 0
                    </p>
                </div>

                <div class="glass-card rounded-2xl p-5">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-emerald-900/70 dark:text-emerald-100/75">Pengeluaran Bulan Ini</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-rose-500/15 text-rose-700 dark:text-rose-300" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m0 0l6-6m-6 6l-6-6" />
                            </svg>
                        </span>
                    </div>
                    <p class="tabular-nums-money mt-3 font-mono text-2xl font-bold text-rose-600 dark:text-rose-400">
                        {{ Auth::user()->currency ?? 'IDR' }} 0
                    </p>
                </div>

                <div class="glass-card rounded-2xl p-5 sm:col-span-2 lg:col-span-1">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-emerald-900/70 dark:text-emerald-100/75">Transfer Antar Dompet</span>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-sky-500/15 text-sky-700 dark:text-sky-300" aria-hidden="true">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4" />
                            </svg>
                        </span>
                    </div>
                    <p class="tabular-nums-money mt-3 font-mono text-2xl font-bold text-sky-600 dark:text-sky-400">
                        0 Transaksi
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
