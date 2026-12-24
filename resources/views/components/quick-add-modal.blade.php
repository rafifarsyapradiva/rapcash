<x-modal name="quick-add-transaction" maxWidth="lg" labelledBy="quick-add-modal-title" focusable>
    <div
        x-data="{
            type: 'expense',
            typeOptions: [
                { id: 'expense', label: 'Pengeluaran', activeClass: 'bg-rose-500/15 text-rose-700 ring-1 ring-rose-500/30 dark:text-rose-300' },
                { id: 'income', label: 'Pemasukan', activeClass: 'bg-emerald-500/15 text-emerald-700 ring-1 ring-emerald-500/30 dark:text-emerald-300' },
                { id: 'transfer', label: 'Transfer', activeClass: 'bg-sky-500/15 text-sky-700 ring-1 ring-sky-500/30 dark:text-sky-300' },
            ]
        }"
        class="p-5 sm:p-6"
    >
        <div class="flex items-start justify-between gap-4">
            <div>
                <h2 id="quick-add-modal-title" class="font-display text-lg font-bold tracking-tight text-emerald-950 dark:text-emerald-50">
                    Catat Transaksi Cepat
                </h2>
                <p class="mt-0.5 text-sm text-emerald-900/70 dark:text-emerald-100/70">
                    Pilih jenis catatan untuk pemasukan, pengeluaran, atau transfer antar dompet.
                </p>
            </div>

            <button
                type="button"
                @click="$dispatch('close-modal', 'quick-add-transaction')"
                aria-label="Tutup modal catat transaksi"
                class="glass-pill inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-emerald-900/75 transition hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        @hasSection('quick-add-form')
            <div class="mt-5">
                @yield('quick-add-form')
            </div>
        @else
            <div class="mt-5">
                <div role="tablist" aria-label="Tipe transaksi" class="grid grid-cols-3 gap-1.5 rounded-full border border-emerald-950/10 bg-emerald-950/[0.04] p-1 dark:border-white/10 dark:bg-white/[0.04]">
                    <template x-for="option in typeOptions" :key="option.id">
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="type === option.id"
                            @click="type = option.id"
                            x-text="option.label"
                            :class="type === option.id ? option.activeClass + ' font-semibold shadow-sm' : 'text-emerald-900/70 hover:text-emerald-950 dark:text-emerald-100/70 dark:hover:text-emerald-50'"
                            class="rounded-full px-3 py-2 text-xs transition sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                        ></button>
                    </template>
                </div>

                <div class="mt-4 rounded-2xl border border-emerald-950/10 bg-white/60 p-4 dark:border-white/10 dark:bg-emerald-950/40">
                    <p class="text-sm font-medium text-emerald-950 dark:text-emerald-50">
                        Formulir <span class="lowercase" x-text="typeOptions.find(o => o.id === type)?.label"></span> siap dihubungkan ke modul transaksi.
                    </p>
                    <p class="mt-1 text-xs leading-relaxed text-emerald-900/70 dark:text-emerald-100/70">
                        Input nominal otomatis, pilihan dompet, kategori visual, dan catatan akan aktif setelah modul Manajemen Transaksi terpasang.
                    </p>
                </div>

                <div class="mt-5 flex flex-wrap items-center justify-end gap-2.5">
                    <x-secondary-button @click="$dispatch('close-modal', 'quick-add-transaction')">
                        Tutup
                    </x-secondary-button>

                    <button
                        type="button"
                        @click="
                            $dispatch('close-modal', 'quick-add-transaction');
                            $store.toast.info('Mode cepat ' + (typeOptions.find(o => o.id === type)?.label || 'Transaksi') + ' siap digunakan setelah modul transaksi aktif.', 'Quick Add');
                        "
                        class="btn-glass-primary inline-flex items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold text-white transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-emerald-950"
                    >
                        Simpan Pratinjau
                    </button>
                </div>
            </div>
        @endif
    </div>
</x-modal>
