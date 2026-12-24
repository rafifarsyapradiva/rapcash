<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-display text-2xl font-bold leading-[1.18] tracking-tight text-emerald-950 dark:text-emerald-50">
            Masuk ke RapCash
        </h1>
        <p class="prose-measure mt-1.5 text-sm text-emerald-950/70 dark:text-emerald-100/75">
            Catat pemasukan dan pengeluaran harian Anda dalam hitungan detik.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input
                id="email"
                class="mt-1.5 block w-full"
                type="email"
                name="email"
                :value="old('email')"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@email.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div x-data="{ show: false }">
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Kata Sandi" />
                @if (Route::has('password.request'))
                    <a
                        class="text-xs font-medium text-emerald-700 hover:text-emerald-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 rounded dark:text-emerald-300 dark:hover:text-emerald-200"
                        href="{{ route('password.request') }}"
                    >
                        Lupa kata sandi?
                    </a>
                @endif
            </div>

            <div class="relative mt-1.5">
                <x-text-input
                    id="password"
                    class="block w-full pr-11"
                    ::type="show ? 'text' : 'password'"
                    name="password"
                    required
                    autocomplete="current-password"
                    placeholder="Masukkan kata sandi"
                />
                <button
                    type="button"
                    @click="show = !show"
                    :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                    class="absolute inset-y-0 right-0 flex min-w-11 items-center justify-center rounded-r-xl px-3 text-emerald-900/75 hover:text-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-200/75 dark:hover:text-emerald-200"
                >
                    <svg x-show="!show" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>
                    <svg x-cloak x-show="show" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587a2 2 0 002.828 2.83M9.363 5.365A9.466 9.466 0 0112 5c4.478 0 8.268 2.943 9.542 7a9.74 9.74 0 01-1.918 3.39M6.228 6.228A9.777 9.777 0 002.458 12c1.274 4.057 5.064 7 9.542 7a9.45 9.45 0 004.24-.993" />
                    </svg>
                </button>
            </div>

            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex min-h-11 cursor-pointer items-center gap-2.5">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="h-4 w-4 rounded border-emerald-900/25 text-emerald-500 shadow-sm focus:ring-emerald-500 dark:border-white/20 dark:bg-emerald-950/60"
                >
                <span class="text-sm text-emerald-950/80 dark:text-emerald-100/80">Ingat saya</span>
            </label>
        </div>

        <x-primary-button class="w-full py-3">
            Masuk
        </x-primary-button>
    </form>

    @if (Route::has('register'))
        <p class="mt-6 border-t border-emerald-900/10 pt-5 text-center text-sm text-emerald-950/75 dark:border-white/10 dark:text-emerald-100/75">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-emerald-700 hover:text-emerald-600 dark:text-emerald-300 dark:hover:text-emerald-200">
                Mulai gratis
            </a>
        </p>
    @endif
</x-guest-layout>
