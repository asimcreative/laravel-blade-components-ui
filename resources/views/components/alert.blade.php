@props([
    'variant' => 'info',
    'title' => null,
    'dismissible' => false,
])

@php
    $variants = [
        'info' => ['box' => 'border-sky-200 bg-sky-50 text-sky-900 dark:border-sky-500/30 dark:bg-sky-500/10 dark:text-sky-100', 'icon' => 'text-sky-600 dark:text-sky-400'],
        'success' => ['box' => 'border-green-200 bg-green-50 text-green-900 dark:border-green-500/30 dark:bg-green-500/10 dark:text-green-100', 'icon' => 'text-green-600 dark:text-green-400'],
        'warning' => ['box' => 'border-amber-200 bg-amber-50 text-amber-900 dark:border-amber-500/30 dark:bg-amber-500/10 dark:text-amber-100', 'icon' => 'text-amber-600 dark:text-amber-400'],
        'danger' => ['box' => 'border-red-200 bg-red-50 text-red-900 dark:border-red-500/30 dark:bg-red-500/10 dark:text-red-100', 'icon' => 'text-red-600 dark:text-red-400'],
    ];

    $style = $variants[$variant] ?? $variants['info'];

    $icons = [
        'info' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 15h-2v-6h2v6Zm0-8h-2V7h2v2Z',
        'success' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm-1.2 14.2-4-4 1.4-1.4 2.6 2.6 5.6-5.6 1.4 1.4-7 7Z',
        'warning' => 'M1 21h22L12 2 1 21Zm12-3h-2v-2h2v2Zm0-4h-2v-4h2v4Z',
        'danger' => 'M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20Zm1 15h-2v-2h2v2Zm0-4h-2V7h2v6Z',
    ];
@endphp

<div role="{{ in_array($variant, ['danger', 'warning'], true) ? 'alert' : 'status' }}" {{ $attributes->class('flex gap-3 rounded-lg border p-4 text-sm '.$style['box']) }}>
    <svg class="mt-0.5 size-5 shrink-0 {{ $style['icon'] }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
        <path d="{{ $icons[$variant] ?? $icons['info'] }}" />
    </svg>

    <div class="min-w-0 flex-1">
        @if ($title)
            <p class="font-semibold">{{ $title }}</p>
        @endif
        <div @class(['mt-1' => $title, 'opacity-90'])>{{ $slot }}</div>
    </div>

    @if ($dismissible)
        <button type="button" class="-m-1 shrink-0 self-start rounded-md p-1 opacity-70 hover:opacity-100 focus-visible:outline-2 focus-visible:outline-current" aria-label="{{ __('Dismiss') }}" @if (config('blade-ui.csp')) data-ui-dismiss @else onclick="this.closest('[role]').remove()" @endif>
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" /></svg>
        </button>
    @endif
</div>
