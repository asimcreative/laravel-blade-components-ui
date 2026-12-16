@props([
    'title' => null,
    'description' => null,
    'header' => null,
    'footer' => null,
    'padding' => true,
])

<div {{ $attributes->class('overflow-hidden rounded-xl border border-zinc-200 bg-white text-zinc-900 shadow-sm dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-100') }}>
    @if ($header || $title)
        <div class="flex items-start justify-between gap-4 border-b border-zinc-200 px-5 py-4 dark:border-zinc-800">
            @if ($header)
                {{ $header }}
            @else
                <div>
                    <h3 class="text-base font-semibold">{{ $title }}</h3>
                    @if ($description)
                        <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">{{ $description }}</p>
                    @endif
                </div>
            @endif
        </div>
    @endif

    <div @class(['p-5' => $padding])>
        {{ $slot }}
    </div>

    @if ($footer)
        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-zinc-200 bg-zinc-50 px-5 py-3 dark:border-zinc-800 dark:bg-zinc-900/50">
            {{ $footer }}
        </div>
    @endif
</div>
