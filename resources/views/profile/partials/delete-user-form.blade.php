<section class="space-y-5">
    <header>
        <h2 class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
            Hapus Akun
        </h2>

        <p class="prose-measure mt-1 text-sm text-emerald-950/70 dark:text-emerald-100/75">
            Setelah akun dihapus, seluruh dompet, transaksi, kategori khusus, dan anggaran akan terhapus permanen.
        </p>
    </header>

    <x-danger-button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >Hapus Akun</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" maxWidth="lg" labelledBy="delete-account-modal-title" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 sm:p-8">
            @csrf
            @method('delete')

            <h2 id="delete-account-modal-title" class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                Yakin ingin menghapus akun?
            </h2>

            <p class="mt-2 text-sm text-emerald-950/75 dark:text-emerald-100/75">
                Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun secara permanen.
            </p>

            <div class="mt-5">
                <x-input-label for="delete_account_password" value="Kata Sandi" class="sr-only" />

                <x-text-input
                    id="delete_account_password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full sm:w-3/4"
                    placeholder="Masukkan kata sandi"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
            </div>

            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end sm:gap-3">
                <x-secondary-button class="w-full sm:w-auto" x-on:click="$dispatch('close')">
                    Batal
                </x-secondary-button>

                <x-danger-button class="w-full sm:w-auto">
                    Hapus Permanen
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
