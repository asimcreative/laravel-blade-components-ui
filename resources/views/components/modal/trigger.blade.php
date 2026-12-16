@props([
    'target',
])

<x-ui::button
    :attributes="$attributes->merge([
        'aria-haspopup' => 'dialog',
        'aria-controls' => $target,
        'onclick' => 'document.getElementById('.\Illuminate\Support\Js::from($target).')?.showModal()',
    ])"
>{{ $slot }}</x-ui::button>
