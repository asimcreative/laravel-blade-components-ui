<?php

declare(strict_types=1);

namespace AsimCreative\BladeUi\Tests\Feature;

use AsimCreative\BladeUi\Tests\TestCase;

/**
 * Checks the committed GitHub Pages preview (index.html + assets/preview.css).
 */
class PreviewTest extends TestCase
{
    private function html(): string
    {
        return (string) file_get_contents(__DIR__.'/../../index.html');
    }

    public function test_preview_page_has_the_seo_tags(): void
    {
        $html = $this->html();

        $this->assertStringContainsString('<meta name="description"', $html);
        $this->assertStringContainsString('<link rel="canonical" href="https://asimcreative.github.io/laravel-blade-components-ui/">', $html);
        $this->assertStringContainsString('<meta property="og:title"', $html);
        $this->assertStringContainsString('<meta name="viewport" content="width=device-width, initial-scale=1">', $html);
        $this->assertStringContainsString('href="https://www.asimsaleem.dev"', $html);
    }

    public function test_preview_page_shows_every_component_rendered(): void
    {
        $html = $this->html();

        foreach (['button', 'input', 'select', 'textarea', 'checkbox', 'alert', 'badge', 'avatar', 'card', 'modal', 'dropdown', 'tabs', 'table', 'pagination'] as $section) {
            $this->assertStringContainsString("<section id=\"{$section}\"", $html);
        }

        $this->assertStringNotContainsString('<x-ui', $html, 'every component tag is rendered');
        $this->assertMatchesRegularExpression('/<dialog\s+id="delete-order"/', $html);
        $this->assertStringContainsString('The email field must be a valid email address.', $html);
    }

    public function test_preview_page_loads_nothing_from_other_sites(): void
    {
        // Scripts, stylesheets and images must be local (the canonical link is not an asset).
        preg_match_all('/<(?:script|img)[^>]+src="([^"]+)"|<link(?![^>]*rel="canonical")[^>]+href="([^"]+)"/', $this->html(), $matches);

        $urls = array_filter(array_merge($matches[1], $matches[2]));
        $this->assertNotEmpty($urls);

        foreach ($urls as $url) {
            $this->assertDoesNotMatchRegularExpression('#^(https?:)?//#', $url, "External asset: {$url}");
        }
    }

    public function test_compiled_css_contains_the_component_classes(): void
    {
        $css = (string) file_get_contents(__DIR__.'/../../assets/preview.css');

        foreach (['bg-brand-700', 'aria-selected\:border-brand-600', 'backdrop\:bg-zinc-950', 'group-open\:rotate-180', '--color-brand-600'] as $needle) {
            $this->assertStringContainsString($needle, $css);
        }
    }

    public function test_preview_is_up_to_date_with_the_examples(): void
    {
        $examples = require __DIR__.'/../../preview/examples.php';
        $html = $this->html();

        foreach ($examples as $section) {
            foreach ($section['examples'] as $example) {
                $this->assertStringContainsString(e($example['code']), $html, 'Run "composer preview" after editing preview/examples.php');
            }
        }
    }
}
