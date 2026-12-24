<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-display text-2xl font-bold leading-[1.18] tracking-tight text-emerald-950 dark:text-emerald-50">
            Lupa Kata Sandi
        </h1>
        <p class="prose-measure mt-1.5 text-sm text-emerald-950/70 dark:text-emerald-100/75">
            Masukkan alamat email yang terdaftar dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi Anda.
        </p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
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
                placeholder="nama@email.com"
            />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <x-primary-button class="w-full py-3">
            Kirim Tautan Reset
        </x-primary-button>
    </form>

    <p class="mt-6 border-t border-emerald-900/10 pt-5 text-center text-sm text-emerald-950/75 dark:border-white/10 dark:text-emerald-100/75">
        Ingat kata sandi?
        <a href="{{ route('login') }}" class="font-semibold text-emerald-700 hover:text-emerald-600 dark:text-emerald-300 dark:hover:text-emerald-200">
            Kembali ke halaman masuk
        </a>
    </p>
</x-guest-layout>
