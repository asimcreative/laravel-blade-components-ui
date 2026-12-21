<?php

/*
 * Renders preview/index.blade.php with the real components into index.html,
 * so the GitHub Pages preview shows exactly what the package outputs.
 *
 *   composer preview        (HTML)
 *   npm run build:css       (Tailwind CSS 4 build into assets/preview.css)
 *   npm run build           (both)
 */

declare(strict_types=1);

use AsimCreative\BladeUi\BladeUiServiceProvider;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Orchestra\Testbench\Foundation\Application;

require __DIR__.'/../vendor/autoload.php';

$root = dirname(__DIR__);

$app = Application::create(options: ['extra' => ['dont-discover' => ['*']]]);
$app->register(BladeUiServiceProvider::class);
$app['config']->set('app.url', 'https://asimcreative.github.io/laravel-blade-components-ui');

/** @var array<string, array{title: string, intro: string, examples: list<array{label: string, code: string}>}> $sections */
$sections = require $root.'/preview/examples.php';

$errors = (new ViewErrorBag)->put('default', new MessageBag([
    'email' => ['The email field must be a valid email address.'],
]));

// Laravel shares $errors with every view through middleware; do the same here.
$app['view']->share('errors', $errors);

$data = [
    'orders' => [
        ['#1042', 'Ayesha Khan', 'Karachi', 'Paid', 'green', 'Rs 4,250'],
        ['#1041', 'Bilal Ahmed', 'Lahore', 'Cash on delivery', 'yellow', 'Rs 2,999'],
        ['#1040', 'Sara Iqbal', 'Islamabad', 'Refunded', 'red', 'Rs 1,150'],
        ['#1039', 'Usman Ali', 'Peshawar', 'Paid', 'green', 'Rs 8,400'],
    ],
    'paginator' => new LengthAwarePaginator(range(1, 10), 240, 10, 3, ['path' => '', 'fragment' => 'pagination']),
    'cities' => ['khi' => 'Karachi', 'lhe' => 'Lahore', 'isb' => 'Islamabad', 'pew' => 'Peshawar', 'uet' => 'Quetta'],
];

foreach ($sections as $id => $section) {
    foreach ($section['examples'] as $i => $example) {
        $sections[$id]['examples'][$i]['html'] = Blade::render($example['code'], $data, deleteCachedView: true);
    }
}

$html = $app['view']->file($root.'/preview/index.blade.php', [
    'sections' => $sections,
    'version' => '1.0.3',
])->render();

// Tidy: no trailing spaces, at most one blank line in a row.
$html = preg_replace('/[ \t]+$/m', '', $html);
$html = preg_replace("/\n{3,}/", "\n\n", $html);

file_put_contents($root.'/index.html', $html);

fwrite(STDOUT, 'Wrote index.html ('.number_format(strlen($html)).' bytes, '.count($sections)." sections)\n");
