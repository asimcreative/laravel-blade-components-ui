@php
    $title = 'Laravel Blade Components UI: Tailwind CSS 4 component kit';
    $description = 'Free Tailwind CSS 4 Blade components for Laravel 12 and 13: buttons, form fields, modal, dropdown, table, tabs and more. Dark mode, no Alpine.js.';
    $url = 'https://asimcreative.github.io/laravel-blade-components-ui/';
    $repo = 'https://github.com/asimcreative/laravel-blade-components-ui';
    $image = 'https://raw.githubusercontent.com/asimcreative/laravel-blade-components-ui/main/docs/screenshot.png';
    $faqs = [
        ['Is Laravel Blade Components UI free?', 'Yes. It is open source under the MIT License and installs from Packagist with composer require asimcreative/laravel-blade-components-ui.'],
        ['Which Laravel and PHP versions are supported?', 'Laravel 12 and 13 on PHP 8.2 or newer, with Tailwind CSS 4. CI runs the tests on PHP 8.2, 8.3 and 8.4 with Laravel 12 and on PHP 8.3 and 8.4 with Laravel 13.'],
        ['Do I need Alpine.js or Livewire?', 'No. The modal and dropdown use native HTML (dialog and details) and the tabs use a few lines of inline JavaScript, so there is no JavaScript library to install. The components also work alongside Alpine.js and Livewire, and attributes such as wire:model and wire:click are passed through.'],
        ['Does it work with Tailwind CSS 3?', 'The classes are mostly compatible, but the setup (@import, @source, @theme) is Tailwind CSS 4. For Tailwind CSS 3, add the package views to content in tailwind.config.js and define a brand colour there.'],
        ['Can I use it with a strict Content Security Policy?', 'Yes. Turn on CSP-safe mode (BLADE_UI_CSP=true) and the components render data attributes instead of inline event handlers; a small bundled script adds the same behaviour from your own JavaScript bundle.'],
    ];
    $jsonLd = [
        [
            '@context' => 'https://schema.org',
            '@type' => 'SoftwareSourceCode',
            'name' => 'Laravel Blade Components UI',
            'url' => $url,
            'description' => $description,
            'codeRepository' => $repo,
            'programmingLanguage' => ['PHP', 'Blade', 'CSS'],
            'runtimePlatform' => 'Laravel 12, Laravel 13, PHP 8.2+',
            'license' => 'https://opensource.org/licenses/MIT',
            'isAccessibleForFree' => true,
            'version' => $version,
            'image' => $image,
            'author' => [
                '@type' => 'Person',
                'name' => 'Muhammad Asim Saleem',
                'url' => 'https://www.asimsaleem.dev',
                'sameAs' => ['https://github.com/asimcreative', 'https://www.linkedin.com/in/asimcreative'],
            ],
        ],
        [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq[0],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq[1]],
            ], $faqs),
        ],
    ];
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
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:width" content="1280">
    <meta property="og:image:height" content="800">
    <meta property="og:image:alt" content="Laravel Blade Components UI preview page with Tailwind CSS 4 components">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $image }}">
    <script type="application/ld+json">{!! str_replace('</', '<\/', json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)) !!}</script>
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
        <div class="flex h-14 items-center justify-between gap-3 px-[clamp(16px,3vw,48px)]">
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

    <div id="top" class="px-[clamp(16px,3vw,48px)]">
        <section class="grid items-center gap-8 py-12 sm:py-16 lg:grid-cols-2 lg:gap-12">
            <div>
            <p class="text-sm font-semibold text-brand-700 dark:text-brand-400">Laravel 12 and 13 &middot; Tailwind CSS 4 &middot; v{{ $version }}</p>
            <h1 class="mt-3 max-w-3xl text-3xl font-bold tracking-tight text-balance sm:text-5xl">Tailwind CSS 4 Blade components for Laravel</h1>
            <p class="mt-4 max-w-2xl text-lg text-zinc-600 dark:text-zinc-400">
                Fourteen accessible <code class="rounded bg-zinc-100 px-1.5 py-0.5 text-base dark:bg-zinc-800">&lt;x-ui::*&gt;</code> components with dark mode, validation errors and old input built in. The modal, dropdown and tabs use native HTML, so there is no Alpine.js or other JavaScript to load.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <x-ui::button href="#install" size="lg">Get started</x-ui::button>
                <x-ui::button :href="$repo" size="lg" variant="outline">View on GitHub</x-ui::button>
            </div>
            </div>
            <pre class="min-w-0 overflow-x-auto rounded-xl bg-zinc-950 p-5 text-sm leading-relaxed text-zinc-100 ring-1 ring-zinc-800"><code>&lt;x-ui::input label="Email" name="email" type="email" required /&gt;

&lt;x-ui::modal.trigger target="delete-order" variant="danger"&gt;Delete order&lt;/x-ui::modal.trigger&gt;

&lt;x-ui::modal id="delete-order" title="Delete order #1042?"&gt;
    This cannot be undone.
    &lt;x-slot:footer&gt;
        &lt;x-ui::modal.close&gt;Cancel&lt;/x-ui::modal.close&gt;
        &lt;x-ui::button variant="danger" type="submit" form="delete-form"&gt;Delete&lt;/x-ui::button&gt;
    &lt;/x-slot:footer&gt;
