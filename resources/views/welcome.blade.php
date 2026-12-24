<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="RapCash — Catat pemasukan, pengeluaran, dan transfer antar dompet dalam hitungan detik dengan tampilan modern yang rapi dan ringan.">

        <title>{{ config('app.name', 'RapCash') }} — Catat Keuangan Harian dalam Hitungan Detik</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

        <x-theme-init />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="mesh-canvas min-h-screen overflow-x-hidden">
        <!-- Top Navigation -->
        <header class="sticky top-0 z-30 px-4 pt-4 sm:px-6 lg:px-8">
            <div class="glass-surface mx-auto flex max-w-6xl items-center justify-between rounded-2xl px-4 py-3 sm:px-6">
                <a href="{{ url('/') }}" class="flex items-center gap-3 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 rounded-xl">
                    <x-application-logo class="h-9 w-9 shrink-0 shadow-emerald-soft rounded-xl" />
                    <span class="font-display text-lg font-bold tracking-tight text-emerald-950 dark:text-emerald-50">
                        RapCash
                    </span>
                </a>

                <nav aria-label="Navigasi utama" class="flex items-center gap-2 sm:gap-3">
                    <button
                        type="button"
                        x-data
                        @click="$store.theme.toggle()"
                        :aria-label="$store.theme.dark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                        class="glass-pill inline-flex h-10 w-10 items-center justify-center rounded-xl text-emerald-900 transition hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
                    >
                        <svg x-show="!$store.theme.dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3a7 7 0 009.79 9.79z" />
                        </svg>
                        <svg x-cloak x-show="$store.theme.dark" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <circle cx="12" cy="12" r="4" />
                            <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32l1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41m11.32-11.32l1.41-1.41" />
                        </svg>
                    </button>

                    @if (Route::has('login'))
                        @auth
                            <a
                                href="{{ route('dashboard') }}"
                                class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white shadow-emerald-soft transition hover:bg-emerald-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2"
                            >
                                <span>Buka Dashboard</span>
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
                                </svg>
                            </a>
                        @else
                            <a
                                href="{{ route('login') }}"
                                class="rounded-xl px-3.5 py-2 text-sm font-semibold text-emerald-900 transition hover:bg-emerald-500/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
                            >
                                Masuk
                            </a>

                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex items-center rounded-xl bg-emerald-500 px-4 py-2.5 text-sm font-semibold text-white shadow-emerald-soft transition hover:bg-emerald-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2"
                                >
                                    Mulai Gratis
                                </a>
                            @endif
                        @endauth
                    @endif
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-6xl px-4 pb-20 pt-10 sm:px-6 sm:pt-14 lg:px-8 lg:pt-20">
            <!-- Hero Section -->
            <section class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-6">
                    <h1 class="font-display text-4xl font-extrabold leading-[1.1] tracking-[-0.03em] text-emerald-950 sm:text-5xl lg:text-[3.5rem] dark:text-emerald-50">
                        Catat uang harian dalam hitungan detik.
                    </h1>

                    <p class="mt-5 max-w-xl text-base leading-relaxed text-emerald-950/75 sm:text-lg dark:text-emerald-100/80">
                        RapCash membantu siapa saja memantau pemasukan, pengeluaran, dan transfer antar dompet secara instan tanpa istilah akuntansi yang rumit.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-3.5">
                        @auth
                            <a
                                href="{{ route('dashboard') }}"
                                class="inline-flex items-center gap-2 rounded-2xl bg-emerald-500 px-6 py-3.5 text-sm font-semibold text-white shadow-emerald-soft transition hover:bg-emerald-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2"
                            >
                                <span>Masuk ke Dashboard</span>
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
                                </svg>
                            </a>
                        @else
                            @if (Route::has('register'))
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex items-center gap-2 rounded-2xl bg-emerald-500 px-6 py-3.5 text-sm font-semibold text-white shadow-emerald-soft transition hover:bg-emerald-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2"
                                >
                                    <span>Mulai Gratis</span>
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6" />
                                    </svg>
                                </a>
                            @endif

                            @if (Route::has('login'))
                                <a
                                    href="{{ route('login') }}"
                                    class="glass-pill inline-flex items-center rounded-2xl px-6 py-3.5 text-sm font-semibold text-emerald-950 transition hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-50"
                                >
                                    Sudah punya akun? Masuk
                                </a>
                            @endif
                        @endauth
                    </div>

                    <dl class="mt-9 grid max-w-lg grid-cols-3 gap-4 border-t border-emerald-900/10 pt-6 dark:border-white/10">
                        <div>
                            <dt class="text-xs font-medium text-emerald-900/65 dark:text-emerald-200/70">Kecepatan catat</dt>
                            <dd class="tabular-nums-money mt-1 font-mono text-base font-bold text-emerald-950 sm:text-lg dark:text-emerald-50">&lt; 10 dtk</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-emerald-900/65 dark:text-emerald-200/70">Kategori awal</dt>
                            <dd class="tabular-nums-money mt-1 font-mono text-base font-bold text-emerald-950 sm:text-lg dark:text-emerald-50">13 siap pakai</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-emerald-900/65 dark:text-emerald-200/70">Biaya</dt>
                            <dd class="tabular-nums-money mt-1 font-mono text-base font-bold text-emerald-600 sm:text-lg dark:text-emerald-400">Rp 0</dd>
                        </div>
                    </dl>
                </div>

                <!-- Interactive 3D Liquid Glass Stage with Static Fallback -->
                <div class="lg:col-span-6">
                    <div
                        data-rapcash-hero-3d
                        data-three-state="loading"
                        class="group relative mx-auto flex min-h-[320px] w-full max-w-[520px] items-center justify-center overflow-hidden rounded-3xl glass-surface p-5 sm:min-h-[370px] sm:p-7"
                    >
                        <!-- Three.js Canvas (lazy-loaded) -->
                        <canvas
                            data-hero-canvas
                            aria-hidden="true"
                            class="pointer-events-none absolute inset-0 h-full w-full opacity-0 transition-opacity duration-500 group-data-[three-state=ready]:pointer-events-auto group-data-[three-state=ready]:opacity-100"
                        ></canvas>

                        <!-- Static Liquid Glass Fallback Card (visible immediately and on low-power / no-WebGL) -->
                        <div
                            data-hero-fallback
                            class="relative z-10 w-full max-w-md transition-opacity duration-500 group-data-[three-state=ready]:pointer-events-none group-data-[three-state=ready]:opacity-0"
                        >
                            <div class="glass-card relative overflow-hidden rounded-3xl p-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2.5">
                                        <x-application-logo class="h-8 w-8 rounded-lg" />
                                        <span class="font-display text-base font-bold text-emerald-950 dark:text-emerald-50">RapCash</span>
                                    </div>
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-200">
                                        Dompet Aktif
                                    </span>
                                </div>

                                <div class="mt-7">
                                    <p class="text-xs font-medium text-emerald-900/70 dark:text-emerald-200/70">Total Saldo Gabungan</p>
                                    <p class="tabular-nums-money mt-1 font-mono text-3xl font-bold tracking-tight text-emerald-950 sm:text-4xl dark:text-emerald-50">
                                        Rp 4.850.000
                                    </p>
                                </div>

                                <div class="mt-6 grid grid-cols-2 gap-3">
                                    <div class="rounded-2xl bg-emerald-500/10 px-3.5 py-2.5 dark:bg-emerald-500/15">
                                        <span class="text-[11px] font-medium text-emerald-800 dark:text-emerald-200">Pemasukan</span>
                                        <p class="tabular-nums-money mt-0.5 font-mono text-sm font-semibold text-emerald-700 dark:text-emerald-300">+Rp 6.200.000</p>
                                    </div>
                                    <div class="rounded-2xl bg-rose-500/10 px-3.5 py-2.5 dark:bg-rose-500/15">
                                        <span class="text-[11px] font-medium text-rose-800 dark:text-rose-200">Pengeluaran</span>
                                        <p class="tabular-nums-money mt-0.5 font-mono text-sm font-semibold text-rose-600 dark:text-rose-300">-Rp 1.350.000</p>
                                    </div>
                                </div>

                                <div class="mt-5 flex flex-wrap gap-2">
                                    <span class="rounded-full border border-emerald-900/10 bg-white/70 px-3 py-1 text-xs font-medium text-emerald-900 dark:border-white/10 dark:bg-emerald-950/60 dark:text-emerald-100">Tunai</span>
                                    <span class="rounded-full border border-emerald-900/10 bg-white/70 px-3 py-1 text-xs font-medium text-emerald-900 dark:border-white/10 dark:bg-emerald-950/60 dark:text-emerald-100">Bank BCA</span>
                                    <span class="rounded-full border border-emerald-900/10 bg-white/70 px-3 py-1 text-xs font-medium text-emerald-900 dark:border-white/10 dark:bg-emerald-950/60 dark:text-emerald-100">GoPay</span>
                                </div>
                            </div>
                        </div>

                        <div class="pointer-events-none absolute bottom-3.5 right-4 hidden items-center gap-1.5 rounded-full bg-white/70 px-3 py-1 text-[11px] font-medium text-emerald-900/80 backdrop-blur-md group-data-[three-state=ready]:inline-flex dark:bg-emerald-950/75 dark:text-emerald-100/80">
                            <svg class="h-3.5 w-3.5 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z" />
                            </svg>
                            <span>Arahkan kursor untuk memutar kartu 3D</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Value Showcase (Asymmetric Product Truth) -->
            <section class="mt-20 grid items-stretch gap-8 lg:grid-cols-12">
                <div class="glass-card flex flex-col justify-between rounded-3xl p-6 sm:p-8 lg:col-span-5">
                    <div>
                        <h2 class="font-display text-2xl font-bold tracking-tight text-emerald-950 dark:text-emerald-50">
                            Semua dompet dalam satu pandangan
                        </h2>
                        <p class="mt-2.5 text-sm leading-relaxed text-emerald-950/75 dark:text-emerald-100/75">
                            Uang tunai di dompet, rekening bank, hingga e-wallet tetap terpisah rapi, sementara total saldo gabungan dan arus kas bulanan terhitung otomatis.
                        </p>
                    </div>

                    <ul class="mt-7 divide-y divide-emerald-900/10 dark:divide-white/10" role="list">
                        <li class="flex items-center justify-between py-3.5">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5A2.5 2.5 0 015.5 5h13A2.5 2.5 0 0121 7.5v9a2.5 2.5 0 01-2.5 2.5h-13A2.5 2.5 0 013 16.5v-9z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 12h5" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-emerald-950 dark:text-emerald-50">Tunai</p>
                                    <p class="text-xs text-emerald-900/65 dark:text-emerald-200/70">Siap otomatis saat daftar</p>
                                </div>
                            </div>
                            <span class="tabular-nums-money font-mono text-sm font-semibold text-emerald-950 dark:text-emerald-50">Rp 650.000</span>
                        </li>
                        <li class="flex items-center justify-between py-3.5">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-sky-100 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M5 10v8m4-8v8m6-8v8m4-8v8M3 18h18M12 4l9 6H3l9-6z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-emerald-950 dark:text-emerald-50">Rekening Bank</p>
                                    <p class="text-xs text-emerald-900/65 dark:text-emerald-200/70">Gaji &amp; tagihan rutin</p>
                                </div>
                            </div>
                            <span class="tabular-nums-money font-mono text-sm font-semibold text-emerald-950 dark:text-emerald-50">Rp 3.400.000</span>
                        </li>
                        <li class="flex items-center justify-between py-3.5">
                            <div class="flex items-center gap-3">
                                <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-sm font-semibold text-emerald-950 dark:text-emerald-50">Transfer Antar Dompet</p>
                                    <p class="text-xs text-emerald-900/65 dark:text-emerald-200/70">Tidak dihitung pengeluaran ganda</p>
                                </div>
                            </div>
                            <span class="tabular-nums-money font-mono text-sm font-semibold text-sky-600 dark:text-sky-400">Rp 800.000</span>
                        </li>
                    </ul>
                </div>

                <div class="glass-card flex flex-col justify-between rounded-3xl p-6 sm:p-8 lg:col-span-7">
                    <h2 class="font-display text-2xl font-bold tracking-tight text-emerald-950 dark:text-emerald-50">
                        Dirancang untuk kebiasaan harian
                    </h2>

                    <div class="mt-6 space-y-6">
                        <div class="flex items-start gap-4">
                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                                </svg>
                            </span>
                            <div>
                                <h3 class="font-display text-base font-bold text-emerald-950 dark:text-emerald-50">Input Cepat di Bawah 10 Detik</h3>
                                <p class="mt-1 text-sm leading-relaxed text-emerald-950/75 dark:text-emerald-100/75">
                                    Pilih tipe transaksi, ketik nominal dengan pemisah ribuan otomatis, pilih dompet dan kategori bawaan yang sudah tersedia sejak pendaftaran.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19h16M7 15V9m5 6V5m5 10v-3" />
                                </svg>
                            </span>
                            <div>
                                <h3 class="font-display text-base font-bold text-emerald-950 dark:text-emerald-50">Batas Anggaran &amp; Arus Kas Bulanan</h3>
                                <p class="mt-1 text-sm leading-relaxed text-emerald-950/75 dark:text-emerald-100/75">
                                    Tetapkan batas pengeluaran per kategori dengan indikator warna bertahap sebelum anggaran bulanan terlewati, lengkap dengan ekspor laporan.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-300">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </span>
                            <div>
                                <h3 class="font-display text-base font-bold text-emerald-950 dark:text-emerald-50">Privasi Saldo &amp; Kontras Nyaman</h3>
                                <p class="mt-1 text-sm leading-relaxed text-emerald-950/75 dark:text-emerald-100/75">
                                    Sembunyikan angka saldo saat membuka aplikasi di tempat umum, dengan mode terang maupun gelap yang tetap nyaman dibaca.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- CTA Banner -->
            <section class="mt-16">
                <div class="glass-surface flex flex-col items-start justify-between gap-6 rounded-3xl p-7 sm:flex-row sm:items-center sm:p-10">
                    <div class="max-w-xl">
                        <h2 class="font-display text-2xl font-bold tracking-tight text-emerald-950 sm:text-3xl dark:text-emerald-50">
                            Siap merapikan catatan uang hari ini?
                        </h2>
                        <p class="mt-2 text-sm leading-relaxed text-emerald-950/75 sm:text-base dark:text-emerald-100/75">
                            Buat akun dalam sekejap — dompet Tunai dan 13 kategori dasar langsung tersedia otomatis.
                        </p>
                    </div>

                    @auth
                        <a
                            href="{{ route('dashboard') }}"
                            class="inline-flex shrink-0 items-center gap-2 rounded-2xl bg-emerald-500 px-6 py-3.5 text-sm font-semibold text-white shadow-emerald-soft transition hover:bg-emerald-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2"
                        >
                            <span>Buka Dashboard</span>
                        </a>
                    @else
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex shrink-0 items-center gap-2 rounded-2xl bg-emerald-500 px-6 py-3.5 text-sm font-semibold text-white shadow-emerald-soft transition hover:bg-emerald-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2"
                        >
                            <span>Mulai Gratis</span>
                        </a>
                    @endauth
                </div>
            </section>
        </main>

        <footer class="mx-auto max-w-6xl px-4 pb-10 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center justify-between gap-3 border-t border-emerald-900/10 pt-6 text-xs text-emerald-900/65 sm:flex-row dark:border-white/10 dark:text-emerald-200/65">
                <p>&copy; {{ date('Y') }} RapCash. Pencatat keuangan harian yang ringan dan rapi.</p>
                <div class="flex items-center gap-4">
                    @if (Route::has('login'))
                        <a href="{{ route('login') }}" class="hover:text-emerald-700 dark:hover:text-emerald-300">Masuk</a>
                    @endif
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="hover:text-emerald-700 dark:hover:text-emerald-300">Daftar</a>
                    @endif
                </div>
            </div>
        </footer>
    </body>
</html>
