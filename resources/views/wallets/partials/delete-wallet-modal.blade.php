<x-modal name="delete-wallet-modal" maxWidth="md" labelledBy="delete-wallet-modal-title" focusable>
    <form
        method="POST"
        :action="'{{ url('/wallets') }}/' + walletId"
        x-data="{
            walletId: null,
            walletName: '',
            transactionsCount: 0,
            openDelete(detail) {
                this.walletId = detail.id;
                this.walletName = detail.name || '';
                this.transactionsCount = Number(detail.transactionsCount || 0);
                $dispatch('open-modal', 'delete-wallet-modal');
            }
        }"
        @open-wallet-delete.window="openDelete($event.detail)"
        class="p-6"
    >
        @csrf
        @method('DELETE')

        <h2 id="delete-wallet-modal-title" class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
            Hapus Dompet <span x-text="walletName"></span>?
        </h2>

        <p class="mt-2 text-sm text-emerald-900/75 dark:text-emerald-100/75">
            Dompet yang sudah dihapus tidak dapat dikembalikan lagi.
        </p>

        <div
            x-show="transactionsCount > 0"
            x-cloak
            class="mt-3 rounded-2xl border border-amber-500/35 bg-amber-500/10 p-3.5 text-xs leading-relaxed text-amber-900 dark:text-amber-200"
        >
            Dompet ini memiliki <strong x-text="transactionsCount"></strong> catatan aktivitas/transfer. Menghapus dompet juga akan menghapus transaksi yang berasal dari dompet ini.
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end sm:gap-2.5">
            <x-secondary-button class="w-full sm:w-auto" @click="$dispatch('close-modal', 'delete-wallet-modal')">
                Batal
            </x-secondary-button>

            <x-danger-button class="w-full sm:w-auto">
                Hapus Dompet
            </x-danger-button>
        </div>
    </form>
</x-modal>
