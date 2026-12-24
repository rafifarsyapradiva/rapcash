<button
    type="button"
    x-data
    @click="$dispatch('open-modal', 'quick-add-transaction')"
    aria-label="Tambah transaksi cepat"
    data-rapcash-fab
    class="glass-fab fixed bottom-[calc(6rem+env(safe-area-inset-bottom))] right-4 z-40 inline-flex h-14 w-14 items-center justify-center rounded-full text-white transition-[background-color,transform,box-shadow] duration-150 hover:-translate-y-0.5 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 md:hidden dark:focus-visible:ring-offset-emerald-950"
>
    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
    </svg>
</button>
