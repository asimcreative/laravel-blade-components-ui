@props([
    'label' => null,
    'name' => null,
    'id' => null,
    'options' => [],
    'selected' => null,
    'placeholder' => null,
    'hint' => null,
    'error' => null,
])

@php
    $id ??= $name ? 'ui-'.preg_replace('/[^A-Za-z0-9_-]+/', '-', trim($name, '[]')) : 'ui-'.uniqid();
    $key = $name ? trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.') : null;
    $message = $error ?? ($key && isset($errors) && $errors instanceof \Illuminate\Support\ViewErrorBag ? $errors->first($key) : null);
    $message = $message ?: null;
    $describedBy = trim(($hint ? $id.'-hint ' : '').($message ? $id.'-error' : ''));

    // Browsers send nothing for a multiple select with no option chosen, so when
    // the form comes back with old input, a missing key means "none selected".
    $request = request();
    $noneChosen = $key && $attributes->get('multiple') && $request->hasSession() && $request->session()->hasOldInput();
    $current = $key ? old($key, $noneChosen ? [] : $selected) : $selected;
    $currentValues = array_map(
        fn ($item) => (string) ($item instanceof \BackedEnum ? $item->value : $item),
        $current instanceof \Illuminate\Contracts\Support\Arrayable ? $current->toArray() : \Illuminate\Support\Arr::wrap($current),
    );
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

    <div class="relative">
        <select
            id="{{ $id }}"
            @if ($name) name="{{ $name }}" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
            @if ($message) aria-invalid="true" @endif
            {{ $attributes->class([
                'block h-10 w-full appearance-none rounded-lg border bg-white py-0 ps-3 pe-9 text-sm text-zinc-900 shadow-sm focus:outline-2 focus:-outline-offset-1 disabled:cursor-not-allowed disabled:bg-zinc-50 dark:bg-zinc-900 dark:text-zinc-100',
                'border-zinc-300 focus:outline-brand-600 dark:border-zinc-700 dark:focus:outline-brand-500' => ! $message,
                'border-red-500 focus:outline-red-600' => $message,
            ]) }}
        >
            @if ($placeholder !== null)
                <option value="" @selected($currentValues === [])>{{ $placeholder }}</option>
            @endif

            @foreach ($options as $value => $text)
                @if (is_array($text))
                    <optgroup label="{{ $value }}">
                        @foreach ($text as $groupValue => $groupText)
                            <option value="{{ $groupValue }}" @selected(in_array((string) $groupValue, $currentValues, true))>{{ $groupText }}</option>
                        @endforeach
                    </optgroup>
                @else
                    <option value="{{ $value }}" @selected(in_array((string) $value, $currentValues, true))>{{ $text }}</option>
                @endif
            @endforeach

            {{ $slot }}
        </select>

        <svg class="pointer-events-none absolute end-3 top-1/2 size-4 -translate-y-1/2 text-zinc-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" />
        </svg>
    </div>

    @if ($hint)
        <p id="{{ $id }}-hint" class="text-xs text-zinc-600 dark:text-zinc-400">{{ $hint }}</p>
    @endif

    @if ($message)
        <p id="{{ $id }}-error" class="text-xs font-medium text-red-700 dark:text-red-400">{{ $message }}</p>
    @endif
</div>
