<x-ui::button
    :attributes="$attributes->merge([
        'variant' => 'secondary',
        'onclick' => 'this.closest(\'dialog\')?.close()',
    ])"
>{{ $slot }}</x-ui::button>
