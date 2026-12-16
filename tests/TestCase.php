<?php

declare(strict_types=1);

namespace AsimCreative\BladeUi\Tests;

use AsimCreative\BladeUi\BladeUiServiceProvider;
use Illuminate\Foundation\Application;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    /**
     * @param  Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [BladeUiServiceProvider::class];
    }

    /**
     * Render a Blade string and collapse whitespace, for simpler assertions.
     *
     * @param  array<string, mixed>  $data
     */
    protected function render(string $template, array $data = []): string
    {
        $html = (string) $this->blade($template, $data);

        return trim((string) preg_replace('/\s+/', ' ', $html));
    }
}
