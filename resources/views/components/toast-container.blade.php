@php
    $flashToasts = [];

    if (session('success')) {
        $flashToasts[] = ['type' => 'success', 'message' => session('success')];
    }

    if (session('error')) {
        $flashToasts[] = ['type' => 'error', 'message' => session('error')];
    }

    if (session('warning')) {
        $flashToasts[] = ['type' => 'warning', 'message' => session('warning')];
    }

    if (session('info')) {
        $flashToasts[] = ['type' => 'info', 'message' => session('info')];
    }

    if ($status = session('status')) {
        $statusMessage = match ($status) {
            'profile-updated' => 'Profil berhasil diperbarui.',
            'password-updated' => 'Kata sandi berhasil diperbarui.',
            'verification-link-sent' => 'Tautan verifikasi baru telah dikirim ke email Anda.',
            default => is_string($status) ? $status : null,
        };

        if ($statusMessage) {
            $flashToasts[] = ['type' => 'success', 'message' => $statusMessage];
        }
    }
@endphp

<div
    x-data="{
        bootFlashes: @js($flashToasts),
        init() {
            this.bootFlashes.forEach((toast, index) => {
                setTimeout(() => {
                    this.$store.toast.show(toast);
                }, index * 120);
            });
        }
    }"
    aria-live="polite"
    aria-atomic="false"
    data-rapcash-toast-container
    class="pointer-events-none fixed inset-x-4 top-20 z-50 flex flex-col gap-2.5 sm:left-auto sm:right-6 sm:top-6 sm:w-full sm:max-w-sm"
>
    <template x-for="toast in $store.toast.items" :key="toast.id">
        <div
            :role="toast.type === 'error' ? 'alert' : 'status'"
            @mouseenter="$store.toast.pause(toast.id)"
            @mouseleave="$store.toast.resume(toast.id)"
            @focusin="$store.toast.pause(toast.id)"
            @focusout="$store.toast.resume(toast.id)"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-1 scale-95"
            class="glass-surface pointer-events-auto flex items-start gap-3 rounded-2xl p-3.5"
        >
            <span
                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl"
                :class="{
                    'bg-emerald-500/15 text-emerald-700 dark:text-emerald-300': toast.type === 'success',
                    'bg-rose-500/15 text-rose-700 dark:text-rose-300': toast.type === 'error',
                    'bg-amber-500/15 text-amber-700 dark:text-amber-300': toast.type === 'warning',
                    'bg-sky-500/15 text-sky-700 dark:text-sky-300': toast.type === 'info',
                }"
                aria-hidden="true"
            >
                <svg x-show="toast.type === 'success'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
                <svg x-show="toast.type === 'error'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <svg x-show="toast.type === 'warning'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z" />
                </svg>
                <svg x-show="toast.type === 'info'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </span>

            <div class="min-w-0 flex-1 pt-0.5">
                <p x-show="toast.title" x-text="toast.title" class="text-sm font-semibold text-emerald-950 dark:text-emerald-50"></p>
                <p x-text="toast.message" class="text-sm leading-snug text-emerald-950/85 dark:text-emerald-100/85"></p>
            </div>

            <button
                type="button"
                @click="$store.toast.dismiss(toast.id)"
                aria-label="Tutup notifikasi"
                class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-emerald-900/60 transition hover:bg-emerald-950/5 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 sm:h-9 sm:w-9 dark:text-emerald-200/70 dark:hover:bg-white/10 dark:hover:text-emerald-50"
            >
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </template>
</div>
