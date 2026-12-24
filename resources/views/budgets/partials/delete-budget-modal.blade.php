<x-modal name="delete-budget-modal" maxWidth="md" labelledBy="delete-budget-modal-title" focusable>
    <form
        method="POST"
        :action="'{{ url('/budgets') }}/' + budgetId"
        x-data="{
            budgetId: null,
            categoryName: '',
            formattedLimit: '',
            month: {{ $month }},
            year: {{ $year }},
            openDelete(detail) {
                this.budgetId = detail.id;
                this.categoryName = detail.categoryName || '';
                this.formattedLimit = detail.formattedLimit || '';
                this.month = detail.month || {{ $month }};
                this.year = detail.year || {{ $year }};
                $dispatch('open-modal', 'delete-budget-modal');
            }
        }"
        @open-budget-delete.window="openDelete($event.detail)"
        class="p-6"
    >
        @csrf
        @method('DELETE')
        <input type="hidden" name="month" :value="month">
        <input type="hidden" name="year" :value="year">

        <h2 id="delete-budget-modal-title" class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
            Hapus Anggaran <span x-text="categoryName"></span>?
        </h2>

        <div class="mt-3 border-y border-emerald-950/10 py-3 dark:border-white/10">
            <p class="text-xs text-emerald-900/75 dark:text-emerald-200/75">Batas anggaran periode {{ $periodLabel }}</p>
            <p class="tabular-nums-money mt-1 font-mono text-sm font-bold text-emerald-950 dark:text-emerald-50" x-text="formattedLimit"></p>
        </div>

        <p class="prose-measure mt-3 text-sm text-emerald-900/80 dark:text-emerald-100/80">
            Menghapus anggaran ini tidak akan menghapus transaksi pengeluaran yang sudah tercatat.
        </p>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end sm:gap-2.5">
            <x-secondary-button class="w-full sm:w-auto" @click="$dispatch('close-modal', 'delete-budget-modal')">
                Batal
            </x-secondary-button>

            <x-danger-button class="w-full sm:w-auto">
                Hapus Anggaran
            </x-danger-button>
        </div>
    </form>
</x-modal>
