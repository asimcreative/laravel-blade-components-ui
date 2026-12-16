@props([
    'paginator',
])

@php
    $lengthAware = $paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    $link = 'inline-flex h-9 min-w-9 items-center justify-center rounded-lg px-3 text-sm font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600';
    $idle = 'text-zinc-700 hover:bg-zinc-100 hover:text-zinc-900 dark:text-zinc-300 dark:hover:bg-zinc-800 dark:hover:text-white';
    $disabled = 'cursor-not-allowed text-zinc-400 dark:text-zinc-600';
@endphp

@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" {{ $attributes->class('flex flex-wrap items-center justify-between gap-3') }}>
        @if ($lengthAware)
            <p class="text-sm text-zinc-600 dark:text-zinc-400">
                <span class="sm:hidden">{{ __('Page') }} {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
                <span class="hidden sm:inline">
                    {{ __('Showing') }}
                    <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ $paginator->firstItem() }}</span>
                    {{ __('to') }}
                    <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ $paginator->lastItem() }}</span>
                    {{ __('of') }}
                    <span class="font-medium text-zinc-900 dark:text-zinc-100">{{ $paginator->total() }}</span>
                    {{ __('results') }}
                </span>
            </p>
        @endif

        <ul class="flex items-center gap-1">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="{{ $link }} {{ $disabled }}" aria-disabled="true">
                        <span aria-hidden="true">&lsaquo;</span>
                        <span class="sr-only">{{ __('Previous') }}</span>
                    </span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $link }} {{ $idle }}">
                        <span aria-hidden="true">&lsaquo;</span>
                        <span class="sr-only">{{ __('Previous') }}</span>
                    </a>
                @endif
            </li>

            @if ($lengthAware)
                @foreach ($paginator->linkCollection()->slice(1, -1) as $page)
                    <li class="hidden sm:block">
                        @if ($page['url'] === null)
                            <span class="{{ $link }} {{ $disabled }}">&hellip;</span>
                        @elseif ($page['active'])
                            <span class="{{ $link }} bg-brand-700 text-white dark:bg-brand-500 dark:text-zinc-950" aria-current="page">{{ $page['label'] }}</span>
                        @else
                            <a href="{{ $page['url'] }}" class="{{ $link }} {{ $idle }}" aria-label="{{ __('Go to page :page', ['page' => $page['label']]) }}">{{ $page['label'] }}</a>
                        @endif
                    </li>
                @endforeach
            @endif

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $link }} {{ $idle }}">
                        <span class="sr-only">{{ __('Next') }}</span>
                        <span aria-hidden="true">&rsaquo;</span>
                    </a>
                @else
                    <span class="{{ $link }} {{ $disabled }}" aria-disabled="true">
                        <span class="sr-only">{{ __('Next') }}</span>
                        <span aria-hidden="true">&rsaquo;</span>
                    </span>
                @endif
            </li>
        </ul>
    </nav>
@endif
