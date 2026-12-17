<?php

declare(strict_types=1);

namespace AsimCreative\BladeUi\Tests\Feature;

use AsimCreative\BladeUi\Tests\TestCase;

class CspModeTest extends TestCase
{
    private const INTERACTIVE = '<x-ui::modal.trigger target="m">Open</x-ui::modal.trigger>'
        .'<x-ui::modal id="m" title="T">Body<x-slot:footer><x-ui::modal.close>Cancel</x-ui::modal.close></x-slot:footer></x-ui::modal>'
        .'<x-ui::dropdown label="Menu"><x-ui::dropdown.item href="/a">A</x-ui::dropdown.item></x-ui::dropdown>'
        .'<x-ui::alert dismissible>Saved</x-ui::alert>'
        .'<x-ui::tabs name="t"><x-ui::tabs.tab label="One">1</x-ui::tabs.tab><x-ui::tabs.tab label="Two">2</x-ui::tabs.tab></x-ui::tabs>';

    public function test_inline_handlers_are_rendered_by_default(): void
    {
        $this->assertFalse(config('blade-ui.csp'));
        $this->assertMatchesRegularExpression('/\son(click|keydown|focusout)="/', $this->render(self::INTERACTIVE));
    }

    public function test_csp_mode_renders_no_inline_event_handlers(): void
    {
        config(['blade-ui.csp' => true]);

        $html = $this->render(self::INTERACTIVE);

        $this->assertDoesNotMatchRegularExpression('/\son[a-z]+="/', $html);
        $this->assertStringContainsString('data-ui-open="m"', $html);
        $this->assertStringContainsString('aria-controls="m"', $html);
        $this->assertStringContainsString('data-ui-close', $html);
        $this->assertStringContainsString('data-ui-modal', $html);
        $this->assertStringContainsString('closedby="any"', $html);
        $this->assertStringContainsString('data-ui-dropdown', $html);
        $this->assertStringContainsString('data-ui-dismiss', $html);
        $this->assertStringContainsString('role="tablist" data-ui-tabs', $html);
        $this->assertStringContainsString('aria-selected="false" aria-controls="t-two-panel" tabindex="-1"', $html);
        $this->assertStringContainsString('>Cancel</button>', $html);
    }

    public function test_csp_mode_target_is_an_escaped_attribute(): void
    {
        config(['blade-ui.csp' => true]);

        $html = $this->render('<x-ui::modal.trigger target="a<b">Open</x-ui::modal.trigger>');

        $this->assertStringContainsString('data-ui-open="a&lt;b"', $html);
    }

    public function test_the_script_for_csp_mode_ships_with_the_package(): void
    {
        $script = (string) file_get_contents(__DIR__.'/../../resources/js/blade-ui.js');

        foreach (['data-ui-open', 'data-ui-close', 'data-ui-dismiss', 'data-ui-modal', 'data-ui-dropdown', 'data-ui-tabs'] as $hook) {
            $this->assertStringContainsString($hook, $script);
        }
    }
}
