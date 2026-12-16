<?php

declare(strict_types=1);

namespace AsimCreative\BladeUi\Tests\Feature;

use AsimCreative\BladeUi\Tests\TestCase;
use Illuminate\Support\Facades\File;

class ServiceProviderTest extends TestCase
{
    /**
     * Every component the package documents.
     *
     * @return list<string>
     */
    private function components(): array
    {
        return [
            'alert', 'avatar', 'badge', 'button', 'card', 'checkbox', 'dropdown.index', 'dropdown.item',
            'dropdown.divider', 'input', 'modal.index', 'modal.trigger', 'modal.close', 'pagination',
            'select', 'table.index', 'tabs.index', 'tabs.tab', 'textarea',
        ];
    }

    public function test_every_component_view_is_registered_under_the_ui_namespace(): void
    {
        foreach ($this->components() as $component) {
            $this->assertTrue(view()->exists("ui::components.{$component}"), "Missing ui::components.{$component}");
        }

        $this->assertTrue(view()->exists('ui::pagination'));
    }

    public function test_published_views_override_the_package_views(): void
    {
        $dir = resource_path('views/vendor/ui/components');
        File::ensureDirectoryExists($dir);
        File::put($dir.'/badge.blade.php', '<mark>{{ $slot }}</mark>');

        try {
            $this->app['view']->getFinder()->flush();
            $this->app->forgetInstance('view.finder');

            // Re-register so the vendor override path is picked up like in a fresh app.
            (new \AsimCreative\BladeUi\BladeUiServiceProvider($this->app))->boot();

            $this->assertSame('<mark>New</mark>', $this->render('<x-ui::badge>New</x-ui::badge>'));
        } finally {
            File::deleteDirectory(resource_path('views/vendor/ui'));
        }
    }

    public function test_views_are_publishable(): void
    {
        $this->artisan('vendor:publish', ['--tag' => 'ui-views', '--force' => true])->assertSuccessful();

        try {
            $this->assertFileExists(resource_path('views/vendor/ui/components/button.blade.php'));
            $this->assertFileExists(resource_path('views/vendor/ui/components/modal/index.blade.php'));
        } finally {
            File::deleteDirectory(resource_path('views/vendor/ui'));
        }
    }

    public function test_theme_css_scans_the_views_and_defines_the_brand_scale(): void
    {
        $css = (string) file_get_contents(__DIR__.'/../../resources/css/ui.css');

        $this->assertStringContainsString('@source "../views";', $css);

        foreach ([50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950] as $shade) {
            $this->assertStringContainsString("--color-brand-{$shade}:", $css);
        }
    }

    public function test_components_use_only_known_colour_scales(): void
    {
        $allowed = ['brand', 'zinc', 'red', 'green', 'amber', 'sky', 'white', 'black', 'current', 'transparent'];

        foreach (File::allFiles(__DIR__.'/../../resources/views') as $file) {
            preg_match_all('/(?:bg|text|border|ring|outline|fill|accent|divide)-([a-z]+)-\d{2,3}/', $file->getContents(), $matches);

            foreach (array_unique($matches[1]) as $scale) {
                $this->assertContains($scale, $allowed, "{$file->getRelativePathname()} uses {$scale}");
            }
        }
    }
}
