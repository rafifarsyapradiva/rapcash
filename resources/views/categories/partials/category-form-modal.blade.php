@php
    $isStoreError = $errors->categoryStore->any();
    $isUpdateError = $errors->categoryUpdate->any();
    $initialShow = $isStoreError || $isUpdateError;
    $initialMode = $isUpdateError ? 'edit' : 'create';
    $initialId = $isUpdateError ? (int) old('_category_id', 0) : null;
    $activeErrors = $isUpdateError ? $errors->categoryUpdate : $errors->categoryStore;
@endphp

<x-modal name="category-form-modal" :show="$initialShow" maxWidth="lg" labelledBy="category-form-modal-title" focusable>
    <form
        method="POST"
        :action="mode === 'edit' ? '{{ url('/categories') }}/' + categoryId : '{{ route('categories.store') }}'"
        x-data="{
            mode: @js($initialMode),
            categoryId: @js($initialId),
            name: @js($initialShow ? old('name', '') : ''),
            type: @js($initialShow ? old('type', 'expense') : 'expense'),
            icon: @js($initialShow ? old('icon', 'utensils') : 'utensils'),
            color: @js($initialShow ? old('color', '#F43F5E') : '#F43F5E'),
            openCreate() {
                this.mode = 'create';
                this.categoryId = null;
                this.name = '';
                this.type = 'expense';
                this.icon = 'utensils';
                this.color = '#F43F5E';
                $dispatch('open-modal', 'category-form-modal');
            },
            openEdit(detail) {
                this.mode = 'edit';
                this.categoryId = detail.id;
                this.name = detail.name || '';
                this.type = detail.type || 'expense';
                this.icon = detail.icon || 'tag';
                this.color = detail.color || '#10B981';
                $dispatch('open-modal', 'category-form-modal');
            }
        }"
        @open-category-create.window="openCreate()"
        @open-category-edit.window="openEdit($event.detail)"
        class="p-5 sm:p-6"
    >
        @csrf
        <template x-if="mode === 'edit'">
            <input type="hidden" name="_method" value="PATCH">
        </template>
        <input type="hidden" name="_category_id" :value="categoryId ?? ''">
        <input type="hidden" name="icon" :value="icon">
        <input type="hidden" name="color" :value="color">

        <div class="flex items-start justify-between gap-4">
            <div class="min-w-0">
                <h2 id="category-form-modal-title" class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
                    <span x-text="mode === 'edit' ? 'Ubah Kategori Kustom' : 'Tambah Kategori Baru'"></span>
                </h2>
                <p class="prose-measure mt-0.5 text-sm text-emerald-900/70 dark:text-emerald-100/70">
                    Pilih tipe, ikon visual, dan warna agar transaksi cepat dikenali.
                </p>
            </div>

            <button
                type="button"
                @click="$dispatch('close-modal', 'category-form-modal')"
                aria-label="Tutup modal kategori"
                class="tonal-pill inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-emerald-900/75 hover:border-emerald-500/40 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/80 dark:hover:text-emerald-50"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Live Visual Preview -->
        <div class="mt-4 flex items-center justify-between gap-3 border-y border-emerald-950/10 py-3.5 dark:border-white/10">
            <div class="flex items-center gap-3 min-w-0">
                <span
                    class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl border transition-colors"
                    :style="'background-color: ' + color + '1A; border-color: ' + color + '40; color: ' + color + ';'"
                >
                    @foreach ($categoryIcons as $iconKey => $iconLabel)
                        <span x-show="icon === '{{ $iconKey }}'" x-cloak>
                            <x-financial-icon :name="$iconKey" class="h-5 w-5" />
                        </span>
                    @endforeach
                </span>

                <div class="min-w-0">
                    <p class="truncate text-sm font-bold text-emerald-950 dark:text-emerald-50" x-text="name.trim() || 'Pratinjau Kategori'"></p>
                    <p class="text-xs font-medium text-emerald-900/65 dark:text-emerald-200/70" x-text="type === 'income' ? 'Kategori Pemasukan' : 'Kategori Pengeluaran'"></p>
                </div>
            </div>

            <span class="rounded-full px-2.5 py-1 text-[11px] font-semibold" :class="type === 'income' ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300' : 'bg-rose-500/15 text-rose-700 dark:text-rose-300'" x-text="type === 'income' ? 'Pemasukan' : 'Pengeluaran'"></span>
        </div>

        <div class="mt-4 space-y-4">
            <!-- Tipe Kategori -->
            <div>
                <span class="block text-sm font-medium text-emerald-950/90 dark:text-emerald-100/90">Tipe Kategori</span>
                <div class="mt-1.5 grid grid-cols-2 gap-2">
                    @foreach ($categoryTypes as $categoryType)
                        <label
                            class="flex min-h-11 cursor-pointer items-center justify-center rounded-2xl border px-3 py-2 text-xs font-semibold transition focus-within:ring-2 focus-within:ring-emerald-500"
                            :class="type === '{{ $categoryType->value }}' ? ('{{ $categoryType->value }}' === 'income' ? 'border-emerald-500 bg-emerald-500/15 text-emerald-800 dark:text-emerald-200' : 'border-rose-500 bg-rose-500/15 text-rose-700 dark:text-rose-300') : 'border-emerald-950/10 bg-white/50 text-emerald-900/75 hover:border-emerald-500/35 dark:border-white/10 dark:bg-emerald-950/35 dark:text-emerald-100/75'"
                        >
                            <input type="radio" name="type" value="{{ $categoryType->value }}" x-model="type" class="sr-only">
                            <span>{{ $categoryType->label() }}</span>
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$activeErrors->get('type')" class="mt-1.5" />
            </div>

            <!-- Nama Kategori -->
            <div>
                <x-input-label for="category_name" value="Nama Kategori" />
                <input
                    id="category_name"
                    name="name"
                    type="text"
                    x-model="name"
                    required
                    maxlength="100"
                    placeholder="Contoh: Kopi & Nongkrong, Freelance"
                    class="glass-input mt-1.5"
                />
                <x-input-error :messages="$activeErrors->get('name')" class="mt-1.5" />
            </div>

            <!-- Pilihan Ikon Visual -->
            <div>
                <span class="block text-sm font-medium text-emerald-950/90 dark:text-emerald-100/90">Pilih Ikon Visual</span>
                <div class="mt-1.5 grid max-h-44 grid-cols-5 gap-2 overflow-y-auto pr-1 sm:grid-cols-7">
                    @foreach ($categoryIcons as $iconKey => $iconLabel)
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
                <span class="block text-sm font-medium text-emerald-950/90 dark:text-emerald-100/90">Pilih Warna</span>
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
            <x-secondary-button class="w-full sm:w-auto" @click="$dispatch('close-modal', 'category-form-modal')">
                Batal
            </x-secondary-button>

            <x-primary-button class="w-full sm:w-auto">
                <span x-text="mode === 'edit' ? 'Simpan Perubahan' : 'Simpan Kategori'"></span>
            </x-primary-button>
        </div>
    </form>
</x-modal>
