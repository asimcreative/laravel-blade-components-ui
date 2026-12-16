<?php

declare(strict_types=1);

namespace AsimCreative\BladeUi\Tests\Feature;

use AsimCreative\BladeUi\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class ButtonTest extends TestCase
{
    public function test_default_button(): void
    {
        $html = $this->render('<x-ui::button>Save</x-ui::button>');

        $this->assertStringStartsWith('<button type="button"', $html);
        $this->assertStringContainsString('bg-brand-700', $html);
        $this->assertStringContainsString('h-10', $html);
        $this->assertStringContainsString('>Save</button>', $html);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function variants(): array
    {
        return [
            'primary' => ['primary', 'bg-brand-700'],
            'secondary' => ['secondary', 'bg-zinc-100'],
            'outline' => ['outline', 'border-zinc-300'],
            'ghost' => ['ghost', 'hover:bg-zinc-100'],
            'danger' => ['danger', 'bg-red-700'],
            'unknown falls back to primary' => ['nope', 'bg-brand-700'],
        ];
    }

    #[DataProvider('variants')]
    public function test_variants(string $variant, string $class): void
    {
        $this->assertStringContainsString($class, $this->render("<x-ui::button variant=\"{$variant}\">Go</x-ui::button>"));
    }

    public function test_sizes(): void
    {
        $this->assertStringContainsString('h-8', $this->render('<x-ui::button size="sm">Go</x-ui::button>'));
        $this->assertStringContainsString('h-12', $this->render('<x-ui::button size="lg">Go</x-ui::button>'));
    }

    public function test_submit_type_and_extra_attributes(): void
    {
        $html = $this->render('<x-ui::button type="submit" name="intent" value="publish" class="w-full">Publish</x-ui::button>');

        $this->assertStringContainsString('type="submit"', $html);
        $this->assertStringContainsString('name="intent"', $html);
        $this->assertStringContainsString('value="publish"', $html);
        $this->assertStringContainsString('w-full', $html);
    }

    public function test_disabled_button(): void
    {
        $this->assertStringContainsString(' disabled', $this->render('<x-ui::button disabled>Wait</x-ui::button>'));
    }

    public function test_href_renders_a_link(): void
    {
        $html = $this->render('<x-ui::button href="/orders" variant="outline">Orders</x-ui::button>');

        $this->assertStringStartsWith('<a href="/orders"', $html);
        $this->assertStringNotContainsString('type="button"', $html);
    }

    public function test_disabled_link_has_no_href(): void
    {
        $html = $this->render('<x-ui::button href="/orders" disabled>Orders</x-ui::button>');

        $this->assertStringNotContainsString('href=', $html);
        $this->assertStringContainsString('aria-disabled="true"', $html);
    }

    public function test_slot_content_is_escaped_only_when_echoed(): void
    {
        $html = $this->render('<x-ui::button>{{ $label }}</x-ui::button>', ['label' => '<b>x</b>']);

        $this->assertStringContainsString('&lt;b&gt;x&lt;/b&gt;', $html);
    }
}
