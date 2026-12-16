@props([
    'head' => null,
    'caption' => null,
    'striped' => false,
    'hover' => true,
])

<div class="w-full overflow-x-auto rounded-xl border border-zinc-200 bg-white dark:border-zinc-800 dark:bg-zinc-900">
    <table {{ $attributes->class([
        'w-full min-w-max border-collapse text-start text-sm text-zinc-700 dark:text-zinc-300',
        '[&_th]:px-4 [&_th]:py-3 [&_th]:text-start [&_th]:font-semibold [&_th]:text-zinc-900 dark:[&_th]:text-zinc-100',
        '[&_td]:px-4 [&_td]:py-3 [&_td]:align-middle',
        '[&_tbody_tr]:border-t [&_tbody_tr]:border-zinc-200 dark:[&_tbody_tr]:border-zinc-800',
        '[&_tbody_tr:nth-child(even)]:bg-zinc-50 dark:[&_tbody_tr:nth-child(even)]:bg-zinc-800/40' => $striped,
        '[&_tbody_tr:hover]:bg-zinc-100/70 dark:[&_tbody_tr:hover]:bg-zinc-800/70' => $hover,
    ]) }}>
        @if ($caption)
            <caption class="px-4 py-3 text-start text-sm font-semibold text-zinc-900 dark:text-zinc-100">{{ $caption }}</caption>
        @endif

        @if ($head)
            <thead class="bg-zinc-50 text-xs tracking-wide uppercase dark:bg-zinc-800/60">
                <tr>{{ $head }}</tr>
            </thead>
        @endif

        <tbody>
            {{ $slot }}
        </tbody>
    </table>
</div>
