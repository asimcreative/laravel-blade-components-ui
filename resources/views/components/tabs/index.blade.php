@props([
    'name' => 'tabs',
    'label' => null,
])

{{--
    CSS-only tabs: each tab is a radio button, so arrow keys move between
    tabs and only the checked tab's panel is shown. Labels sit on the first
    flex row (order 0) and panels on the next (order 1).
--}}
<div role="radiogroup" @if ($label) aria-label="{{ $label }}" @endif {{ $attributes->class('relative flex flex-wrap') }}>
    {{ $slot }}
    <span class="order-0 flex-1 border-b-2 border-zinc-200 dark:border-zinc-800" aria-hidden="true"></span>
</div>
