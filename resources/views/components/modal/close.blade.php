<x-ui::button
    :attributes="$attributes->merge([
        'variant' => 'secondary',
    ] + (config('blade-ui.csp')
        ? ['data-ui-close' => true]
        : ['onclick' => 'this.closest(\'dialog\')?.close()']))"
>{{ $slot }}</x-ui::button>
