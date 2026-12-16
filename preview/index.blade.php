@php
    $title = 'Laravel Blade Components UI: Tailwind CSS 4 component kit';
    $description = 'Tailwind CSS 4 Blade components for Laravel: button, input, select, textarea, checkbox, alert, badge, card, modal on native dialog, dropdown, table, pagination, tabs and avatar. No Alpine, dark mode, publishable views.';
    $url = 'https://asimcreative.github.io/laravel-blade-components-ui/';
    $repo = 'https://github.com/asimcreative/laravel-blade-components-ui';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $description }}">
    <meta name="author" content="Muhammad Asim Saleem">
    <link rel="canonical" href="{{ $url }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ $url }}">
    <meta property="og:site_name" content="Laravel Blade Components UI">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#09090b" media="(prefers-color-scheme: dark)">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23007a55'/%3E%3Cpath d='M9 10h4v12H9zM15 10h8v4h-8zM15 16h8v6h-8z' fill='%23fff'/%3E%3C/svg%3E">
    <link rel="stylesheet" href="assets/preview.css">
    <script>
        (function () {
            var saved = null;
            try { saved = localStorage.getItem('ui-theme'); } catch (e) {}
            var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.classList.toggle('dark', dark);
        })();
    </script>
</head>
<body class="min-h-dvh bg-white text-zinc-900 antialiased dark:bg-zinc-950 dark:text-zinc-100">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-brand-700 focus:px-4 focus:py-2 focus:text-white">Skip to content</a>

    <header class="sticky top-0 z-30 border-b border-zinc-200 bg-white/90 backdrop-blur dark:border-zinc-800 dark:bg-zinc-950/90">
        <div class="mx-auto flex h-14 max-w-6xl items-center justify-between gap-3 px-4">
            <a href="#top" class="flex items-center gap-2 font-semibold">
                <span class="grid size-7 place-items-center rounded-lg bg-brand-700 font-mono text-xs text-white dark:bg-brand-500 dark:text-zinc-950" aria-hidden="true">ui</span>
                <span>Blade Components UI</span>
            </a>
            <div class="flex items-center gap-1">
                <a href="{{ $repo }}" class="rounded-lg px-3 py-2 text-sm font-medium text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800">GitHub</a>
                <button type="button" id="theme-toggle" class="rounded-lg p-2 text-zinc-700 hover:bg-zinc-100 focus-visible:outline-2 focus-visible:outline-brand-600 dark:text-zinc-300 dark:hover:bg-zinc-800" aria-label="Switch between light and dark theme" onclick="(function (b) { var d = document.documentElement.classList.toggle('dark'); try { localStorage.setItem('ui-theme', d ? 'dark' : 'light'); } catch (e) {} b.setAttribute('aria-pressed', d); })(this)">
                    <svg class="size-5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
                    <svg class="hidden size-5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                </button>
            </div>
        </div>
    </header>

    <div id="top" class="mx-auto max-w-6xl px-4">
        <section class="py-12 sm:py-16">
            <p class="text-sm font-semibold text-brand-700 dark:text-brand-400">Laravel 12 and 13 &middot; Tailwind CSS 4 &middot; v{{ $version }}</p>
            <h1 class="mt-3 max-w-3xl text-3xl font-bold tracking-tight text-balance sm:text-5xl">Tailwind CSS 4 Blade components for Laravel</h1>
            <p class="mt-4 max-w-2xl text-lg text-zinc-600 dark:text-zinc-400">
                Fourteen accessible <code class="rounded bg-zinc-100 px-1.5 py-0.5 text-base dark:bg-zinc-800">&lt;x-ui::*&gt;</code> components with dark mode, validation errors and old input built in. The modal, dropdown and tabs use native HTML, so there is no Alpine.js or other JavaScript to load.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <x-ui::button href="#install" size="lg">Get started</x-ui::button>
                <x-ui::button :href="$repo" size="lg" variant="outline">View on GitHub</x-ui::button>
            </div>
        </section>

        <div class="lg:grid lg:grid-cols-[12rem_minmax(0,1fr)] lg:gap-10">
            <nav aria-label="Components" class="hidden lg:block">
                <ul class="sticky top-20 space-y-1 text-sm">
                    <li><a href="#install" class="block rounded-md px-3 py-1.5 text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800">Installation</a></li>
                    @foreach ($sections as $id => $section)
                        <li><a href="#{{ $id }}" class="block rounded-md px-3 py-1.5 text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800">{{ $section['title'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <main id="main" class="min-w-0 space-y-16 pb-16">
                <section id="install" class="scroll-mt-20">
                    <h2 class="text-2xl font-bold tracking-tight">Installation</h2>
                    <p class="mt-2 text-zinc-600 dark:text-zinc-400">Install the package, then add one line to your Tailwind stylesheet so it scans the component views and picks up the brand colour. It is not on Packagist yet, so Composer installs it straight from GitHub.</p>
                    <pre class="mt-4 overflow-x-auto rounded-xl bg-zinc-950 p-4 text-sm text-zinc-100 ring-1 ring-zinc-800"><code>composer config repositories.laravel-blade-components-ui vcs https://github.com/asimcreative/laravel-blade-components-ui
composer require asimcreative/laravel-blade-components-ui:^1.0</code></pre>
                    <pre class="mt-3 overflow-x-auto rounded-xl bg-zinc-950 p-4 text-sm text-zinc-100 ring-1 ring-zinc-800"><code>/* resources/css/app.css */
@@import "tailwindcss";
@@import "../../vendor/asimcreative/laravel-blade-components-ui/resources/css/ui.css";</code></pre>
                </section>

                @foreach ($sections as $id => $section)
                    <section id="{{ $id }}" class="scroll-mt-20" aria-labelledby="{{ $id }}-heading">
                        <h2 id="{{ $id }}-heading" class="text-2xl font-bold tracking-tight">{{ $section['title'] }}</h2>
                        <p class="mt-2 text-zinc-600 dark:text-zinc-400">{{ $section['intro'] }}</p>

                        @foreach ($section['examples'] as $example)
                            <figure class="mt-6 overflow-hidden rounded-xl border border-zinc-200 dark:border-zinc-800">
                                <figcaption class="border-b border-zinc-200 bg-zinc-50 px-4 py-2 text-xs font-medium tracking-wide text-zinc-600 uppercase dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400">{{ $example['label'] }}</figcaption>
                                <div @class([
                                    'bg-white p-5 dark:bg-zinc-950',
                                    'flex flex-wrap items-center gap-3' => in_array($id, ['button', 'badge', 'avatar', 'modal', 'dropdown'], true),
                                    'grid max-w-md gap-4' => in_array($id, ['input', 'select', 'textarea', 'checkbox'], true),
                                    'grid gap-3' => $id === 'alert',
                                ])>
                                    {!! $example['html'] !!}
                                </div>
                                <pre class="overflow-x-auto border-t border-zinc-200 bg-zinc-950 p-4 text-xs leading-relaxed text-zinc-100 dark:border-zinc-800"><code>{{ $example['code'] }}</code></pre>
                            </figure>
                        @endforeach
                    </section>
                @endforeach
            </main>
        </div>
    </div>

    <footer class="border-t border-zinc-200 dark:border-zinc-800">
        <div class="mx-auto flex max-w-6xl flex-col gap-2 px-4 py-8 text-sm text-zinc-600 sm:flex-row sm:items-center sm:justify-between dark:text-zinc-400">
            <p>Built by <a href="https://www.asimsaleem.dev" class="font-medium text-zinc-900 underline decoration-zinc-300 underline-offset-4 hover:decoration-current dark:text-zinc-100 dark:decoration-zinc-600">Asim Saleem</a>. Released under the MIT License.</p>
            <p><a href="{{ $repo }}" class="font-medium text-zinc-900 underline decoration-zinc-300 underline-offset-4 hover:decoration-current dark:text-zinc-100 dark:decoration-zinc-600">Source on GitHub</a></p>
        </div>
    </footer>

    <script>
        document.getElementById('theme-toggle').setAttribute('aria-pressed', document.documentElement.classList.contains('dark'));
    </script>
</body>
</html>
