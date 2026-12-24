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

        <div class="mt-3 rounded-2xl border border-emerald-950/10 bg-white/60 p-3.5 dark:border-white/10 dark:bg-emerald-950/40">
            <p class="text-sm font-semibold text-emerald-950 dark:text-emerald-50" x-text="summaryTitle"></p>
            <p class="mt-0.5 text-xs text-emerald-900/70 dark:text-emerald-200/70" x-text="walletLabel"></p>
            <p class="tabular-nums-money mt-1.5 font-mono text-sm font-bold text-emerald-950 dark:text-emerald-50" x-text="formattedAmount"></p>
        </div>

        <p class="mt-3 text-sm text-emerald-900/75 dark:text-emerald-100/75">
            Menghapus transaksi ini akan mengembalikan saldo dompet terkait secara otomatis dan tindakan ini tidak dapat dibatalkan.
        </p>

        <div class="mt-6 flex justify-end gap-2.5">
            <x-secondary-button @click="$dispatch('close-modal', 'delete-transaction-modal')">
                Batal
            </x-secondary-button>

            <x-danger-button>
                Hapus Transaksi
            </x-danger-button>
        </div>
    </form>
</x-modal>
