@php
    $currencyOptions = $currencies ?? \App\Models\User::SUPPORTED_CURRENCIES;
    $existingAvatarUrl = $user->avatarUrl();
@endphp

<section
    x-data="{
        previewUrl: @js($existingAvatarUrl),
        removeAvatar: false,
        fileName: '',
        handleFileChange(event) {
            const file = event.target.files?.[0];
            if (!file) return;
            this.removeAvatar = false;
            this.fileName = file.name;
            this.previewUrl = URL.createObjectURL(file);
        },
        clearAvatar() {
            this.previewUrl = null;
            this.removeAvatar = true;
            this.fileName = '';
            if (this.$refs.avatarInput) {
                this.$refs.avatarInput.value = '';
            }
        }
    }"
>
    <header>
        <h2 class="font-display text-lg font-bold text-emerald-950 dark:text-emerald-50">
            Informasi Profil
        </h2>
        <p class="prose-measure mt-1 text-sm text-emerald-950/70 dark:text-emerald-100/75">
            Perbarui data akun, foto profil, serta mata uang utama untuk tampilan nominal keuangan.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <input type="hidden" name="remove_avatar" :value="removeAvatar ? '1' : '0'">

        <!-- Foto Profil -->
        <div class="flex flex-col gap-4 border-b border-emerald-900/10 pb-5 sm:flex-row sm:items-center dark:border-white/10">
            <div class="relative shrink-0">
                <template x-if="previewUrl">
                    <img
                        :src="previewUrl"
                        alt="{{ $user->name }}"
                        class="aspect-square h-20 w-20 rounded-2xl border border-emerald-500/25 object-cover shadow-sm"
                    />
                </template>
                <template x-if="!previewUrl">
                    <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-emerald-500 font-display text-xl font-bold text-white shadow-emerald-soft">
                        {{ $user->initials() }}
                    </div>
                </template>
            </div>

            <div class="min-w-0 flex-1 space-y-2">
                <div>
                    <x-input-label for="avatar" value="Foto Profil" />
                    <p class="text-xs text-emerald-900/65 dark:text-emerald-200/70">
                        Format JPG, PNG, atau WEBP (maksimal 2 MB).
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2.5">
                    <input
                        id="avatar"
                        x-ref="avatarInput"
                        name="avatar"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="peer sr-only"
                        @change="handleFileChange($event)"
                    />
                    <label
                        for="avatar"
                        class="tonal-pill inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-full px-3.5 py-2 text-xs font-semibold text-emerald-950 hover:border-emerald-500/40 peer-focus-visible:ring-2 peer-focus-visible:ring-emerald-500 dark:text-emerald-50"
                    >
                        <svg class="h-4 w-4 text-emerald-600 dark:text-emerald-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span x-text="previewUrl ? 'Ganti Foto' : 'Unggah Foto'"></span>
                    </label>

                    <button
                        type="button"
                        x-cloak
                        x-show="previewUrl"
                        @click="clearAvatar()"
                        class="inline-flex min-h-11 items-center rounded-full px-3 py-2 text-xs font-semibold text-rose-600 transition hover:bg-rose-500/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-500 dark:text-rose-400"
                    >
                        Hapus Foto
                    </button>

                    <span x-cloak x-show="fileName" x-text="fileName" class="max-w-full truncate text-xs text-emerald-900/70 dark:text-emerald-200/75"></span>
                </div>

                <x-input-error class="mt-1" :messages="$errors->get('avatar')" />
            </div>
        </div>

        <!-- Nama -->
        <div>
            <x-input-label for="name" value="Nama Lengkap" />
            <x-text-input id="name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-1.5" :messages="$errors->get('name')" />
        </div>

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email" class="mt-1.5 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-1.5" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 break-words rounded-xl border border-amber-500/30 bg-amber-500/10 p-3 text-sm text-amber-900 dark:text-amber-200">
                    <p>
                        Alamat email Anda belum terverifikasi.
                        <button form="send-verification" class="font-semibold underline hover:text-amber-700 dark:hover:text-amber-100">
                            Kirim ulang tautan verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1.5 font-medium text-emerald-700 dark:text-emerald-300">
                            Tautan verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <!-- Mata Uang Default -->
        <div>
            <x-input-label for="currency" value="Mata Uang Default" />
            <select id="currency" name="currency" class="glass-input mt-1.5 block w-full font-sans">
                @foreach ($currencyOptions as $code => $label)
                    <option value="{{ $code }}" @selected(old('currency', $user->currency ?? 'IDR') === $code)>
                        {{ $code }} - {{ $label }}
                    </option>
                @endforeach
            </select>
            <p class="mt-1.5 text-xs text-emerald-900/65 dark:text-emerald-200/70">
                Digunakan sebagai mata uang utama di dompet dan laporan (default: IDR).
            </p>
            <x-input-error class="mt-1.5" :messages="$errors->get('currency')" />
        </div>

        <div class="flex items-center gap-4 pt-1">
            <x-primary-button>Simpan Perubahan</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm font-medium text-emerald-700 dark:text-emerald-300"
                >
                    Perubahan tersimpan.
                </p>
            @endif
        </div>
    </form>
</section>
