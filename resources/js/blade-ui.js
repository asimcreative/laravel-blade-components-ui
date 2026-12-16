/*
 * CSP-safe behaviour for laravel-blade-components-ui.
 *
 * Only needed when config('blade-ui.csp') is true. The components then render
 * data-ui-* attributes instead of inline event handlers, and this file adds the
 * same behaviour with delegated event listeners. Import it from your own bundle,
 * for example in resources/js/app.js:
 *
 *   import '../../vendor/asimcreative/laravel-blade-components-ui/resources/js/blade-ui.js';
 */
(() => {
    if (typeof document === 'undefined' || document.documentElement.dataset.uiReady) {
        return;
    }
    document.documentElement.dataset.uiReady = '1';

    document.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        if (!target) {
            return;
        }

        const open = target.closest('[data-ui-open]');
        if (open) {
            document.getElementById(open.getAttribute('data-ui-open'))?.showModal();
            return;
        }

        const close = target.closest('[data-ui-close]');
        if (close) {
            close.closest('dialog')?.close();
            return;
        }

        const dismiss = target.closest('[data-ui-dismiss]');
        if (dismiss) {
            dismiss.closest('[role]')?.remove();
            return;
        }

        // A click on the backdrop of a modal lands on the <dialog> itself.
        if (target.matches('dialog[data-ui-modal]')) {
            target.close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape' || !(event.target instanceof Element)) {
            return;
        }
        const dropdown = event.target.closest('details[data-ui-dropdown]');
        if (dropdown?.open) {
            dropdown.open = false;
            dropdown.querySelector('summary')?.focus();
        }
    });

    document.addEventListener('focusout', (event) => {
        if (!(event.target instanceof Element)) {
            return;
        }
        const dropdown = event.target.closest('details[data-ui-dropdown]');
        if (dropdown?.open && !dropdown.contains(event.relatedTarget)) {
            dropdown.open = false;
        }
    });
})();