&lt;/x-ui::modal&gt;</code></pre>
        </section>

        <div class="lg:grid lg:grid-cols-[12rem_minmax(0,1fr)] lg:gap-10">
            <nav aria-label="Components" class="hidden lg:block">
                <ul class="sticky top-20 space-y-1 text-sm">
                    <li><a href="#install" class="block rounded-md px-3 py-1.5 text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800">Installation</a></li>
                    @foreach ($sections as $id => $section)
                        <li><a href="#{{ $id }}" class="block rounded-md px-3 py-1.5 text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800">{{ $section['title'] }}</a></li>
                    @endforeach
                    <li><a href="#about" class="block rounded-md px-3 py-1.5 text-zinc-700 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800">About and FAQ</a></li>
                </ul>
            </nav>

            <main id="main" class="min-w-0 space-y-16 pb-16">
                <section id="install" class="scroll-mt-20">
                    <h2 class="text-2xl font-bold tracking-tight">Installation</h2>
                    <p class="mt-2 text-zinc-600 dark:text-zinc-400">Install the package, then add one line to your Tailwind stylesheet so it scans the component views and picks up the brand colour. It is on Packagist, so one Composer command installs it.</p>
                    <pre class="mt-4 overflow-x-auto rounded-xl bg-zinc-950 p-4 text-sm text-zinc-100 ring-1 ring-zinc-800"><code>composer require asimcreative/laravel-blade-components-ui</code></pre>
                    <pre class="mt-3 overflow-x-auto rounded-xl bg-zinc-950 p-4 text-sm text-zinc-100 ring-1 ring-zinc-800"><code>/* resources/css/app.css */
@@import "tailwindcss";
@@import "../../vendor/asimcreative/laravel-blade-components-ui/resources/css/ui.css";</code></pre>
                </section>

                @foreach ($sections as $id => $section)
                    <section id="{{ $id }}" class="scroll-mt-20" aria-labelledby="{{ $id }}-heading">
                        <h2 id="{{ $id }}-heading" class="text-2xl font-bold tracking-tight">{{ $section['title'] }}</h2>
                        <p class="mt-2 text-zinc-600 dark:text-zinc-400">{{ $section['intro'] }}</p>

                        @foreach ($section['examples'] as $example)
                            <figure class="mt-6 overflow-hidden rounded-xl border border-zinc-200 2xl:grid 2xl:grid-cols-2 dark:border-zinc-800">
                                <figcaption class="border-b border-zinc-200 bg-zinc-50 px-4 2xl:col-span-2 py-2 text-xs font-medium tracking-wide text-zinc-600 uppercase dark:border-zinc-800 dark:bg-zinc-900 dark:text-zinc-400">{{ $example['label'] }}</figcaption>
                                <div @class([
                                    'min-w-0 bg-white p-5 dark:bg-zinc-950',
                                    'flex flex-wrap items-center gap-3' => in_array($id, ['button', 'badge', 'avatar', 'modal', 'dropdown'], true),
                                    'grid max-w-md gap-4' => in_array($id, ['input', 'select', 'textarea', 'checkbox'], true),
                                    'grid gap-3' => $id === 'alert',
                                ])>
                                    {!! $example['html'] !!}
                                </div>
                                <pre class="m-0 min-w-0 overflow-x-auto border-t border-zinc-200 bg-zinc-950 p-4 text-xs 2xl:border-t-0 2xl:border-s leading-relaxed text-zinc-100 dark:border-zinc-800"><code>{{ $example['code'] }}</code></pre>
                            </figure>
                        @endforeach
                    </section>
                @endforeach

                <section id="about" class="scroll-mt-20" aria-labelledby="about-heading">
                    <h2 id="about-heading" class="text-2xl font-bold tracking-tight">About this component kit</h2>
                    <p class="mt-2 text-zinc-600 dark:text-zinc-400">Laravel Blade Components UI is a free, open-source set of fourteen Tailwind CSS 4 Blade components for Laravel 12 and 13, built by <a href="https://www.asimsaleem.dev" class="font-medium text-zinc-900 underline decoration-zinc-300 underline-offset-4 hover:decoration-current dark:text-zinc-100 dark:decoration-zinc-600">Muhammad Asim Saleem</a>. Every example on this page is rendered by the real components, so it shows exactly the markup the package outputs.</p>
                </section>

                <section id="faq" class="scroll-mt-20" aria-labelledby="faq-heading">
                    <h2 id="faq-heading" class="text-2xl font-bold tracking-tight">Frequently asked questions</h2>
                    <dl class="mt-4 grid gap-4 md:grid-cols-2">
                        @foreach ($faqs as [$question, $answer])
                            <div class="rounded-xl border border-zinc-200 p-5 dark:border-zinc-800">
                                <dt class="font-semibold">{{ $question }}</dt>
                                <dd class="mt-2 text-zinc-600 dark:text-zinc-400">{{ $answer }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </section>
            </main>
        </div>
    </div>

    <footer class="border-t border-zinc-200 dark:border-zinc-800">
        <div class="flex flex-col gap-2 px-[clamp(16px,3vw,48px)] py-8 text-sm text-zinc-600 sm:flex-row sm:items-center sm:justify-between dark:text-zinc-400">
            <p>Built by <a href="https://www.asimsaleem.dev" class="font-medium text-zinc-900 underline decoration-zinc-300 underline-offset-4 hover:decoration-current dark:text-zinc-100 dark:decoration-zinc-600">Asim Saleem</a>. Released under the MIT License.</p>
            <p><a href="{{ $repo }}" class="font-medium text-zinc-900 underline decoration-zinc-300 underline-offset-4 hover:decoration-current dark:text-zinc-100 dark:decoration-zinc-600">Source on GitHub</a></p>
        </div>
    </footer>

    <script>
        document.getElementById('theme-toggle').setAttribute('aria-pressed', document.documentElement.classList.contains('dark'));
    </script>
</body>
</html>
