<x-modal name="transaction-detail-modal" maxWidth="md" labelledBy="transaction-detail-modal-title" focusable>
    <div
        x-data="{
            tx: null,
            openDetail(detail) {
                this.tx = detail;
                $dispatch('open-modal', 'transaction-detail-modal');
            },
            editTransaction() {
                if (!this.tx) return;
                const payload = this.tx;
                $dispatch('close-modal', 'transaction-detail-modal');
                $nextTick(() => $dispatch('open-transaction-edit', payload));
            },
            deleteTransaction() {
                if (!this.tx) return;
                const payload = this.tx;
                $dispatch('close-modal', 'transaction-detail-modal');
                $nextTick(() => $dispatch('open-transaction-delete', payload));
            }
        }"
        @open-transaction-detail.window="openDetail($event.detail)"
        class="p-5 sm:p-6"
    >
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 id="transaction-detail-modal-title" class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                        Detail Transaksi
                    </h2>
                    <span
                        x-show="tx"
                        x-text="tx?.typeLabel"
                        :class="{
                            'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300': tx?.type === 'income',
                            'bg-rose-500/15 text-rose-700 dark:text-rose-300': tx?.type === 'expense',
                            'bg-sky-500/15 text-sky-700 dark:text-sky-300': tx?.type === 'transfer',
                        }"
                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold"
                    ></span>
                </div>
                <p class="mt-1 truncate text-sm text-emerald-900/70 dark:text-emerald-100/75" x-text="tx?.summaryTitle"></p>
            </div>

            <button
                type="button"
                @click="$dispatch('close-modal', 'transaction-detail-modal')"
                aria-label="Tutup detail transaksi"
                class="tonal-pill inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-emerald-900/75 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="mt-5 border-y border-emerald-950/10 py-4 dark:border-white/10">
            <p class="text-xs font-medium text-emerald-900/65 dark:text-emerald-200/70">Nominal</p>
            <p
                class="tabular-nums-money mt-1 font-mono text-2xl font-bold tracking-tight sm:text-3xl"
                :class="{
                    'text-emerald-600 dark:text-emerald-400': tx?.type === 'income',
                    'text-rose-600 dark:text-rose-400': tx?.type === 'expense',
                    'text-sky-600 dark:text-sky-400': tx?.type === 'transfer',
                }"
                x-text="(tx?.amountPrefix || '') + (tx?.formattedAmount || '')"
            ></p>
        </div>

        <dl class="mt-4 divide-y divide-emerald-950/10 text-sm dark:divide-white/10">
            <div class="flex items-center justify-between gap-4 py-2.5">
                <dt class="text-emerald-900/65 dark:text-emerald-200/70">Tanggal</dt>
                <dd class="tabular-nums-money font-medium text-emerald-950 dark:text-emerald-50" x-text="tx?.formattedDate"></dd>
            </div>

            <div class="flex items-center justify-between gap-4 py-2.5">
                <dt class="text-emerald-900/65 dark:text-emerald-200/70">Dompet</dt>
                <dd class="text-right font-medium text-emerald-950 dark:text-emerald-50" x-text="tx?.walletLabel"></dd>
            </div>

            <div x-show="tx?.type !== 'transfer'" class="flex items-center justify-between gap-4 py-2.5">
                <dt class="text-emerald-900/65 dark:text-emerald-200/70">Kategori</dt>
                <dd class="text-right font-medium text-emerald-950 dark:text-emerald-50" x-text="tx?.categoryName"></dd>
            </div>

            <div class="flex items-start justify-between gap-4 py-2.5">
                <dt class="shrink-0 text-emerald-900/65 dark:text-emerald-200/70">Catatan</dt>
                <dd class="min-w-0 break-words text-right text-emerald-950/90 dark:text-emerald-100/90" x-text="tx?.note ? tx.note : 'Tidak ada catatan'"></dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-between sm:gap-2.5">
            <button
                type="button"
                @click="deleteTransaction()"
                class="tonal-pill inline-flex min-h-11 w-full items-center justify-center rounded-full px-4 py-2 text-xs font-semibold text-rose-600 hover:border-rose-500/40 hover:bg-rose-500/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 sm:w-auto dark:text-rose-400"
            >
                Hapus
            </button>

            <div class="flex flex-col-reverse gap-2 sm:flex-row sm:items-center">
                <x-secondary-button class="w-full sm:w-auto" @click="$dispatch('close-modal', 'transaction-detail-modal')">
                    Tutup
                </x-secondary-button>

                <button
                    type="button"
                    @click="editTransaction()"
                    class="btn-glass-primary inline-flex min-h-11 w-full items-center justify-center rounded-full px-5 py-2 text-xs font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:w-auto"
                >
                    Ubah Transaksi
                </button>
            </div>
        </div>
    </div>
</x-modal>
