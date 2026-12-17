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

    // Tabs: select one tab, show its panel and make it the only tab in the Tab order.
    const selectTab = (tab) => {
        for (const t of tab.closest('[role="tablist"]').querySelectorAll('[role="tab"]')) {
            t.setAttribute('aria-selected', String(t === tab));
            t.tabIndex = t === tab ? 0 : -1;
            const panel = document.getElementById(t.getAttribute('aria-controls'));
            if (panel) {
                panel.hidden = t !== tab;
            }
        }
    };

    document.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;
        if (!target) {
            return;
        }

        const tab = target.closest('[data-ui-tabs] [role="tab"]');
        if (tab) {
            selectTab(tab);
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
        if (!(event.target instanceof Element)) {
            return;
        }

        // Arrow keys move between tabs (wrapping, reversed in right-to-left
        // text), Home and End jump to the first and last tab; focus and
        // selection move together.
        const tablist = event.target.closest('[data-ui-tabs]');
        if (tablist && event.target.matches('[role="tab"]') && !(event.altKey || event.ctrlKey || event.metaKey)) {
            const tabs = [...tablist.querySelectorAll('[role="tab"]')];
            const i = tabs.indexOf(event.target);
            const step = getComputedStyle(tablist).direction === 'rtl' ? -1 : 1;
            const next = { ArrowLeft: i - step, ArrowRight: i + step, Home: 0, End: tabs.length - 1 }[event.key];
            if (next !== undefined) {
                event.preventDefault();
                const tab = tabs[(next + tabs.length) % tabs.length];
                tab.focus();
                selectTab(tab);
                return;
            }
        }

        if (event.key !== 'Escape') {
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
