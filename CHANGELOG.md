# Changelog

All notable changes to `asimcreative/laravel-blade-components-ui` are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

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
