@props([
    'label' => null,
    'trigger' => null,
    'align' => 'start',
    'width' => 'w-56',
])

{{-- A native <details> element: opens with click, Enter or Space; Escape and focus leaving close it. --}}
<details
    @if (config('blade-ui.csp'))
    data-ui-dropdown
    @else
    onkeydown="if (event.key === 'Escape' && this.open) { this.open = false; this.querySelector('summary').focus(); }"
    onfocusout="if (this.open && ! this.contains(event.relatedTarget)) this.open = false"
    @endif
    {{ $attributes->class('group relative inline-block text-start') }}
>
    <summary class="cursor-pointer list-none rounded-lg focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 [&::-webkit-details-marker]:hidden">
        @if ($trigger)
            {{ $trigger }}
        @else
            <span class="inline-flex h-10 items-center gap-2 rounded-lg border border-zinc-300 bg-white px-4 text-sm font-medium text-zinc-900 shadow-sm hover:bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-100 dark:hover:bg-zinc-800">
                {{ $label }}
                <svg class="size-4 text-zinc-500 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
                </svg>
            </span>
        @endif
    </summary>

    <div @class([
        'absolute z-20 mt-2 max-w-[calc(100vw-2rem)] rounded-lg border border-zinc-200 bg-white p-1 shadow-lg dark:border-zinc-700 dark:bg-zinc-900',
        $width,
        'start-0' => $align === 'start',
        'end-0' => $align === 'end',
    ])>
        {{ $slot }}
    </div>
</details>
