<x-guest-layout>
    <div class="mb-5">
        <h1 class="font-display text-2xl font-bold leading-[1.18] tracking-tight text-emerald-950 dark:text-emerald-50">
            Verifikasi Email
        </h1>
        <p class="prose-measure mt-2 text-sm text-emerald-950/70 dark:text-emerald-100/75">
            Terima kasih telah mendaftar. Sebelum mulai mencatat, buka tautan verifikasi yang baru saja kami kirim ke email Anda.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm font-medium text-emerald-800 dark:text-emerald-200">
            Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.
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
            <button type="submit" class="inline-flex min-h-11 items-center rounded-full px-3 text-sm font-medium text-emerald-900/75 underline hover:text-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-200/80 dark:hover:text-emerald-200">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
