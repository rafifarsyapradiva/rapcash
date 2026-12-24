<x-modal name="delete-transaction-modal" maxWidth="md" labelledBy="delete-transaction-modal-title" focusable>
    <form
        method="POST"
        :action="'{{ url('/transactions') }}/' + transactionId"
        x-data="{
            transactionId: null,
            summaryTitle: '',
            formattedAmount: '',
            walletLabel: '',
            openDelete(detail) {
                this.transactionId = detail.id;
                this.summaryTitle = detail.summaryTitle || 'Transaksi';
                this.formattedAmount = detail.formattedAmount || '';
                this.walletLabel = detail.walletLabel || '';
                $dispatch('open-modal', 'delete-transaction-modal');
            }
        }"
        @open-transaction-delete.window="openDelete($event.detail)"
        class="p-6"
    >
        @csrf
        @method('DELETE')
        <input type="hidden" name="redirect_to" value="{{ request()->getRequestUri() }}">

        <h2 id="delete-transaction-modal-title" class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
            Hapus Transaksi Ini?
        </h2>

        <div class="mt-3 min-w-0 border-y border-emerald-950/10 py-3 dark:border-white/10">
            <p class="break-words text-sm font-semibold text-emerald-950 dark:text-emerald-50" x-text="summaryTitle"></p>
            <p class="mt-0.5 break-words text-xs text-emerald-900/70 dark:text-emerald-200/70" x-text="walletLabel"></p>
            <p class="tabular-nums-money mt-1.5 font-mono text-sm font-bold text-emerald-950 dark:text-emerald-50" x-text="formattedAmount"></p>
        </div>

        <p class="prose-measure mt-3 text-sm text-emerald-900/75 dark:text-emerald-100/75">
            Menghapus transaksi ini akan mengembalikan saldo dompet terkait secara otomatis dan tindakan ini tidak dapat dibatalkan.
        </p>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end sm:gap-2.5">
            <x-secondary-button class="w-full sm:w-auto" @click="$dispatch('close-modal', 'delete-transaction-modal')">
                Batal
            </x-secondary-button>

            <x-danger-button class="w-full sm:w-auto">
                Hapus Transaksi
            </x-danger-button>
        </div>
    </form>
</x-modal>
