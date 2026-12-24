<button {{ $attributes->merge(['type' => 'button', 'class' => 'glass-pill inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold text-emerald-950 transition hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 disabled:opacity-50 dark:text-emerald-50']) }}>
    {{ $slot }}
</button>
