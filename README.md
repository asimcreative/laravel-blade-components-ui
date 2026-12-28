# Laravel Blade Components UI: Tailwind CSS 4 Blade components for Laravel

Laravel Blade Components UI is a free, open-source kit of fourteen accessible Tailwind CSS 4 Blade components for Laravel 12 and 13 (button, input, select, textarea, checkbox, alert, badge, card, modal, dropdown, table, pagination, tabs and avatar) with dark mode, validation errors and old input built in. It is built by [Muhammad Asim Saleem](https://www.asimsaleem.dev).

**[Live preview of every component](https://asimcreative.github.io/laravel-blade-components-ui/)**

[![CI](https://github.com/asimcreative/laravel-blade-components-ui/actions/workflows/ci.yml/badge.svg)](https://github.com/asimcreative/laravel-blade-components-ui/actions/workflows/ci.yml) [![Latest Version](https://img.shields.io/packagist/v/asimcreative/laravel-blade-components-ui.svg)](https://packagist.org/packages/asimcreative/laravel-blade-components-ui) [![Total Downloads](https://img.shields.io/packagist/dt/asimcreative/laravel-blade-components-ui.svg)](https://packagist.org/packages/asimcreative/laravel-blade-components-ui) [![Laravel](https://img.shields.io/badge/Laravel-12.x%20%7C%2013.x-FF2D20?style=flat-square&logo=laravel&logoColor=white)](https://laravel.com) [![Tailwind CSS 4](https://img.shields.io/badge/Tailwind%20CSS-4-38BDF8?style=flat-square)](https://tailwindcss.com) [![License: MIT](https://img.shields.io/badge/License-MIT-00dca0?style=flat-square)](LICENSE)

```bash
composer require asimcreative/laravel-blade-components-ui
```

The modal and dropdown use native HTML (`<dialog>`, `<details>`) and the tabs follow the WAI-ARIA tabs pattern with a small inline handler, so there is no Alpine.js or other JavaScript library to install.

[![Laravel Blade Components UI preview page: Tailwind CSS 4 Blade components with a Blade code example and the installation steps](docs/screenshot.png)](https://asimcreative.github.io/laravel-blade-components-ui/)

```blade
<x-ui::input label="Email" name="email" type="email" required />

<x-ui::modal.trigger target="delete-order" variant="danger">Delete order</x-ui::modal.trigger>

<x-ui::modal id="delete-order" title="Delete order #1042?">
    This cannot be undone.
    <x-slot:footer>
        <x-ui::modal.close>Cancel</x-ui::modal.close>
        <x-ui::button variant="danger" type="submit" form="delete-form">Delete</x-ui::button>
    </x-slot:footer>
</x-ui::modal>
```

## Contents

- [Features](#features)
- [Installation](#installation)
- [Components](#components)
- [Customising](#customising)
- [Accessibility](#accessibility)
- [FAQ](#faq)
- [Building the preview page](#building-the-preview-page)
- [Testing](#testing)
- [License](#license)

## Features

- 14 anonymous Blade components under the `x-ui::` namespace, plus sub-components (`modal.trigger`, `dropdown.item`, `tabs.tab` ...)
- Tailwind CSS 4: one `@import` line, a `brand` colour scale you can change in your own `@theme`
- Dark mode on every component through Tailwind's `dark:` variant
- Form fields read the `$errors` bag and `old()` input by themselves, including array names like `items[0][qty]`
- No JavaScript framework: native `<dialog>` modal, `<details>` dropdown, WAI-ARIA tabs with a small inline handler
- Your attributes and classes merge in: `<x-ui::button class="w-full" wire:click="save">`
- Publishable views to change any markup
- Pagination component and a `ui::pagination` view for `$posts->links()`
- RTL-friendly logical properties (`ps-`, `pe-`, `start-`, `end-`) and Urdu-name initials in the avatar
- Laravel 12 and 13, PHP 8.2+

## Installation

```bash
composer require asimcreative/laravel-blade-components-ui
```

The service provider is auto-discovered. Then add the package stylesheet to your Tailwind CSS 4 entry file, after Tailwind itself:

```css
/* resources/css/app.css */
@import "tailwindcss";
@import "../../vendor/asimcreative/laravel-blade-components-ui/resources/css/ui.css";
```

That file tells Tailwind to scan the component views (`@source`) and defines the `brand` colour scale. Build your assets as usual (`npm run dev` or `npm run build`).

**Requirements:** PHP 8.2+, Laravel 12 or 13, Tailwind CSS 4.

## Components

### Button

```blade
<x-ui::button>Save</x-ui::button>
<x-ui::button variant="secondary">Cancel</x-ui::button>
<x-ui::button variant="outline" size="sm">Export</x-ui::button>
<x-ui::button variant="ghost">More</x-ui::button>
<x-ui::button variant="danger" type="submit">Delete</x-ui::button>
<x-ui::button href="/orders" size="lg">View orders</x-ui::button>
<x-ui::button disabled>Saving...</x-ui::button>
```

| Prop | Values | Default |
| :--- | :--- | :--- |
| `variant` | `primary`, `secondary`, `outline`, `ghost`, `danger` | `primary` |
| `size` | `sm`, `md`, `lg` | `md` |
| `href` | URL: renders an `<a>` instead of a `<button>` | `null` |
| `type` | `button`, `submit`, `reset` | `button` |
| `disabled` | boolean; on a link it removes the `href` and sets `aria-disabled` | `false` |

### Input, textarea, select and checkbox

```blade
<x-ui::input label="Full name" name="name" hint="As written on your CNIC." required />
<x-ui::input label="Password" name="password" type="password" />

<x-ui::textarea label="Delivery address" name="address" rows="3" />

<x-ui::select label="City" name="city" placeholder="Choose a city" :options="$cities" :selected="$user->city" />

<x-ui::select label="Branch" name="branch" :options="[
    'Sindh'  => ['khi' => 'Karachi', 'hyd' => 'Hyderabad'],
    'Punjab' => ['lhe' => 'Lahore'],
]" />

<x-ui::checkbox label="Cash on delivery" name="cod" hint="Pay when the parcel arrives." checked />
<x-ui::checkbox label="Monday" name="days[]" value="mon" />
```

Shared props: `label`, `name`, `id` (defaults to `ui-{name}`), `hint`, `error`. Anything else (`placeholder`, `required`, `autocomplete`, `wire:model` ...) goes straight to the field.

- **Errors:** the first message for the field is read from `$errors`, so after a failed `$request->validate()` the field turns red, gets `aria-invalid="true"` and shows the message. Pass `error="..."` to set it yourself.
- **Old input:** the previous value comes back after a redirect with errors (passwords never do).
- **Array names:** `name="items[0][qty]"` reads the `items.0.qty` error and old value.
- **Select:** `options` is `value => label`, or `group => [value => label]` for `<optgroup>`. `selected` is a value or a backed enum, or with `multiple` an array or a collection. You can also put your own `<option>` tags in the slot.

### Alert

```blade
<x-ui::alert title="Heads up">Laravel 13 support is here.</x-ui::alert>
<x-ui::alert variant="success">Order placed.</x-ui::alert>
<x-ui::alert variant="warning">Your card expires next month.</x-ui::alert>
<x-ui::alert variant="danger" title="Payment failed" dismissible>Try another card.</x-ui::alert>
```

`variant`: `info`, `success`, `warning`, `danger`. Warning and danger use `role="alert"`, the others `role="status"`. `dismissible` adds a close button that removes the alert.

### Badge

```blade
<x-ui::badge color="green" dot>Paid</x-ui::badge>
```

`color`: `gray`, `brand`, `green`, `yellow`, `red`, `blue`. `dot` adds a small status dot.

### Avatar

```blade
<x-ui::avatar src="{{ $user->photo_url }}" name="{{ $user->name }}" />
<x-ui::avatar name="Ayesha Khan" size="lg" />   {{-- initials: AK --}}
<x-ui::avatar size="xl" square />               {{-- placeholder icon --}}
```

`size`: `xs`, `sm`, `md`, `lg`, `xl`. Initials come from the first and last word of the name and work for Urdu names too.

### Card

```blade
<x-ui::card title="This month" description="1 to 30 November">
    Rs 248,500 from 312 orders

    <x-slot:footer>
        <x-ui::button size="sm">View report</x-ui::button>
    </x-slot:footer>
</x-ui::card>
```

Props: `title`, `description`, `padding` (`false` for edge-to-edge content). Slots: `header` (replaces the title area), `footer`.

### Modal

```blade
<x-ui::modal.trigger target="edit-address">Edit address</x-ui::modal.trigger>

<x-ui::modal id="edit-address" title="Delivery address" size="lg">
    <form id="address-form" method="POST" action="/address">
        @csrf
        <x-ui::textarea name="address" label="Address" />
    </form>

    <x-slot:footer>
        <x-ui::modal.close>Cancel</x-ui::modal.close>
        <x-ui::button type="submit" form="address-form">Save</x-ui::button>
    </x-slot:footer>
</x-ui::modal>
```

Built on the native `<dialog>` element, opened with `showModal()`. The browser handles the focus trap, the backdrop, the top layer and Escape. A click on the backdrop also closes it.

| Component | Props |
| :--- | :--- |
| `modal` | `id` (required), `title`, `size` (`sm`, `md`, `lg`, `xl`), `close-button` (default `true`), `footer` slot |
| `modal.trigger` | `target` (the modal id), plus every button prop |
| `modal.close` | every button prop; closes the nearest dialog |

Open a modal from your own JavaScript with `document.getElementById('edit-address').showModal()`.

The trigger, the close button and the backdrop click use small inline `onclick` handlers. If your site sends a strict Content Security Policy (no `'unsafe-inline'` in `script-src`), the browser blocks them; see [Content Security Policy](#content-security-policy).

### Dropdown

```blade
<x-ui::dropdown label="Order actions" align="end">
    <x-ui::dropdown.item href="/orders/1042/invoice">View invoice</x-ui::dropdown.item>
    <x-ui::dropdown.divider />
    <x-ui::dropdown.item danger type="submit" form="cancel-order">Cancel order</x-ui::dropdown.item>
</x-ui::dropdown>

{{-- Custom trigger --}}
<x-ui::dropdown>
    <x-slot:trigger><x-ui::avatar :name="auth()->user()->name" /></x-slot:trigger>
    <x-ui::dropdown.item href="/profile">Profile</x-ui::dropdown.item>
</x-ui::dropdown>
```

A native `<details>` element: it opens with a click, Enter or Space, and closes with Escape, a second click, or when focus leaves the menu. Props: `label`, `align` (`start`, `end`), `width` (a Tailwind class, default `w-56`). Items are links with `href`, buttons without; `danger` colours an item red.

### Tabs

```blade
<x-ui::tabs name="settings" label="Account settings">
    <x-ui::tabs.tab label="Profile" checked>...</x-ui::tabs.tab>
    <x-ui::tabs.tab label="Payments">...</x-ui::tabs.tab>
    <x-ui::tabs.tab label="Notifications">...</x-ui::tabs.tab>
</x-ui::tabs>
```

The tabs follow the [WAI-ARIA tabs pattern](https://www.w3.org/WAI/ARIA/apg/patterns/tabs/): a `role="tablist"` (named by `label`) holds `role="tab"` buttons with `aria-selected` and `aria-controls`, and each panel is a `role="tabpanel"` with `aria-labelledby` and `tabindex="0"`. Only the selected tab is in the Tab order (`tabindex="0"`, the others `-1`). Left and Right arrows move between tabs and wrap around (reversed in right-to-left text), Home and End jump to the first and last tab, and the tab that gets focus is selected straight away.

Give each tab group on a page its own `name`, and mark the tab to open first `checked`; without one, the first tab is selected. Each tab gets the id `{name}-{label}` unless you pass `id`, and its panel gets `{id}-panel`. Attributes and classes on `tabs.tab` go to its panel.

Switching tabs needs JavaScript: a small inline handler on the tablist, or the bundled script in [CSP-safe mode](#content-security-policy). With JavaScript turned off, the selected tab's panel is still shown.

### Table

```blade
<x-ui::table striped caption="Latest orders">
    <x-slot:head>
        <th>Order</th><th>Customer</th><th class="text-end">Total</th>
    </x-slot:head>

    @foreach ($orders as $order)
        <tr>
            <td>{{ $order->number }}</td>
            <td>{{ $order->customer }}</td>
            <td class="text-end">{{ $order->total }}</td>
        </tr>
    @endforeach
</x-ui::table>
```

Write plain `<tr>`, `<th>` and `<td>`; the table styles them. Props: `striped`, `hover` (default `true`), `caption`. The table scrolls sideways on small screens.

### Pagination

```blade
<x-ui::pagination :paginator="$orders" />

{{-- or with the paginator's own method --}}
{{ $orders->links('ui::pagination') }}
```

To make it the default everywhere, in a service provider:

```php
use Illuminate\Pagination\Paginator;

Paginator::defaultView('ui::pagination');
Paginator::defaultSimpleView('ui::pagination');
```

Works with `paginate()` (page numbers and "Showing 1 to 10 of 240 results") and `simplePaginate()` (previous and next only). On phones the page numbers collapse to "Page 3 / 24".

## Customising

### Brand colour

Buttons, focus rings, active tabs and checkboxes use the `brand` scale (green by default). Override any shade after the import:

```css
@import "tailwindcss";
@import "../../vendor/asimcreative/laravel-blade-components-ui/resources/css/ui.css";

@theme {
    --color-brand-500: var(--color-indigo-500);
    --color-brand-600: var(--color-indigo-600);
    --color-brand-700: var(--color-indigo-700);
    --color-brand-800: var(--color-indigo-800);
}
```

### Classes and attributes

Classes you pass are added to the component's main element, and other attributes are passed through:

```blade
<x-ui::button class="w-full" wire:click="save" data-test="save-button">Save</x-ui::button>
<x-ui::input name="search" wire:model.live="search" placeholder="Search orders" />
```

### Changing the markup

Publish the views and edit them; your copies in `resources/views/vendor/ui` win over the package views:

```bash
php artisan vendor:publish --tag=ui-views
```

Published views live inside your app, so Tailwind's automatic source detection already scans them.

### Content Security Policy

By default the modal, the dropdown, the tabs and dismissible alerts use a few short inline event handlers (`onclick`, `onkeydown`, `onfocusout`). A Content Security Policy without `'unsafe-inline'` in `script-src` blocks them, and a nonce does not help: nonces apply to `<script>` elements, not to event handler attributes.

For a strict CSP, turn on CSP-safe mode. The components then render `data-ui-*` attributes instead of inline handlers, and a small script that ships with the package adds the same behaviour:

```dotenv
BLADE_UI_CSP=true
```

```js
// resources/js/app.js
import '../../vendor/asimcreative/laravel-blade-components-ui/resources/js/blade-ui.js';
```

Publish the config with `php artisan vendor:publish --tag=ui-config` if you prefer to set `csp` in `config/blade-ui.php`. Forms and everything else need no JavaScript in either mode.

### Dark mode

Components use Tailwind's `dark:` variant, so they follow whatever dark mode setup your app has: the system preference by default, or a class if you set one up:

```css
@custom-variant dark (&:where(.dark, .dark *));
```

## Accessibility

- Labels are tied to fields with `for`/`id`; hints and errors are linked with `aria-describedby`, and invalid fields get `aria-invalid`.
- Required fields show a visual asterisk that is hidden from screen readers (the `required` attribute already announces it).
- Visible focus rings on every interactive element (`focus-visible`).
- The modal is a real modal dialog with a labelled title; the dropdown is built on an element browsers already make keyboard accessible.
- Tabs follow the WAI-ARIA tabs pattern: `tablist`, `tab` and `tabpanel` roles, `aria-selected`, roving `tabindex`, and arrow, Home and End keys.
- Pagination uses `aria-current="page"`, `rel="prev"`/`rel="next"` and screen-reader labels for the arrows.
- Colour pairs were picked for WCAG AA contrast in both themes.

## FAQ

### Is Laravel Blade Components UI free?

Yes. It is open source under the MIT License and installs from Packagist with `composer require asimcreative/laravel-blade-components-ui`.

### Which Laravel and PHP versions are supported?

Laravel 12 and 13 on PHP 8.2 or newer, with Tailwind CSS 4. CI runs the tests on PHP 8.2, 8.3 and 8.4 with Laravel 12, on PHP 8.3 and 8.4 with Laravel 13, and once with the lowest allowed dependency versions.

### Do I need Alpine.js or Livewire?

No. Nothing in the package needs JavaScript beyond a few short inline handlers on the modal, dropdown, tabs and alert (or the small bundled script in [CSP-safe mode](#content-security-policy)). It works fine alongside Alpine and Livewire if you use them.

### Can I use these components in Livewire?

Yes. Use `wire:model` on the form components and `wire:click` on buttons; the attributes are passed through.

### Does it work with Tailwind CSS 3?

The classes are mostly compatible, but the setup (`@import`, `@source`, `@theme`) is Tailwind 4. For Tailwind 3, add the package views to `content` in `tailwind.config.js` and define a `brand` colour there.

### Why does a component show without styles?

Tailwind did not scan the package views. Check that `ui.css` is imported in the CSS file your layout loads, and rebuild your assets.

### Which browsers are supported?

Current versions of Chrome, Edge, Firefox and Safari. `<dialog>` and `<details>` have been supported by all of them for years. `closedby="any"` (backdrop click) is a progressive enhancement, and the modal also closes on backdrop click through its own handler.

## Building the preview page

The [preview page](https://asimcreative.github.io/laravel-blade-components-ui/) (`index.html` in this repository) is rendered by the real components, so it always shows the current markup:

```bash
composer install
npm install
npm run build   # renders preview/index.blade.php to index.html, then compiles assets/preview.css
```

Examples live in `preview/examples.php`; each one is rendered and shown next to its source code.

## Testing

```bash
composer install
composer test
```

The tests render every component and check props, variants, slots, error and old-input handling, pagination, view publishing and overrides, and that the preview page is current, uses only local assets and has its SEO tags.

## Related

- [laravel-pakistan-rules](https://github.com/asimcreative/laravel-pakistan-rules): validation rules for CNIC, mobile numbers and IBAN, to pair with these form components.
- [css-ui-components](https://github.com/asimcreative/css-ui-components): plain CSS UI components without a framework.

## License

Released under the [MIT License](LICENSE).

Not affiliated with or endorsed by Laravel or Tailwind Labs. Laravel and Tailwind CSS are trademarks of their respective owners.

Built by [Asim Saleem](https://www.asimsaleem.dev).
