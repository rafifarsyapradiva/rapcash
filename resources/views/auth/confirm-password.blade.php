<x-guest-layout>
    <div class="mb-5">
        <h1 class="font-display text-2xl font-bold tracking-tight text-emerald-950 dark:text-emerald-50">
            Konfirmasi Kata Sandi
        </h1>
        <p class="mt-2 text-sm leading-relaxed text-emerald-950/70 dark:text-emerald-100/75">
            Ini adalah area aman. Masukkan kata sandi kamu untuk melanjutkan.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <div>
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="mt-1.5 block w-full" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <x-primary-button class="w-full py-3">
            Konfirmasi
        </x-primary-button>
    </form>
</x-guest-layout>
