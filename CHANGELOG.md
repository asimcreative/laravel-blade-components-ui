# Changelog

All notable changes to `asimcreative/laravel-blade-components-ui` are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

## Unreleased

### Fixed

- Input and textarea: a form with repeated fields such as `name="phones[]"` threw `htmlspecialchars(): Argument #1 ($string) must be of type string, array given` when it was shown again after a failed submission, because the old input for that name is the whole list. Such a field now shows the `value` (or slot) it was given. To restore what was typed, use indexed names such as `name="phones[0]"`.

## 1.0.3 - 2026-12-21

### Fixed

- A `multiple` select with every option deselected got its `selected` default back after a failed form submission, because browsers send nothing for an empty multiple select. It now stays empty, like the checkbox.
- Select: `selected` now also takes a collection (`$user->roles->pluck('id')`), which silently selected nothing before, and a backed enum, which threw an error.
- Checkbox groups: a value with a space (`name="cities[]" value="Dera Ghazi Khan"`) gave an id with spaces, so `aria-describedby` pointed to several ids that do not exist and screen readers never read the hint or the error. Spaces in the value now become dashes in the id.
- A checkbox the user unchecked is no longer shown checked again after a failed form submission. Browsers send nothing for an unchecked box, so with old input in the session the component fell back to its `checked` default. Now, when the request has old input, a missing value means unchecked; the default only applies on a fresh form. This also covers `name="days[]"` groups.

## 1.0.2 - 2026-12-17

### Changed

- Tabs follow the WAI-ARIA tabs pattern instead of CSS-only radio buttons: a `role="tablist"` (named by `label`) of `role="tab"` buttons with `aria-selected`, `aria-controls` and a roving `tabindex`, and `role="tabpanel"` panels with `aria-labelledby` and `tabindex="0"`. Left and Right arrows move between tabs and wrap (reversed in right-to-left text), Home and End jump to the first and last tab, and focus and selection move together. Switching uses an inline handler, or `data-ui-tabs` and `resources/js/blade-ui.js` in CSP-safe mode. The Blade API is unchanged (`name`, `label`, `tabs.tab` with `label`, `id`, `checked`); when no tab is `checked`, the first tab is now selected.

## 1.0.1 - 2026-12-16

### Added

- CSP-safe mode (`BLADE_UI_CSP=true` or `config/blade-ui.php`, publish tag `ui-config`): the modal, modal trigger and close button, dropdown and dismissible alert render `data-ui-*` attributes instead of inline event handlers, and `resources/js/blade-ui.js` adds the same behaviour from your own bundle. Off by default, so existing markup is unchanged.

### Changed

- README: install from GitHub through a Composer VCS repository (the package is not on Packagist yet), Packagist and static test-count badges removed, new Content Security Policy section, and a note that the CSS-only tabs are announced as a radio group rather than WAI-ARIA tabs.

## 1.0.0 - 2026-12-16

### Added

- Anonymous Blade components under the `x-ui::` namespace: button, input, select, textarea, checkbox, alert, badge, avatar, card, modal (with `modal.trigger` and `modal.close`), dropdown (with `dropdown.item` and `dropdown.divider`), tabs (with `tabs.tab`), table and pagination.
- Modal on the native `<dialog>` element, dropdown on `<details>`, CSS-only tabs on radio buttons: no JavaScript library needed.
- Form fields read the `$errors` bag and `old()` input, including array field names, with `aria-invalid` and `aria-describedby` wiring.
- `ui::pagination` view for `$paginator->links()` and `Paginator::defaultView()`.
- Tailwind CSS 4 stylesheet (`resources/css/ui.css`) with `@source` for the views and an overridable `brand` colour scale.
- Dark mode through Tailwind's `dark:` variant on every component.
- Publishable views (`--tag=ui-views`).
- Static preview page (`index.html`) rendered by the real components, with compiled CSS and a build script.
- Support for Laravel 12 and 13 on PHP 8.2+.
