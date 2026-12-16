# Changelog

All notable changes to `asimcreative/laravel-blade-components-ui` are documented in this file.

The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses [Semantic Versioning](https://semver.org/).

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
