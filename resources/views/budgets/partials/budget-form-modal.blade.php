@php
    $isStoreError = $errors->budgetStore->any();
    $isUpdateError = $errors->budgetUpdate->any();
    $initialShow = $isStoreError || $isUpdateError;
    $initialMode = $isUpdateError ? 'edit' : 'create';
    $initialBudgetId = $isUpdateError ? (int) old('_budget_id', 0) : null;
    $activeErrors = $isUpdateError ? $errors->budgetUpdate : $errors->budgetStore;
    $defaultCategoryId = $availableCategoriesPayload->first()['id'] ?? '';
@endphp

<x-modal name="budget-form-modal" :show="$initialShow" maxWidth="lg" labelledBy="budget-form-modal-title" focusable>
    <form
        method="POST"
        :action="mode === 'edit' ? '{{ url('/budgets') }}/' + budgetId : '{{ route('budgets.store') }}'"
        x-data="budgetForm({
            currency: @js($currency),
            categories: @js($availableCategoriesPayload),
            initialMode: @js($initialMode),
            initialBudgetId: @js($initialBudgetId),
            initialCategoryId: @js($initialShow ? old('category_id', $defaultCategoryId) : $defaultCategoryId),
            initialCategoryName: @js($isUpdateError ? old('_category_name', '') : ''),
            initialAmount: @js($initialShow ? old('amount_limit', '') : ''),
            month: @js($month),
            year: @js($year),
        })"
        @open-budget-create.window="openCreate()"
        @open-budget-edit.window="openEdit($event.detail)"
        class="p-5 sm:p-6"
    >
        @csrf
        <template x-if="mode === 'edit'">
            <input type="hidden" name="_method" value="PATCH">
        </template>
        <input type="hidden" name="_budget_id" :value="budgetId ?? ''">
        <input type="hidden" name="_category_name" :value="categoryName">
        <input type="hidden" name="month" :value="month">
        <input type="hidden" name="year" :value="year">
        <input type="hidden" name="amount_limit" :value="rawAmount">

        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <h2 id="budget-form-modal-title" class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                    <span x-text="mode === 'edit' ? 'Ubah Batas Anggaran' : 'Tambah Anggaran Bulanan'"></span>
                </h2>
                <p class="mt-0.5 text-xs text-emerald-900/75 sm:text-sm dark:text-emerald-100/75">
                    Periode {{ $periodLabel }}
                </p>
            </div>

            <button
                type="button"
                @click="$dispatch('close-modal', 'budget-form-modal')"
                aria-label="Tutup modal anggaran"
                class="tonal-pill inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-emerald-900/80 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="mt-5 space-y-4">
            <!-- Kategori Pengeluaran (create) atau Info Kategori (edit) -->
            <div x-show="mode === 'create'">
                <div class="flex items-center justify-between gap-2">
                    <x-input-label for="budget_category_id" value="Kategori Pengeluaran" />
                    <a href="{{ route('categories.index') }}" class="rounded text-xs font-medium text-emerald-700 hover:underline focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-300">
                        Kelola kategori
                    </a>
                </div>

                @if ($availableCategoriesPayload->isEmpty())
                    <p class="mt-2 rounded-2xl border border-emerald-950/10 bg-white/60 p-3.5 text-xs text-emerald-900/80 dark:border-white/10 dark:bg-emerald-950/40 dark:text-emerald-100/80">
                        Semua kategori pengeluaran sudah memiliki anggaran pada periode {{ $periodLabel }}.
                    </p>
                @else
                    <select id="budget_category_id" name="category_id" :disabled="mode !== 'create'" x-model="categoryId" class="glass-input mt-1.5">
                        @foreach ($availableCategoriesPayload as $category)
                            <option value="{{ $category['id'] }}">
                                {{ $category['name'] }}
                            </option>
                        @endforeach
                    </select>
                @endif

                <x-input-error :messages="$activeErrors->get('category_id')" class="mt-1.5" />
            </div>

            <div x-show="mode === 'edit'" x-cloak class="border-y border-emerald-950/10 py-3 dark:border-white/10">
                <p class="text-xs font-medium text-emerald-900/75 dark:text-emerald-200/75">Kategori</p>
                <p class="mt-0.5 font-display text-sm font-bold text-emerald-950 dark:text-emerald-50" x-text="categoryName"></p>
            </div>

            <!-- Batas Nominal -->
            <div>
                <div class="flex items-center justify-between gap-2">
                    <x-input-label for="budget_amount_display" value="Batas Pengeluaran ({{ $currency }})" />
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
                    <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center font-mono text-sm font-bold text-emerald-900/70 dark:text-emerald-200/75">
                        {{ $currency === 'IDR' ? 'Rp' : $currency }}
                    </span>
                    <input
                        id="budget_amount_display"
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
                    @foreach ([100000 => '100 rb', 250000 => '250 rb', 500000 => '500 rb', 1000000 => '1 jt'] as $preset => $label)
                        <button
                            type="button"
                            @click="addQuickAmount({{ $preset }})"
                            class="tonal-pill min-h-11 rounded-full px-3 py-1 font-mono text-xs font-semibold text-emerald-900/85 hover:border-emerald-500/40 hover:text-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:min-h-8 sm:px-2.5 dark:text-emerald-100/85 dark:hover:text-emerald-300"
                        >
                            +{{ $label }}
                        </button>
                    @endforeach
                </div>

                <x-input-error :messages="$activeErrors->get('amount_limit')" class="mt-1.5" />
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-end sm:gap-2.5">
            <x-secondary-button class="w-full sm:w-auto" @click="$dispatch('close-modal', 'budget-form-modal')">
                Batal
            </x-secondary-button>

            <x-primary-button class="w-full sm:w-auto" x-bind:disabled="!canSubmit()">
                <span x-text="mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Anggaran'"></span>
            </x-primary-button>
        </div>
    </form>
</x-modal>
