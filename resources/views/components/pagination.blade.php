@props(['paginator'])

@if ($paginator->hasPages())
    <nav
        role="navigation"
        aria-label="Paginación"
        class="flex flex-col gap-3 border-t border-zinc-100 pt-3 sm:flex-row sm:items-center sm:justify-between dark:border-zinc-700"
    >
        <p class="text-xs font-medium text-zinc-500 dark:text-zinc-400">
            {{ __('Showing') }} {{ $paginator->firstItem() }} {{ __('to') }} {{ $paginator->lastItem() }} {{ __('of') }} {{ $paginator->total() }} {{ __('results') }}
        </p>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span
                    aria-disabled="true"
                    aria-label="Página anterior"
                    class="flex size-8 items-center justify-center rounded-md text-zinc-300 dark:text-zinc-500"
                >
                    <flux:icon.chevron-left variant="micro" />
                </span>
            @else
                <a
                    href="{{ $paginator->previousPageUrl() }}"
                    rel="prev"
                    aria-label="Página anterior"
                    class="flex size-8 items-center justify-center rounded-md text-zinc-500 transition hover:bg-zinc-100 hover:text-zinc-800 dark:text-zinc-400 dark:hover:bg-white/20 dark:hover:text-white"
                >
                    <flux:icon.chevron-left variant="micro" />
                </a>
            @endif

            @foreach ($paginator->linkCollection()->slice(1, -1) as $link)
                @if (is_null($link['url']))
                    <span
                        aria-disabled="true"
                        class="flex h-8 min-w-8 items-center justify-center rounded-md px-2 text-xs font-medium text-zinc-400"
                    >
                        {{ $link['label'] }}
                    </span>
                @elseif ($link['active'])
                    <span
                        aria-current="page"
                        class="flex h-8 min-w-8 items-center justify-center rounded-md px-2 text-xs font-semibold text-zinc-800 dark:text-white"
                    >
                        {{ $link['label'] }}
                    </span>
                @else
                    <a
                        href="{{ $link['url'] }}"
                        class="flex h-8 min-w-8 items-center justify-center rounded-md px-2 text-xs font-medium text-zinc-500 transition hover:bg-zinc-100 hover:text-zinc-800 dark:text-zinc-400 dark:hover:bg-white/20 dark:hover:text-white"
                    >
                        {{ $link['label'] }}
                    </a>
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a
                    href="{{ $paginator->nextPageUrl() }}"
                    rel="next"
                    aria-label="Página siguiente"
                    class="flex size-8 items-center justify-center rounded-md text-zinc-500 transition hover:bg-zinc-100 hover:text-zinc-800 dark:text-zinc-400 dark:hover:bg-white/20 dark:hover:text-white"
                >
                    <flux:icon.chevron-right variant="micro" />
                </a>
            @else
                <span
                    aria-disabled="true"
                    aria-label="Página siguiente"
                    class="flex size-8 items-center justify-center rounded-md text-zinc-300 dark:text-zinc-500"
                >
                    <flux:icon.chevron-right variant="micro" />
                </span>
            @endif
        </div>
    </nav>
@endif
