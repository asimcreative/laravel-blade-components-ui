<?php

return [

    /*
    |--------------------------------------------------------------------------
    | CSP-safe mode
    |--------------------------------------------------------------------------
    |
    | By default the modal, dropdown, tabs and dismissible alert use small
    | inline event handlers (onclick, onkeydown, onfocusout). A Content Security
    | Policy without 'unsafe-inline' for scripts blocks those handlers.
    |
    | Set this to true to render data-ui-* attributes instead and load
    | resources/js/blade-ui.js from your own bundle, which adds the same
    | behaviour with event listeners.
    |
    */

    'csp' => (bool) env('BLADE_UI_CSP', false),

];
