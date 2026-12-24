@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center rounded-full bg-emerald-500/15 px-3.5 py-1.5 text-sm font-semibold text-emerald-800 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:bg-emerald-500/20 dark:text-emerald-200'
            : 'inline-flex items-center rounded-full px-3.5 py-1.5 text-sm font-medium text-emerald-950/75 transition hover:bg-emerald-950/5 hover:text-emerald-950 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100/75 dark:hover:bg-white/5 dark:hover:text-emerald-50';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
