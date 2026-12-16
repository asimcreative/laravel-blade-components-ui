@props([
    'src' => null,
    'name' => null,
    'size' => 'md',
    'square' => false,
])

@php
    $sizes = [
        'xs' => 'size-6 text-[0.625rem]',
        'sm' => 'size-8 text-xs',
        'md' => 'size-10 text-sm',
        'lg' => 'size-12 text-base',
        'xl' => 'size-16 text-lg',
    ];

    $initials = collect(preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY))
        ->filter(fn ($word) => preg_match('/^\p{L}/u', $word))
        ->pipe(fn ($words) => $words->count() > 1 ? collect([$words->first(), $words->last()]) : $words)
        ->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))
        ->implode('');

    $classes = 'relative inline-flex shrink-0 items-center justify-center overflow-hidden bg-zinc-200 font-semibold text-zinc-700 select-none dark:bg-zinc-700 dark:text-zinc-100 '
        .($square ? 'rounded-lg ' : 'rounded-full ')
        .($sizes[$size] ?? $sizes['md']);
@endphp

<span {{ $attributes->class($classes) }}>
    @if ($src)
        <img src="{{ $src }}" alt="{{ $name ?? '' }}" class="size-full object-cover" loading="lazy">
    @elseif ($initials !== '')
        <span role="img" aria-label="{{ $name }}">{{ $initials }}</span>
    @else
        <svg class="size-3/5 text-zinc-400 dark:text-zinc-400" viewBox="0 0 24 24" fill="currentColor" role="img" aria-label="{{ __('User') }}">
            <path d="M12 12a5 5 0 1 0 0-10 5 5 0 0 0 0 10Zm0 2c-4.42 0-8 2.24-8 5v1a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-1c0-2.76-3.58-5-8-5Z" />
        </svg>
    @endif
</span>
