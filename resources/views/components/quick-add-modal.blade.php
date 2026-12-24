@php
    $storeErrors = $errors->transactionStore;
    $hasStoreError = $storeErrors->any();
    $walletsPayload = ($quickAddWallets ?? collect())->values();
    $categoriesPayload = ($quickAddCategories ?? collect())->values();
    $currency = $quickAddCurrency ?? 'IDR';
    $defaultWalletId = $walletsPayload->first()['id'] ?? '';
    $defaultTargetId = $walletsPayload->skip(1)->first()['id'] ?? '';
@endphp

<x-modal name="quick-add-transaction" :show="$hasStoreError" maxWidth="lg" labelledBy="quick-add-modal-title" focusable>
    <div
        x-data="transactionForm({
            wallets: @js($walletsPayload),
            categories: @js($categoriesPayload),
            currency: @js($currency),
            initialType: @js($hasStoreError ? old('type', 'expense') : 'expense'),
            initialWalletId: @js($hasStoreError ? old('wallet_id', $defaultWalletId) : $defaultWalletId),
            initialTargetWalletId: @js($hasStoreError ? old('target_wallet_id', $defaultTargetId) : $defaultTargetId),
            initialCategoryId: @js($hasStoreError ? old('category_id', '') : ''),
            initialAmount: @js($hasStoreError ? old('amount', '') : ''),
            initialDate: @js($hasStoreError ? old('transaction_date', now()->toDateString()) : now()->toDateString()),
            initialNote: @js($hasStoreError ? old('note', '') : ''),
        })"
        class="p-5 sm:p-6"
    >
        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <h2 id="quick-add-modal-title" class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                    Catat Transaksi Cepat
                </h2>
                <p class="prose-measure mt-0.5 text-xs text-emerald-900/70 sm:text-sm dark:text-emerald-100/70">
                    Catat pemasukan, pengeluaran, atau transfer dalam hitungan detik.
                </p>
            </div>

            <button
                type="button"
                @click="$dispatch('close-modal', 'quick-add-transaction')"
                aria-label="Tutup modal catat transaksi"
                class="tonal-pill inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-emerald-900/75 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        @if ($walletsPayload->isEmpty())
            <div class="mt-5 rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4 text-center">
                <p class="text-sm font-semibold text-amber-900 dark:text-amber-200">
                    Anda belum memiliki dompet aktif
                </p>
                <p class="mt-1 text-xs text-amber-900/80 dark:text-amber-200/80">
                    Buat dompet terlebih dahulu agar saldo dapat dicatat dan diperbarui otomatis.
                </p>
                @if (Route::has('wallets.index'))
                    <a
                        href="{{ route('wallets.index') }}"
                        class="btn-glass-primary mt-3 inline-flex items-center rounded-full px-4 py-2 text-xs font-semibold text-white"
                    >
                        Kelola Dompet
                    </a>
                @endif
            </div>
        @else
            <form method="POST" action="{{ route('transactions.store') }}" class="mt-4 space-y-4">
                @csrf
                <input type="hidden" name="type" :value="type">
                <input type="hidden" name="amount" :value="rawAmount">
                <input type="hidden" name="category_id" :value="type === 'transfer' ? '' : categoryId">
                <input type="hidden" name="redirect_to" value="{{ request()->getRequestUri() }}">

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

                <!-- Nominal Input with Live Thousand Separator -->
                <div>
                    <div class="flex items-center justify-between gap-2">
                        <x-input-label for="quick_add_amount_display" value="Nominal ({{ $currency }})" />
                        <button
                            type="button"
                            x-show="rawAmount !== ''"
                            x-cloak
                            @click="clearAmount()"
                            class="rounded text-xs font-medium text-emerald-700 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-300"
                        >
                            Reset nominal
                        </button>
                    </div>

                    <div class="relative mt-1.5">
                        <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center font-mono text-sm font-bold text-emerald-900/60 dark:text-emerald-200/70">
                            {{ $currency === 'IDR' ? 'Rp' : $currency }}
                        </span>
                        <input
                            id="quick_add_amount_display"
                            type="text"
                            inputmode="decimal"
                            autocomplete="off"
                            :value="displayAmount"
                            @input="onAmountInput($event)"
                            placeholder="0"
                            required
                            class="glass-input tabular-nums-money pl-12 pr-4 font-mono text-xl font-bold tracking-tight"
                        />
                    </div>

                    <div class="mt-2 flex flex-wrap gap-1.5">
                        @foreach ([10000 => '10 rb', 25000 => '25 rb', 50000 => '50 rb', 100000 => '100 rb'] as $preset => $label)
                            <button
                                type="button"
                                @click="addQuickAmount({{ $preset }})"
                                class="tonal-pill min-h-11 rounded-full px-3 py-1 font-mono text-xs font-semibold text-emerald-900/80 hover:border-emerald-500/40 hover:text-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:min-h-8 sm:px-2.5 dark:text-emerald-100/80 dark:hover:text-emerald-300"
                            >
                                +{{ $label }}
                            </button>
                        @endforeach
                    </div>

                    <x-input-error :messages="$storeErrors->get('amount')" class="mt-1.5" />
                </div>

                <!-- Wallet Selector (Single or Transfer Pair) -->
                <div x-show="type !== 'transfer'" class="space-y-1.5">
                    <div class="flex items-center justify-between gap-2">
                        <x-input-label for="quick_add_wallet_id" value="Dompet" />
                        <span class="text-xs text-emerald-900/65 dark:text-emerald-200/70" x-show="selectedWallet()">
                            Saldo: <strong class="tabular-nums-money font-mono" x-text="selectedWallet()?.formattedBalance"></strong>
                        </span>
                    </div>
                    <select id="quick_add_wallet_id" name="wallet_id" :disabled="type === 'transfer'" x-model="walletId" class="glass-input">
                        @foreach ($walletsPayload as $wallet)
                            <option value="{{ $wallet['id'] }}">
                                {{ $wallet['name'] }} ({{ $wallet['formattedBalance'] }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$storeErrors->get('wallet_id')" />
                </div>

                <div x-show="type === 'transfer'" x-cloak class="space-y-2.5">
                    @if ($walletsPayload->count() < 2)
                        <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-3 text-xs text-amber-900 dark:text-amber-200">
                            Transfer membutuhkan minimal 2 dompet. Tambahkan dompet lain di menu Dompet terlebih dahulu.
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-2.5 md:grid-cols-[1fr_auto_1fr] md:items-end">
                            <div class="min-w-0">
                                <x-input-label for="quick_add_source_wallet" value="Dompet Asal" />
                                <select id="quick_add_source_wallet" name="wallet_id" :disabled="type !== 'transfer'" x-model="walletId" class="glass-input mt-1">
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
                                <x-input-label for="quick_add_target_wallet" value="Dompet Tujuan" />
                                <select id="quick_add_target_wallet" name="target_wallet_id" :disabled="type !== 'transfer'" x-model="targetWalletId" class="glass-input mt-1">
                                    @foreach ($walletsPayload as $wallet)
                                        <option value="{{ $wallet['id'] }}">
                                            {{ $wallet['name'] }} ({{ $wallet['formattedBalance'] }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <p
                            x-show="walletId && targetWalletId && walletId === targetWalletId"
                            class="rounded-xl border border-amber-500/30 bg-amber-500/10 px-3 py-2 text-xs font-medium text-amber-800 dark:text-amber-200"
                        >
                            Dompet asal dan tujuan harus berbeda.
                        </p>
                        <x-input-error :messages="$storeErrors->get('wallet_id')" />
                        <x-input-error :messages="$storeErrors->get('target_wallet_id')" />
                    @endif
                </div>

                <!-- Visual Category Picker (Hidden on Transfer) -->
                <div x-show="type !== 'transfer'">
                    <div class="flex items-center justify-between gap-2">
                        <span class="block text-sm font-medium text-emerald-950/90 dark:text-emerald-100/90">Kategori</span>
                        @if (Route::has('categories.index'))
                            <a href="{{ route('categories.index') }}" class="rounded text-xs font-medium text-emerald-700 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-300">
                                Atur kategori
                            </a>
                        @endif
                    </div>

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

                    <x-input-error :messages="$storeErrors->get('category_id')" class="mt-1.5" />
                </div>

                <!-- Date & Note -->
                <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                    <div class="min-w-0">
                        <div class="flex items-center justify-between gap-2">
                            <x-input-label for="quick_add_date" value="Tanggal" />
                            <div class="flex items-center gap-1.5">
                                <button type="button" @click="setDateOffset(0)" class="rounded px-1 py-0.5 text-[11px] font-semibold text-emerald-700 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-300">
                                    Hari ini
                                </button>
                                <span class="text-emerald-900/40 dark:text-white/25" aria-hidden="true">•</span>
                                <button type="button" @click="setDateOffset(-1)" class="rounded px-1 py-0.5 text-[11px] font-semibold text-emerald-900/80 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-200/80">
                                    Kemarin
                                </button>
                            </div>
                        </div>
                        <input
                            id="quick_add_date"
                            name="transaction_date"
                            type="date"
                            x-model="transactionDate"
                            required
                            class="glass-input mt-1.5"
                        />
                        <x-input-error :messages="$storeErrors->get('transaction_date')" class="mt-1" />
                    </div>

                    <div class="min-w-0">
                        <x-input-label for="quick_add_note" value="Catatan (Opsional)" />
                        <input
                            id="quick_add_note"
                            name="note"
                            type="text"
                            maxlength="255"
                            x-model="note"
                            placeholder="Misal: Beli kopi susu"
                            class="glass-input mt-1.5"
                        />
                        <x-input-error :messages="$storeErrors->get('note')" class="mt-1" />
                    </div>
                </div>

                <div class="flex flex-col-reverse gap-2 pt-2 sm:flex-row sm:items-center sm:justify-end sm:gap-2.5">
                    <x-secondary-button class="w-full sm:w-auto" @click="$dispatch('close-modal', 'quick-add-transaction')">
                        Batal
                    </x-secondary-button>

                    <button
                        type="submit"
                        :disabled="!canSubmit()"
                        :class="{
                            'bg-rose-600 hover:bg-rose-500 focus-visible:ring-rose-500': type === 'expense',
                            'btn-glass-primary focus-visible:ring-emerald-500': type === 'income',
                            'bg-sky-600 hover:bg-sky-500 focus-visible:ring-sky-500': type === 'transfer',
                        }"
                        class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto dark:focus-visible:ring-offset-emerald-950"
                    >
                        <span x-text="type === 'transfer' ? 'Simpan Transfer' : (type === 'income' ? 'Simpan Pemasukan' : 'Simpan Pengeluaran')"></span>
                    </button>
                </div>
            </form>
        @endif
    </div>
</x-modal>
