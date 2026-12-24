@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-emerald-950/90 dark:text-emerald-100/90']) }}>
    {{ $value ?? $slot }}
</label>
