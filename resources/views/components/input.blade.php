@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'error' => null,
])

@php
    $id ??= $name ? 'ui-'.preg_replace('/[^A-Za-z0-9_-]+/', '-', trim($name, '[]')) : 'ui-'.uniqid();
    $key = $name ? trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.') : null;
    $message = $error ?? ($key && isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag ? $errors->first($key) : null);
    $message = $message ?: null;
    $describedBy = trim(($hint ? $id.'-hint ' : '').($message ? $id.'-error' : ''));
    $old = $key ? old($key, $value) : $value;
    // For repeated name="phones[]" fields the old input is the whole list, so keep the given value.
    $value = $type === 'password' ? null : (is_array($old) ? $value : $old);
@endphp

<div class="grid gap-1.5">
    @if ($label)
        <label for="{{ $id }}" class="text-sm font-medium text-zinc-900 dark:text-zinc-100">
            {{ $label }}
            @if ($attributes->has('required'))
                <span class="text-red-600 dark:text-red-400" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        id="{{ $id }}"
        @if ($name) name="{{ $name }}" @endif
        @if ($value !== null && $value !== '') value="{{ $value }}" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @if ($message) aria-invalid="true" @endif
        {{ $attributes->class([
            'block h-10 w-full rounded-lg border bg-white px-3 text-sm text-zinc-900 shadow-sm placeholder:text-zinc-400 focus:outline-2 focus:-outline-offset-1 disabled:cursor-not-allowed disabled:bg-zinc-50 disabled:text-zinc-500 dark:bg-zinc-900 dark:text-zinc-100 dark:placeholder:text-zinc-500 dark:disabled:bg-zinc-800',
            'border-zinc-300 focus:outline-brand-600 dark:border-zinc-700 dark:focus:outline-brand-500' => ! $message,
            'border-red-500 focus:outline-red-600 dark:border-red-500' => $message,
        ]) }}
    >

    @if ($hint)
        <p id="{{ $id }}-hint" class="text-xs text-zinc-600 dark:text-zinc-400">{{ $hint }}</p>
    @endif

    @if ($message)
        <p id="{{ $id }}-error" class="text-xs font-medium text-red-700 dark:text-red-400">{{ $message }}</p>
    @endif
</div>
