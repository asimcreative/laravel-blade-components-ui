@props([
    'name' => 'tabs',
    'label' => null,
])

@php
    // WAI-ARIA tabs: the tablist may only hold tabs, so the panels have to sit
    // after it. Each tabs.tab renders its tab and its panel between comment
    // markers; split them here. Exactly one tab is selected: the first one
    // marked "checked", or the first tab when none is.
    preg_match_all('/<!--ui-tab-->(.*?)<!--ui-tabpanel-->(.*?)<!--\/ui-tab-->/s', (string) $slot, $parts, PREG_SET_ORDER);

    $selected = 0;
    foreach ($parts as $i => $part) {
        if (str_contains($part[1], 'aria-selected="true"')) {
            $selected = $i;
            break;
        }
    }

    $tabs = [];
    $panels = [];
    foreach ($parts as $i => $part) {
        $on = $i === $selected;
        $tabs[] = preg_replace(
            ['/aria-selected="(?:true|false)"/', '/tabindex="-?\d+"/'],
            ['aria-selected="'.($on ? 'true' : 'false').'"', 'tabindex="'.($on ? '0' : '-1').'"'],
            trim($part[1]),
            1,
        );
        $panels[] = preg_replace('/^(<div\b[^>]*?tabindex="0")(?: hidden)?/', '$1'.($on ? '' : ' hidden'), trim($part[2]), 1);
    }
@endphp

{{--
    Arrow keys move between the tabs (wrapping, reversed in right-to-left text),
    Home and End jump to the first and last tab, and moving focus selects the
    tab (automatic activation).
--}}
<div {{ $attributes }}>
    <div
        role="tablist"
        @if ($label) aria-label="{{ $label }}" @endif
        @if (config('blade-ui.csp'))
        data-ui-tabs
        @else
        onclick="const tab = event.target.closest('[role=tab]'); if (tab) for (const t of this.querySelectorAll('[role=tab]')) { t.setAttribute('aria-selected', t === tab); t.tabIndex = t === tab ? 0 : -1; document.getElementById(t.getAttribute('aria-controls')).hidden = t !== tab; }"
        onkeydown="const tabs = [...this.querySelectorAll('[role=tab]')], i = tabs.indexOf(event.target), rtl = getComputedStyle(this).direction === 'rtl', n = { ArrowLeft: rtl ? i + 1 : i - 1, ArrowRight: rtl ? i - 1 : i + 1, Home: 0, End: tabs.length - 1 }[event.key]; if (i > -1 && n !== undefined && !(event.altKey || event.ctrlKey || event.metaKey)) { event.preventDefault(); const tab = tabs[(n + tabs.length) % tabs.length]; tab.focus(); tab.click(); }"
        @endif
        class="flex flex-wrap"
    >
        {!! implode("\n        ", $tabs) !!}
        <span class="flex-1 border-b-2 border-zinc-200 dark:border-zinc-800" aria-hidden="true"></span>
    </div>
    {!! implode("\n    ", $panels) !!}
</div>
