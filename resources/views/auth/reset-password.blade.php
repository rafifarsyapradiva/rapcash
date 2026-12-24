<x-guest-layout>
    <div class="mb-6">
        <h1 class="font-display text-2xl font-bold leading-[1.18] tracking-tight text-emerald-950 dark:text-emerald-50">
            Atur Ulang Kata Sandi
        </h1>
        <p class="prose-measure mt-1.5 text-sm text-emerald-950/70 dark:text-emerald-100/75">
            Buat kata sandi baru yang kuat untuk mengamankan akun RapCash Anda.
        </p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="mt-1.5 block w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" value="Kata Sandi Baru" />
            <x-text-input id="password" class="mt-1.5 block w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Konfirmasi Kata Sandi" />
            <x-text-input id="password_confirmation" class="mt-1.5 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <x-primary-button class="w-full py-3">
            Simpan Kata Sandi Baru
        </x-primary-button>
    </form>
</x-guest-layout>
