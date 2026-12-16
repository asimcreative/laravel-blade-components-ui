<?php

declare(strict_types=1);

namespace AsimCreative\BladeUi;

use Illuminate\Support\ServiceProvider;

class BladeUiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/blade-ui.php', 'blade-ui');
    }

    public function boot(): void
    {
        // Anonymous components in resources/views/components become <x-ui::name>.
        // Published copies in resources/views/vendor/ui win over the package views.
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'ui');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../resources/views' => $this->app->resourcePath('views/vendor/ui'),
            ], 'ui-views');

            $this->publishes([
                __DIR__.'/../config/blade-ui.php' => $this->app->configPath('blade-ui.php'),
            ], 'ui-config');
        }
    }
}
