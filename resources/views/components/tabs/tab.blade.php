@aware([
    'name' => 'tabs',
])

@props([
    'label',
    'id' => null,
    'checked' => false,
])

@php
    $id ??= $name.'-'.(\Illuminate\Support\Str::slug($label) ?: substr(md5($label), 0, 8));
@endphp

<div class="contents">
    <input type="radio" name="{{ $name }}" id="{{ $id }}" value="{{ $id }}" class="peer sr-only" aria-controls="{{ $id }}-panel" @checked($checked)>
    <label for="{{ $id }}" class="order-0 cursor-pointer border-b-2 border-zinc-200 px-4 py-2.5 text-sm font-medium whitespace-nowrap text-zinc-600 hover:border-zinc-300 hover:text-zinc-900 peer-checked:border-brand-600 peer-checked:text-brand-700 peer-focus-visible:rounded-t-md peer-focus-visible:outline-2 peer-focus-visible:-outline-offset-2 peer-focus-visible:outline-brand-600 dark:border-zinc-800 dark:text-zinc-400 dark:hover:text-white dark:peer-checked:border-brand-400 dark:peer-checked:text-brand-300">{{ $label }}</label>
    <div id="{{ $id }}-panel" {{ $attributes->class('order-1 hidden basis-full pt-4 text-sm text-zinc-700 peer-checked:block dark:text-zinc-300') }}>
        {{ $slot }}
    </div>
</div>
