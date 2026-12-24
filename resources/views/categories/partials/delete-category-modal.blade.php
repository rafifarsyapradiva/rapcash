<x-modal name="delete-category-modal" maxWidth="md" labelledBy="delete-category-modal-title" focusable>
    <form
        method="POST"
        :action="'{{ url('/categories') }}/' + categoryId"
        x-data="{
            categoryId: null,
            categoryName: '',
            transactionsCount: 0,
            openDelete(detail) {
                this.categoryId = detail.id;
                this.categoryName = detail.name || '';
                this.transactionsCount = Number(detail.transactionsCount || 0);
                $dispatch('open-modal', 'delete-category-modal');
            }
        }"
        @open-category-delete.window="openDelete($event.detail)"
        class="p-6"
    >
        @csrf
        @method('DELETE')

        <h2 id="delete-category-modal-title" class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
            Hapus Kategori <span x-text="categoryName"></span>?
        </h2>

        <p class="mt-2 text-sm text-emerald-900/75 dark:text-emerald-100/75">
            Kategori kustom yang dihapus tidak dapat dikembalikan lagi.
        </p>

        <div
            x-show="transactionsCount > 0"
            x-cloak
            class="mt-3 rounded-2xl border border-amber-500/35 bg-amber-500/10 p-3.5 text-xs leading-relaxed text-amber-900 dark:text-amber-200"
        >
            Kategori ini digunakan oleh <strong x-text="transactionsCount"></strong> transaksi. Transaksi tersebut akan tetap tersimpan tanpa label kategori.
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end sm:gap-2.5">
            <x-secondary-button class="w-full sm:w-auto" @click="$dispatch('close-modal', 'delete-category-modal')">
                Batal
            </x-secondary-button>

            <x-danger-button class="w-full sm:w-auto">
                Hapus Kategori
            </x-danger-button>
        </div>
    </form>
</x-modal>
