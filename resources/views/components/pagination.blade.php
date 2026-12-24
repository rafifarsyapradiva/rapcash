@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman" class="glass-card rounded-2xl px-4 py-3 sm:px-5">
        <div class="flex flex-wrap items-center justify-between gap-3 sm:hidden">
            @if ($paginator->onFirstPage())
                <span class="tonal-pill inline-flex min-h-11 items-center rounded-full px-4 py-2 text-xs font-semibold text-emerald-900/45 dark:text-emerald-200/40">
                    Sebelumnya
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    class="tonal-pill inline-flex min-h-11 items-center rounded-full px-4 py-2 text-xs font-semibold text-emerald-950 hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-50"
                >
                    Sebelumnya
                </a>
            @endif

            <span class="tabular-nums-money text-xs font-medium text-emerald-900/70 dark:text-emerald-200/75">
                Hal {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    class="tonal-pill inline-flex min-h-11 items-center rounded-full px-4 py-2 text-xs font-semibold text-emerald-950 hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-50"
                >
                    Berikutnya
                </a>
            @else
                <span class="tonal-pill inline-flex min-h-11 items-center rounded-full px-4 py-2 text-xs font-semibold text-emerald-900/45 dark:text-emerald-200/40">
                    Berikutnya
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-wrap sm:items-center sm:justify-between sm:gap-3">
            <p class="tabular-nums-money text-xs text-emerald-900/75 dark:text-emerald-200/75">
                Menampilkan
                <span class="font-semibold text-emerald-950 dark:text-emerald-50">{{ $paginator->firstItem() ?? 0 }}</span>
                -
                <span class="font-semibold text-emerald-950 dark:text-emerald-50">{{ $paginator->lastItem() ?? 0 }}</span>
                dari
                <span class="font-semibold text-emerald-950 dark:text-emerald-50">{{ $paginator->total() }}</span>
                hasil
            </p>

            <div class="flex flex-wrap items-center gap-1.5">
                @if ($paginator->onFirstPage())
                    <span aria-disabled="true" aria-label="Halaman sebelumnya" class="tonal-pill inline-flex h-10 w-10 items-center justify-center rounded-full text-emerald-900/35 dark:text-emerald-200/35">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </span>
                @else
                    <a
                        href="{{ $paginator->previousPageUrl() }}"
                        rel="prev"
                        aria-label="Halaman sebelumnya"
                        class="tonal-pill inline-flex h-10 w-10 items-center justify-center rounded-full text-emerald-900 hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                @endif

                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span aria-disabled="true" class="inline-flex h-10 items-center px-2 text-xs font-semibold text-emerald-900/50 dark:text-emerald-200/50">
                            {{ $element }}
                        </span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="tabular-nums-money inline-flex h-10 min-w-10 items-center justify-center rounded-full bg-emerald-500 px-3 text-xs font-bold text-white shadow-sm">
                                    {{ $page }}
                                </span>
                            @else
                                <a
                                    href="{{ $url }}"
                                    aria-label="Halaman {{ $page }}"
                                    class="tonal-pill tabular-nums-money inline-flex h-10 min-w-10 items-center justify-center rounded-full px-3 text-xs font-semibold text-emerald-900 hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
                                >
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach

                @if ($paginator->hasMorePages())
                    <a
                        href="{{ $paginator->nextPageUrl() }}"
                        rel="next"
                        aria-label="Halaman berikutnya"
                        class="tonal-pill inline-flex h-10 w-10 items-center justify-center rounded-full text-emerald-900 hover:border-emerald-500/40 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:text-emerald-100"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </a>
                @else
                    <span aria-disabled="true" aria-label="Halaman berikutnya" class="tonal-pill inline-flex h-10 w-10 items-center justify-center rounded-full text-emerald-900/35 dark:text-emerald-200/35">
                        <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </span>
                @endif
            </div>
        </div>
    </nav>
@endif