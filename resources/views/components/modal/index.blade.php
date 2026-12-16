@props([
    'id',
    'title' => null,
    'size' => 'md',
    'footer' => null,
    'closeButton' => true,
])

@php
    $sizes = [
        'sm' => 'max-w-sm',
        'md' => 'max-w-lg',
        'lg' => 'max-w-2xl',
        'xl' => 'max-w-4xl',
    ];
@endphp

{{-- Native <dialog>: focus trap, Escape to close and the top layer come from the browser. --}}
<dialog
    id="{{ $id }}"
    @if ($title) aria-labelledby="{{ $id }}-title" @endif
    closedby="any"
    @if (config('blade-ui.csp')) data-ui-modal @else onclick="if (event.target === this) this.close()" @endif
    {{ $attributes->class('m-auto w-[calc(100%-2rem)] rounded-xl border border-zinc-200 bg-white p-0 text-zinc-900 shadow-2xl backdrop:bg-zinc-950/60 backdrop:backdrop-blur-sm dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100 '.($sizes[$size] ?? $sizes['md'])) }}
>
    <div class="flex max-h-[calc(100dvh-2rem)] flex-col">
        @if ($title || $closeButton)
            <div class="flex items-start justify-between gap-4 px-5 pt-5">
                @if ($title)
                    <h2 id="{{ $id }}-title" class="text-lg font-semibold">{{ $title }}</h2>
                @endif

                @if ($closeButton)
                    <form method="dialog" class="ms-auto">
                        <button type="submit" class="-m-1.5 rounded-md p-1.5 text-zinc-500 hover:bg-zinc-100 hover:text-zinc-900 focus-visible:outline-2 focus-visible:outline-brand-600 dark:hover:bg-zinc-800 dark:hover:text-white" aria-label="{{ __('Close') }}">
                            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
                        </button>
                    </form>
                @endif
            </div>
        @endif

        <div class="overflow-y-auto px-5 py-4 text-sm text-zinc-700 dark:text-zinc-300">
            {{ $slot }}
        </div>

        @if ($footer)
            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-zinc-200 px-5 py-4 dark:border-zinc-800">
                {{ $footer }}
            </div>
        @endif
    </div>
</dialog>
