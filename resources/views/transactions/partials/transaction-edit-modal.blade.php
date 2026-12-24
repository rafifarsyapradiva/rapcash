@php
    $updateErrors = $errors->transactionUpdate;
    $hasUpdateError = $updateErrors->any();
    $initialEditId = $hasUpdateError ? (int) old('_transaction_id', 0) : null;
@endphp

<x-modal name="transaction-edit-modal" :show="$hasUpdateError" maxWidth="lg" labelledBy="transaction-edit-modal-title" focusable>
    <form
        method="POST"
        :action="'{{ url('/transactions') }}/' + transactionId"
        x-data="transactionForm({
            wallets: @js($walletsPayload),
            categories: @js($categoriesPayload),
            currency: @js($currency),
            transactionId: @js($initialEditId),
            initialType: @js($hasUpdateError ? old('type', 'expense') : 'expense'),
            initialWalletId: @js($hasUpdateError ? old('wallet_id', '') : ''),
            initialTargetWalletId: @js($hasUpdateError ? old('target_wallet_id', '') : ''),
            initialCategoryId: @js($hasUpdateError ? old('category_id', '') : ''),
            initialAmount: @js($hasUpdateError ? old('amount', '') : ''),
            initialDate: @js($hasUpdateError ? old('transaction_date', now()->toDateString()) : now()->toDateString()),
            initialNote: @js($hasUpdateError ? old('note', '') : ''),
        })"
        @open-transaction-edit.window="loadTransaction($event.detail); $dispatch('open-modal', 'transaction-edit-modal')"
        class="p-5 sm:p-6"
    >
        @csrf
        @method('PATCH')
        <input type="hidden" name="_transaction_id" :value="transactionId ?? ''">
        <input type="hidden" name="type" :value="type">
        <input type="hidden" name="amount" :value="rawAmount">
        <input type="hidden" name="category_id" :value="type === 'transfer' ? '' : categoryId">
        <input type="hidden" name="redirect_to" value="{{ request()->getRequestUri() }}">

        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <h2 id="transaction-edit-modal-title" class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                    Ubah Transaksi
                </h2>
                <p class="prose-measure mt-0.5 text-xs text-emerald-900/70 sm:text-sm dark:text-emerald-100/70">
                    Perubahan tipe, nominal, atau dompet akan menyinkronkan saldo secara otomatis.
                </p>
            </div>

            <button
                type="button"
                @click="$dispatch('close-modal', 'transaction-edit-modal')"
                aria-label="Tutup modal ubah transaksi"
                class="tonal-pill inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-emerald-900/75 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="mt-4 space-y-4">
            <!-- Type Switcher -->
            <div role="tablist" aria-label="Tipe transaksi" class="grid grid-cols-3 gap-1 rounded-full border border-emerald-950/10 bg-emerald-950/[0.04] p-1 dark:border-white/10 dark:bg-white/[0.04]">
                <button
                    type="button"
                    role="tab"
                    :aria-selected="(type === 'expense').toString()"
                    @click="setType('expense')"
                    :class="type === 'expense' ? 'bg-rose-500 text-white font-semibold shadow-sm' : 'text-emerald-900/75 hover:text-emerald-950 dark:text-emerald-100/75 dark:hover:text-emerald-50'"
                    class="min-h-11 min-w-0 truncate rounded-full px-2 py-1.5 text-xs transition sm:min-h-[38px] sm:px-3 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500"
                >
                    Pengeluaran
                </button>

                <button
                    type="button"
                    role="tab"
                    :aria-selected="(type === 'income').toString()"
                    @click="setType('income')"
                    :class="type === 'income' ? 'bg-emerald-500 text-white font-semibold shadow-sm' : 'text-emerald-900/75 hover:text-emerald-950 dark:text-emerald-100/75 dark:hover:text-emerald-50'"
                    class="min-h-11 min-w-0 truncate rounded-full px-2 py-1.5 text-xs transition sm:min-h-[38px] sm:px-3 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                >
                    Pemasukan
                </button>

                <button
                    type="button"
                    role="tab"
                    :aria-selected="(type === 'transfer').toString()"
                    @click="setType('transfer')"
                    :class="type === 'transfer' ? 'bg-sky-500 text-white font-semibold shadow-sm' : 'text-emerald-900/75 hover:text-emerald-950 dark:text-emerald-100/75 dark:hover:text-emerald-50'"
                    class="min-h-11 min-w-0 truncate rounded-full px-2 py-1.5 text-xs transition sm:min-h-[38px] sm:px-3 sm:text-sm focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500"
                >
                    Transfer
                </button>
            </div>

            <!-- Nominal -->
            <div>
                <x-input-label for="edit_amount_display" value="Nominal ({{ $currency }})" />
                <div class="relative mt-1.5">
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center font-mono text-sm font-bold text-emerald-900/60 dark:text-emerald-200/70">
                        {{ $currency === 'IDR' ? 'Rp' : $currency }}
                    </span>
                    <input
                        id="edit_amount_display"
                        type="text"
                        inputmode="decimal"
                        autocomplete="off"
                        :value="displayAmount"
                        @input="onAmountInput($event)"
                        required
                        class="glass-input tabular-nums-money pl-12 pr-4 font-mono text-xl font-bold tracking-tight"
                    />
                </div>
                <x-input-error :messages="$updateErrors->get('amount')" class="mt-1.5" />
            </div>

            <!-- Wallet Selection -->
            <div x-show="type !== 'transfer'" class="space-y-1.5">
                <x-input-label for="edit_wallet_id" value="Dompet" />
                <select id="edit_wallet_id" name="wallet_id" :disabled="type === 'transfer'" x-model="walletId" class="glass-input">
                    @foreach ($walletsPayload as $wallet)
                        <option value="{{ $wallet['id'] }}">
                            {{ $wallet['name'] }} ({{ $wallet['formattedBalance'] }})
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$updateErrors->get('wallet_id')" />
            </div>

            <div x-show="type === 'transfer'" x-cloak class="space-y-2.5">
                <div class="grid grid-cols-1 gap-2.5 md:grid-cols-[1fr_auto_1fr] md:items-end">
                    <div class="min-w-0">
                        <x-input-label for="edit_source_wallet" value="Dompet Asal" />
                        <select id="edit_source_wallet" name="wallet_id" :disabled="type !== 'transfer'" x-model="walletId" class="glass-input mt-1">
                            @foreach ($walletsPayload as $wallet)
                                <option value="{{ $wallet['id'] }}">
                                    {{ $wallet['name'] }} ({{ $wallet['formattedBalance'] }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-center">
                        <button
                            type="button"
                            @click="swapWallets()"
                            aria-label="Tukar dompet asal dan tujuan"
                            class="tonal-pill inline-flex h-11 w-11 items-center justify-center rounded-full text-sky-600 hover:border-sky-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 dark:text-sky-300"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4M17 8v12m0 0l4-4m-4 4l-4-4" />
                            </svg>
                        </button>
                    </div>

                    <div class="min-w-0">
                        <x-input-label for="edit_target_wallet" value="Dompet Tujuan" />
                        <select id="edit_target_wallet" name="target_wallet_id" :disabled="type !== 'transfer'" x-model="targetWalletId" class="glass-input mt-1">
                            @foreach ($walletsPayload as $wallet)
                                <option value="{{ $wallet['id'] }}">
                                    {{ $wallet['name'] }} ({{ $wallet['formattedBalance'] }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <x-input-error :messages="$updateErrors->get('wallet_id')" />
                <x-input-error :messages="$updateErrors->get('target_wallet_id')" />
            </div>

            <!-- Category Picker -->
            <div x-show="type !== 'transfer'">
                <span class="block text-sm font-medium text-emerald-950/90 dark:text-emerald-100/90">Kategori</span>
                <div class="mt-1.5 grid max-h-40 grid-cols-2 gap-1.5 overflow-y-auto pr-1">
                    @foreach ($categoriesPayload as $category)
                        <button
                            type="button"
                            x-show="type === '{{ $category['type'] }}'"
                            @click="categoryId = '{{ $category['id'] }}'"
                            :aria-pressed="(categoryId === '{{ $category['id'] }}').toString()"
                            :class="categoryId === '{{ $category['id'] }}'
                                ? 'border-emerald-500 bg-emerald-500/15 text-emerald-950 ring-1 ring-emerald-500/35 dark:text-emerald-50'
                                : 'border-emerald-950/10 bg-white/60 text-emerald-900/80 hover:border-emerald-500/35 dark:border-white/10 dark:bg-emerald-950/40 dark:text-emerald-100/80'"
                            class="flex min-h-11 min-w-0 items-center gap-2 rounded-2xl border px-2 py-1.5 text-left text-xs font-semibold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"
                        >
                            <span
                                class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-xl"
                                style="background-color: {{ $category['color'] }}1A; color: {{ $category['color'] }};"
                            >
                                <x-financial-icon :name="$category['icon']" class="h-4 w-4" />
                            </span>
                            <span class="min-w-0 leading-tight break-words">{{ $category['name'] }}</span>
                        </button>
                    @endforeach
                </div>
                <x-input-error :messages="$updateErrors->get('category_id')" class="mt-1.5" />
            </div>

            <!-- Date & Note -->
            <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                <div class="min-w-0">
                    <x-input-label for="edit_transaction_date" value="Tanggal" />
                    <input
                        id="edit_transaction_date"
                        name="transaction_date"
                        type="date"
                        x-model="transactionDate"
                        required
                        class="glass-input mt-1.5"
                    />
                    <x-input-error :messages="$updateErrors->get('transaction_date')" class="mt-1" />
                </div>

                <div class="min-w-0">
                    <x-input-label for="edit_transaction_note" value="Catatan (Opsional)" />
                    <input
                        id="edit_transaction_note"
                        name="note"
                        type="text"
                        maxlength="255"
                        x-model="note"
                        placeholder="Misal: Beli kopi susu"
                        class="glass-input mt-1.5"
                    />
                    <x-input-error :messages="$updateErrors->get('note')" class="mt-1" />
                </div>
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end sm:gap-2.5">
            <x-secondary-button class="w-full sm:w-auto" @click="$dispatch('close-modal', 'transaction-edit-modal')">
                Batal
            </x-secondary-button>

            <x-primary-button class="w-full sm:w-auto" x-bind:disabled="!canSubmit()">
                Simpan Perubahan
            </x-primary-button>
        </div>
    </form>
</x-modal>
