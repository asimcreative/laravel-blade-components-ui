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

{{-- The parent tabs component moves the tab into its tablist and the panel after it. --}}
<!--ui-tab--><button type="button" role="tab" id="{{ $id }}" aria-selected="{{ $checked ? 'true' : 'false' }}" aria-controls="{{ $id }}-panel" tabindex="{{ $checked ? '0' : '-1' }}" class="cursor-pointer border-b-2 border-zinc-200 px-4 py-2.5 text-sm font-medium whitespace-nowrap text-zinc-600 hover:border-zinc-300 hover:text-zinc-900 focus-visible:rounded-t-md focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-brand-600 aria-selected:border-brand-600 aria-selected:text-brand-700 dark:border-zinc-800 dark:text-zinc-400 dark:hover:text-white dark:aria-selected:border-brand-400 dark:aria-selected:text-brand-300">{{ $label }}</button><!--ui-tabpanel-->
<div id="{{ $id }}-panel" role="tabpanel" aria-labelledby="{{ $id }}" tabindex="0"{{ $checked ? '' : ' hidden' }} {{ $attributes->class('rounded-md pt-4 text-sm text-zinc-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 dark:text-zinc-300') }}>
    {{ $slot }}
</div><!--/ui-tab-->
