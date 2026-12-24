<button {{ $attributes->merge(['type' => 'button', 'class' => 'glass-pill inline-flex min-h-11 items-center justify-center gap-2 rounded-full px-4 py-2.5 text-sm font-semibold text-emerald-950 transition hover:-translate-y-0.5 hover:border-emerald-500/35 active:translate-y-0 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 disabled:opacity-50 dark:text-emerald-50']) }}>
    {{ $slot }}
</button>
