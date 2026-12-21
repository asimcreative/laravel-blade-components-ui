@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'value' => '1',
    'checked' => false,
    'hint' => null,
    'error' => null,
])

@php
    // A space would split the id into two in aria-describedby, so the value's spaces become dashes.
    $id ??= $name ? 'ui-'.preg_replace('/[^A-Za-z0-9_-]+/', '-', trim($name, '[]')).(str_ends_with($name, '[]') ? '-'.preg_replace('/\s+/u', '-', (string) $value) : '') : 'ui-'.uniqid();
    $key = $name ? trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.') : null;
    $message = $error ?? ($key && isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag ? $errors->first($key) : null);
    $message = $message ?: null;
    $describedBy = trim(($hint ? $id.'-hint ' : '').($message ? $id.'-error' : ''));

    // Browsers do not submit unchecked boxes, so when the form comes back with
    // old input, a missing key means the user unchecked it.
    $request = request();
    $hasOldInput = $key && $request->hasSession() && $request->session()->hasOldInput();
    $old = $key ? old($key) : null;
    $isChecked = ! $hasOldInput && $old === null
        ? (bool) $checked
        : (is_array($old) ? in_array((string) $value, array_map('strval', $old), true) : $old !== null && (string) $old === (string) $value);
@endphp

<div class="flex gap-3">
    <div class="flex h-5 items-center">
        <input
            type="checkbox"
            id="{{ $id }}"
            value="{{ $value }}"
            @if ($name) name="{{ $name }}" @endif
            @checked($isChecked)
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if ($message) aria-invalid="true" @endif
            {{ $attributes->class([
                'size-4 rounded border-zinc-300 accent-brand-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-600 disabled:cursor-not-allowed disabled:opacity-50 dark:border-zinc-600 dark:accent-brand-500',
                'outline-2 outline-red-500' => $message,
            ]) }}
        >
    </div>

    <div class="text-sm">
        @if ($label)
            <label for="{{ $id }}" class="font-medium text-zinc-900 dark:text-zinc-100">{{ $label }}</label>
        @endif

        {{ $slot }}

        @if ($hint)
            <p id="{{ $id }}-hint" class="text-zinc-600 dark:text-zinc-400">{{ $hint }}</p>
        @endif

        @if ($message)
            <p id="{{ $id }}-error" class="font-medium text-red-700 dark:text-red-400">{{ $message }}</p>
        @endif
    </div>
</div>
