@php
    $isStoreError = $errors->walletStore->any();
    $isUpdateError = $errors->walletUpdate->any();
    $initialShow = $isStoreError || $isUpdateError;
    $initialMode = $isUpdateError ? 'edit' : 'create';
    $initialId = $isUpdateError ? (int) old('_wallet_id', 0) : null;
    $activeErrors = $isUpdateError ? $errors->walletUpdate : $errors->walletStore;
@endphp

<x-modal name="wallet-form-modal" :show="$initialShow" maxWidth="lg" labelledBy="wallet-form-modal-title" focusable>
    <form
        method="POST"
        :action="mode === 'edit' ? '{{ url('/wallets') }}/' + walletId : '{{ route('wallets.store') }}'"
        x-data="{
            mode: @js($initialMode),
            walletId: @js($initialId),
            name: @js($initialShow ? old('name', '') : ''),
            type: @js($initialShow ? old('type', 'cash') : 'cash'),
            balance: @js($initialShow ? old('balance', '0') : '0'),
            icon: @js($initialShow ? old('icon', 'wallet') : 'wallet'),
            color: @js($initialShow ? old('color', '#10B981') : '#10B981'),
            openCreate() {
                this.mode = 'create';
                this.walletId = null;
                this.name = '';
                this.type = 'cash';
                this.balance = '0';
                this.icon = 'wallet';
                this.color = '#10B981';
                $dispatch('open-modal', 'wallet-form-modal');
            },
            openEdit(detail) {
                this.mode = 'edit';
                this.walletId = detail.id;
                this.name = detail.name || '';
                this.type = detail.type || 'cash';
                this.balance = String(detail.balance ?? 0);
                this.icon = detail.icon || 'wallet';
                this.color = detail.color || '#10B981';
                $dispatch('open-modal', 'wallet-form-modal');
            }
        }"
        @open-wallet-create.window="openCreate()"
        @open-wallet-edit.window="openEdit($event.detail)"
        class="p-5 sm:p-6"
    >
        @csrf
        <template x-if="mode === 'edit'">
            <input type="hidden" name="_method" value="PATCH">
        </template>
        <input type="hidden" name="_wallet_id" :value="walletId ?? ''">
        <input type="hidden" name="icon" :value="icon">
        <input type="hidden" name="color" :value="color">

        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <h2 id="wallet-form-modal-title" class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                    <span x-text="mode === 'edit' ? 'Ubah Informasi Dompet' : 'Tambah Dompet Baru'"></span>
                </h2>
                <p class="prose-measure mt-0.5 text-sm text-emerald-900/70 dark:text-emerald-100/70">
                    Atur nama sumber dana, tipe, saldo, ikon, dan warna kartu dompet Anda.
                </p>
            </div>

            <button
                type="button"
                @click="$dispatch('close-modal', 'wallet-form-modal')"
                aria-label="Tutup modal dompet"
                class="tonal-pill inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-emerald-900/75 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="mt-5 space-y-4">
            <!-- Nama Dompet -->
            <div>
                <x-input-label for="wallet_name" value="Nama Dompet" />
                <input
                    id="wallet_name"
                    name="name"
                    type="text"
                    x-model="name"
                    required
                    maxlength="100"
                    placeholder="Contoh: BCA Utama, Tunai, atau GoPay"
                    class="glass-input mt-1.5"
                />
                <x-input-error :messages="$activeErrors->get('name')" class="mt-1.5" />
            </div>

            <!-- Tipe Dompet -->
            <div>
                <span class="block text-sm font-medium text-emerald-950/90 dark:text-emerald-100/90">Tipe Sumber Dana</span>
                <div class="mt-1.5 grid grid-cols-2 gap-2 sm:grid-cols-4">
                    @foreach ($walletTypes as $walletType)
                        <label
                            class="flex min-h-11 cursor-pointer items-center justify-center rounded-2xl border px-3 py-2 text-xs font-semibold transition focus-within:ring-2 focus-within:ring-emerald-500"
                            :class="type === '{{ $walletType->value }}' ? 'border-emerald-500 bg-emerald-500/15 text-emerald-800 dark:text-emerald-200' : 'border-emerald-950/10 bg-white/50 text-emerald-900/75 hover:border-emerald-500/35 dark:border-white/10 dark:bg-emerald-950/35 dark:text-emerald-100/75'"
                        >
                            <input type="radio" name="type" value="{{ $walletType->value }}" x-model="type" class="sr-only">
                            <span>{{ $walletType->label() }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$activeErrors->get('type')" class="mt-1.5" />
            </div>

            <!-- Saldo -->
            <div>
                <x-input-label for="wallet_balance" value="Saldo ({{ $user->currency ?? 'IDR' }})" />
                <input
                    id="wallet_balance"
                    name="balance"
                    type="number"
                    step="0.01"
                    min="0"
                    x-model="balance"
                    required
                    class="glass-input tabular-nums-money mt-1.5 font-mono"
                />
                <p class="mt-1 text-xs text-emerald-900/65 dark:text-emerald-200/70">
                    Masukkan saldo awal dompet (atau sesuaikan saldo saat mengedit).
                </p>
                <x-input-error :messages="$activeErrors->get('balance')" class="mt-1.5" />
            </div>

            <!-- Pilihan Ikon Visual -->
            <div>
                <span class="block text-sm font-medium text-emerald-950/90 dark:text-emerald-100/90">Ikon Dompet</span>
                <div class="mt-1.5 grid grid-cols-4 gap-2 sm:grid-cols-8">
                    @foreach ($walletIcons as $iconKey => $iconLabel)
                        <button
                            type="button"
                            @click="icon = '{{ $iconKey }}'"
                            :aria-pressed="(icon === '{{ $iconKey }}').toString()"
                            aria-label="Pilih ikon {{ $iconLabel }}"
                            title="{{ $iconLabel }}"
                            class="flex h-11 items-center justify-center rounded-2xl border transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                            :class="icon === '{{ $iconKey }}' ? 'border-emerald-500 bg-emerald-500/15 text-emerald-700 ring-1 ring-emerald-500/35 dark:text-emerald-300' : 'border-emerald-950/10 bg-white/50 text-emerald-900/70 hover:border-emerald-500/35 dark:border-white/10 dark:bg-emerald-950/35 dark:text-emerald-100/70'"
                        >
                            <x-financial-icon :name="$iconKey" class="h-5 w-5" />
                        </button>
                    @endforeach
                </div>
                <x-input-error :messages="$activeErrors->get('icon')" class="mt-1.5" />
            </div>

            <!-- Pilihan Warna -->
            <div>
                <span class="block text-sm font-medium text-emerald-950/90 dark:text-emerald-100/90">Warna Kartu</span>
                <div class="mt-2 flex flex-wrap items-center gap-2">
                    @foreach ($colorPalette as $hex => $colorName)
                        <button
                            type="button"
                            @click="color = '{{ $hex }}'"
                            :aria-pressed="(color === '{{ $hex }}').toString()"
                            aria-label="Pilih warna {{ $colorName }}"
                            title="{{ $colorName }}"
                            style="background-color: {{ $hex }};"
                            class="relative inline-flex h-11 w-11 items-center justify-center rounded-full border-2 border-white shadow-sm transition hover:scale-105 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:h-9 sm:w-9 dark:border-emerald-950"
                            :class="color === '{{ $hex }}' ? 'ring-2 ring-emerald-950 ring-offset-2 dark:ring-white dark:ring-offset-emerald-950' : 'opacity-85 hover:opacity-100'"
                        >
                            <svg x-show="color === '{{ $hex }}'" class="h-4 w-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </button>
                    @endforeach
                </div>
                <x-input-error :messages="$activeErrors->get('color')" class="mt-1.5" />
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end sm:gap-2.5">
            <x-secondary-button class="w-full sm:w-auto" @click="$dispatch('close-modal', 'wallet-form-modal')">
                Batal
            </x-secondary-button>

            <x-primary-button class="w-full sm:w-auto">
                <span x-text="mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Dompet'"></span>
            </x-primary-button>
        </div>
    </form>
</x-modal>
