@php
    $transferError = $errors->walletTransfer->any();
    $defaultSource = $wallets->first()?->id ?? '';
    $defaultTarget = $wallets->skip(1)->first()?->id ?? '';
@endphp

<x-modal name="wallet-transfer-modal" :show="$transferError" maxWidth="lg" labelledBy="wallet-transfer-modal-title" focusable>
    <form
        method="POST"
        action="{{ route('wallets.transfer') }}"
        x-data="{
            wallets: @js($walletsPayload),
            sourceId: String(@js($transferError ? old('source_wallet_id', $defaultSource) : $defaultSource)),
            targetId: String(@js($transferError ? old('target_wallet_id', $defaultTarget) : $defaultTarget)),
            amount: @js($transferError ? old('amount', '') : ''),
            transactionDate: @js($transferError ? old('transaction_date', now()->toDateString()) : now()->toDateString()),
            note: @js($transferError ? old('note', '') : ''),
            openTransfer(detail) {
                if (detail?.sourceId) {
                    this.sourceId = String(detail.sourceId);
                } else if (!this.sourceId && this.wallets.length > 0) {
                    this.sourceId = String(this.wallets[0].id);
                }

                if (!this.targetId || this.targetId === this.sourceId) {
                    const alternative = this.wallets.find(w => String(w.id) !== this.sourceId);
                    this.targetId = alternative ? String(alternative.id) : '';
                }

                $dispatch('open-modal', 'wallet-transfer-modal');
            },
            selectedSource() {
                return this.wallets.find(w => String(w.id) === this.sourceId) || null;
            },
            swapWallets() {
                const prevSource = this.sourceId;
                this.sourceId = this.targetId;
                this.targetId = prevSource;
            }
        }"
        @open-wallet-transfer.window="openTransfer($event.detail)"
        class="p-5 sm:p-6"
    >
        @csrf

        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <h2 id="wallet-transfer-modal-title" class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                    Transfer Antar Dompet
                </h2>
                <p class="prose-measure mt-0.5 text-sm text-emerald-900/70 dark:text-emerald-100/70">
                    Pindahkan saldo antar dompet tanpa tercatat sebagai pemasukan atau pengeluaran baru.
                </p>
            </div>

            <button
                type="button"
                @click="$dispatch('close-modal', 'wallet-transfer-modal')"
                aria-label="Tutup modal transfer"
                class="tonal-pill inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-emerald-900/75 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="mt-5 space-y-4">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-[1fr_auto_1fr] md:items-end">
                <div class="min-w-0">
                    <x-input-label for="transfer_source_wallet_id" value="Dompet Asal" />
                    <select id="transfer_source_wallet_id" name="source_wallet_id" x-model="sourceId" required class="glass-input mt-1.5">
                        @foreach ($wallets as $wallet)
                            <option value="{{ $wallet->id }}">
                                {{ $wallet->name }} ({{ \App\Support\RapCashCatalog::formatMoney($wallet->balance, $user->currency ?? 'IDR') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex justify-center pb-0.5">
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
                    <x-input-label for="transfer_target_wallet_id" value="Dompet Tujuan" />
                    <select id="transfer_target_wallet_id" name="target_wallet_id" x-model="targetId" required class="glass-input mt-1.5">
                        @foreach ($wallets as $wallet)
                            <option value="{{ $wallet->id }}">
                                {{ $wallet->name }} ({{ \App\Support\RapCashCatalog::formatMoney($wallet->balance, $user->currency ?? 'IDR') }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <x-input-error :messages="$errors->walletTransfer->get('source_wallet_id')" />
            <x-input-error :messages="$errors->walletTransfer->get('target_wallet_id')" />

            <p
                x-show="sourceId && targetId && sourceId === targetId"
                x-cloak
                class="rounded-xl border border-amber-500/30 bg-amber-500/10 px-3 py-2 text-xs font-medium text-amber-800 dark:text-amber-200"
            >
                Dompet asal dan dompet tujuan tidak boleh sama.
            </p>

            <div>
                <div class="flex items-center justify-between gap-2">
                    <x-input-label for="transfer_amount" value="Nominal Transfer ({{ $user->currency ?? 'IDR' }})" />
                    <span class="text-xs text-emerald-900/65 dark:text-emerald-200/70" x-show="selectedSource()">
                        Tersedia: <strong class="tabular-nums-money font-mono" x-text="selectedSource()?.formattedBalance"></strong>
                    </span>
                </div>

                <input
                    id="transfer_amount"
                    name="amount"
                    type="number"
                    step="0.01"
                    min="0.01"
                    x-model="amount"
                    required
                    placeholder="50000"
                    class="glass-input tabular-nums-money mt-1.5 font-mono"
                />

                <div class="mt-2 flex flex-wrap gap-1.5">
                    @foreach ([50000 => '50 rb', 100000 => '100 rb', 250000 => '250 rb', 500000 => '500 rb'] as $preset => $label)
                        <button
                            type="button"
                            @click="amount = '{{ $preset }}'"
                            class="tonal-pill min-h-11 rounded-full px-3 py-1 font-mono text-xs font-semibold text-emerald-900/80 hover:border-sky-500/40 hover:text-sky-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 sm:min-h-8 dark:text-emerald-100/80 dark:hover:text-sky-300"
                        >
                            +{{ $label }}
                        </button>
                    @endforeach
                </div>

                <x-input-error :messages="$errors->walletTransfer->get('amount')" class="mt-1.5" />
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="min-w-0">
                    <x-input-label for="transfer_date" value="Tanggal Transfer" />
                    <input
                        id="transfer_date"
                        name="transaction_date"
                        type="date"
                        x-model="transactionDate"
                        class="glass-input mt-1.5"
                    />
                    <x-input-error :messages="$errors->walletTransfer->get('transaction_date')" class="mt-1.5" />
                </div>

                <div class="min-w-0">
                    <x-input-label for="transfer_note" value="Catatan (Opsional)" />
                    <input
                        id="transfer_note"
                        name="note"
                        type="text"
                        maxlength="255"
                        x-model="note"
                        placeholder="Misal: Top up e-wallet"
                        class="glass-input mt-1.5"
                    />
                    <x-input-error :messages="$errors->walletTransfer->get('note')" class="mt-1.5" />
                </div>
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end sm:gap-2.5">
            <x-secondary-button class="w-full sm:w-auto" @click="$dispatch('close-modal', 'wallet-transfer-modal')">
                Batal
            </x-secondary-button>

            <button
                type="submit"
                :disabled="sourceId && targetId && sourceId === targetId"
                class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-full bg-sky-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:-translate-y-0.5 hover:bg-sky-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 disabled:cursor-not-allowed disabled:opacity-50 sm:w-auto"
            >
                Transfer Saldo
            </button>
        </div>
    </form>
</x-modal>
