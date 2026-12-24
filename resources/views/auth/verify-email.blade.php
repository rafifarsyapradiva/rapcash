<x-guest-layout>
    <div class="mb-5">
        <h1 class="font-display text-2xl font-bold tracking-tight text-emerald-950 dark:text-emerald-50">
            Verifikasi Email
        </h1>
        <p class="mt-2 text-sm leading-relaxed text-emerald-950/70 dark:text-emerald-100/75">
            Terima kasih sudah mendaftar! Sebelum mulai mencatat, silakan klik tautan verifikasi yang baru saja kami kirim ke email kamu.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-800 dark:text-emerald-200">
            Tautan verifikasi baru telah dikirim ke alamat email yang kamu daftarkan.
        </div>
    @endif

    <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                Kirim Ulang Verifikasi
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-medium text-emerald-900/75 underline hover:text-emerald-700 focus:outline-none dark:text-emerald-200/80 dark:hover:text-emerald-200">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
