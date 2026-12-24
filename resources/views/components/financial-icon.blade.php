@props(['name' => 'tag'])

@switch($name)
    @case('wallet')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5A2.5 2.5 0 015.5 5h13A2.5 2.5 0 0121 7.5v9a2.5 2.5 0 01-2.5 2.5h-13A2.5 2.5 0 013 16.5v-9z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 12h5m-3.5 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
        </svg>
        @break

    @case('landmark')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M4 10l8-5 8 5M6 10v8m4-8v8m4-8v8m4-8v8M3 20h18" />
        </svg>
        @break

    @case('smartphone')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="7" y="3" width="10" height="18" rx="2.5" />
            <path stroke-linecap="round" d="M11 17.5h2" />
        </svg>
        @break

    @case('credit-card')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="3" y="5" width="18" height="14" rx="2.5" />
            <path stroke-linecap="round" d="M3 10h18M7 15h4" />
        </svg>
        @break

    @case('coins')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <ellipse cx="10" cy="8" rx="6" ry="3" />
            <path d="M4 8v4c0 1.66 2.69 3 6 3s6-1.34 6-3V8" />
            <path d="M4 12v4c0 1.66 2.69 3 6 3 1.77 0 3.36-.38 4.46-1" />
            <path d="M14 14.5c2.76-.26 5-1.45 5-2.9V9.5" />
        </svg>
        @break

    @case('piggy-bank')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 11c0-3.31-3.13-6-7-6-2.98 0-5.52 1.6-6.53 3.85L3 9.5v3l2.2.74C5.9 15.17 7.72 16.58 10 17v2h2.5v-1.7a9.7 9.7 0 003-.45V19H18v-3.1c.64-.8 1-1.8 1-2.9h1.5v-2H19z" />
            <circle cx="14.5" cy="9.5" r="0.75" fill="currentColor" stroke="none" />
        </svg>
        @break

    @case('banknotes')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="3" y="6" width="18" height="12" rx="2" />
            <circle cx="12" cy="12" r="2.5" />
            <path stroke-linecap="round" d="M6.5 9.5h.01M17.5 14.5h.01" />
        </svg>
        @break

    @case('gift')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="3" y="8" width="18" height="4" rx="1" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12v7a1 1 0 001 1h12a1 1 0 001-1v-7M12 8v12M12 8H8.5a2 2 0 110-4c2.2 0 3.5 4 3.5 4zm0 0h3.5a2 2 0 100-4C13.3 4 12 8 12 8z" />
        </svg>
        @break

    @case('briefcase')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="3" y="7" width="18" height="13" rx="2" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2M3 12.5h18" />
        </svg>
        @break

    @case('utensils')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 3v7a2 2 0 002 2v9M4 3v4a2 2 0 002 2M8 3v4a2 2 0 01-2 2M16 3v18M16 3c2 1.5 3 4 3 7h-3" />
        </svg>
        @break

    @case('car')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 11l1.5-4.5A2 2 0 018.4 5h7.2a2 2 0 011.9 1.5L19 11m-14 0h14a2 2 0 012 2v4a1 1 0 01-1 1h-1a1 1 0 01-1-1v-1H6v1a1 1 0 01-1 1H4a1 1 0 01-1-1v-4a2 2 0 012-2z" />
            <circle cx="7.5" cy="14" r="1" fill="currentColor" stroke="none" />
            <circle cx="16.5" cy="14" r="1" fill="currentColor" stroke="none" />
        </svg>
        @break

    @case('shopping-bag')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 7h12l1 13H5L6 7zM9 7V6a3 3 0 016 0v1" />
        </svg>
        @break

    @case('receipt')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12v18l-3-2-3 2-3-2-3 2V3zm3 5h6m-6 4h6m-6 4h4" />
        </svg>
        @break

    @case('film')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <path stroke-linecap="round" d="M7 5v14M17 5v14M3 9.5h4M3 14.5h4M17 9.5h4M17 14.5h4" />
        </svg>
        @break

    @case('heart-pulse')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 20s-7.5-4.5-9-9.5C1.9 6.8 4.6 4 8 4c1.9 0 3.4 1 4 2.2C12.6 5 14.1 4 16 4c3.4 0 6.1 2.8 5 6.5C19.5 15.5 12 20 12 20z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 11.5h2l1.5-2.5 2 5 1.5-2.5h2" />
        </svg>
        @break

    @case('academic-cap')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4L3 9l9 5 9-5-9-5zm-6 7.5V16c0 1.66 2.69 3 6 3s6-1.34 6-3v-4.5M21 9v6" />
        </svg>
        @break

    @case('home')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 3l9 7.5V20a1 1 0 01-1 1h-5v-6h-6v6H4a1 1 0 01-1-1v-9.5z" />
        </svg>
        @break

    @case('coffee')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 9h11v6a4 4 0 01-4 4H9a4 4 0 01-4-4V9zm11 1h1.5a2.5 2.5 0 010 5H16M8 4v2m4-2v2" />
        </svg>
        @break

    @case('gamepad')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 9h12a3.5 3.5 0 013.4 4.3l-.9 3.6a2.2 2.2 0 01-3.8.9L14.8 15H9.2l-1.9 2.8a2.2 2.2 0 01-3.8-.9l-.9-3.6A3.5 3.5 0 016 9zM8.5 11v3M7 12.5h3" />
            <circle cx="15.5" cy="11.5" r="0.75" fill="currentColor" stroke="none" />
            <circle cx="17.5" cy="13.5" r="0.75" fill="currentColor" stroke="none" />
        </svg>
        @break

    @case('plane')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l7-1 4-7h2l-2 7h5l2-2h1l-1 3 1 3h-1l-2-2h-5l2 7h-2l-4-7-7-1z" />
        </svg>
        @break

    @case('shirt')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 4l4 2 4-2 5 3-2 4-3-1v10H8V10l-3 1-2-4 5-3z" />
        </svg>
        @break

    @case('wrench')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M14.7 6.3a4 4 0 00-5.4 5.4l-5.6 5.6a1.5 1.5 0 002.1 2.1l5.6-5.6a4 4 0 005.4-5.4l-2.1 2.1-2.1-2.1 2.1-2.1z" />
        </svg>
        @break

    @case('sparkles')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l1.6 4.4L18 9l-4.4 1.6L12 15l-1.6-4.4L6 9l4.4-1.6L12 3zm6 11l.9 2.1L21 17l-2.1.9L18 20l-.9-2.1L15 17l2.1-.9L18 14zM6 15l.7 1.3L8 17l-1.3.7L6 19l-.7-1.3L4 17l1.3-.7L6 15z" />
        </svg>
        @break

    @case('plus-circle')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path stroke-linecap="round" d="M12 8.5v7m-3.5-3.5h7" />
        </svg>
        @break

    @case('ellipsis-horizontal-circle')
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <circle cx="8.5" cy="12" r="0.9" fill="currentColor" stroke="none" />
            <circle cx="12" cy="12" r="0.9" fill="currentColor" stroke="none" />
            <circle cx="15.5" cy="12" r="0.9" fill="currentColor" stroke="none" />
        </svg>
        @break

    @default
        <svg {{ $attributes->merge(['class' => 'h-5 w-5']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5a2 2 0 011.4.6l7 7a2 2 0 010 2.8l-5 5a2 2 0 01-2.8 0l-7-7A2 2 0 015 10V5a2 2 0 012-2z" />
        </svg>
@endswitch
