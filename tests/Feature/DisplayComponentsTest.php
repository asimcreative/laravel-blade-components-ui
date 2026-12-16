<?php

declare(strict_types=1);

namespace AsimCreative\BladeUi\Tests\Feature;

use AsimCreative\BladeUi\Tests\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class DisplayComponentsTest extends TestCase
{
    /**
     * @return array<string, array{string, string}>
     */
    public static function badgeColors(): array
    {
        return [
            'gray' => ['gray', 'bg-zinc-100'],
            'brand' => ['brand', 'bg-brand-50'],
            'green' => ['green', 'bg-green-50'],
            'yellow' => ['yellow', 'bg-amber-50'],
            'red' => ['red', 'bg-red-50'],
            'blue' => ['blue', 'bg-sky-50'],
        ];
    }

    #[DataProvider('badgeColors')]
    public function test_badge_colors(string $color, string $class): void
    {
        $html = $this->render("<x-ui::badge color=\"{$color}\">Paid</x-ui::badge>");

        $this->assertStringStartsWith('<span', $html);
        $this->assertStringContainsString($class, $html);
        $this->assertStringContainsString('Paid', $html);
    }

    public function test_badge_dot(): void
    {
        $this->assertStringContainsString('<svg class="size-1.5', $this->render('<x-ui::badge dot>Live</x-ui::badge>'));
        $this->assertStringNotContainsString('<svg', $this->render('<x-ui::badge>Live</x-ui::badge>'));
    }

    public function test_avatar_image(): void
    {
        $html = $this->render('<x-ui::avatar src="/img/asim.jpg" name="Asim Saleem" />');

        $this->assertStringContainsString('<img src="/img/asim.jpg" alt="Asim Saleem"', $html);
        $this->assertStringContainsString('loading="lazy"', $html);
    }

    public function test_avatar_initials(): void
    {
        $this->assertStringContainsString('>AS</span>', $this->render('<x-ui::avatar name="Asim Saleem" />'));
        $this->assertStringContainsString('>MS</span>', $this->render('<x-ui::avatar name="muhammad asim saleem" />'));
        $this->assertStringContainsString('>A</span>', $this->render('<x-ui::avatar name="Asim" />'));
        $this->assertStringContainsString('>عس</span>', $this->render('<x-ui::avatar name="عاصم سلیم" />'));
        $this->assertStringContainsString('aria-label="Asim Saleem"', $this->render('<x-ui::avatar name="Asim Saleem" />'));
    }

    public function test_avatar_placeholder_sizes_and_shape(): void
    {
        $html = $this->render('<x-ui::avatar size="xl" square />');

        $this->assertStringContainsString('<svg', $html);
        $this->assertStringContainsString('size-16', $html);
        $this->assertStringContainsString('rounded-lg', $html);
        $this->assertStringContainsString('rounded-full', $this->render('<x-ui::avatar size="xs" />'));
    }

    public function test_card_with_title_description_and_footer(): void
    {
        $html = $this->render('<x-ui::card title="Orders" description="Last 30 days">128 orders<x-slot:footer><a href="/orders">View all</a></x-slot:footer></x-ui::card>');

        $this->assertStringContainsString('<h3 class="text-base font-semibold">Orders</h3>', $html);
        $this->assertStringContainsString('Last 30 days', $html);
        $this->assertStringContainsString('<div class="p-5"> 128 orders </div>', $html);
        $this->assertStringContainsString('<a href="/orders">View all</a>', $html);
    }

    public function test_card_with_custom_header_and_no_padding(): void
    {
        $html = $this->render('<x-ui::card :padding="false"><x-slot:header><strong>Custom</strong></x-slot:header>
 Body</x-ui::card>');

        $this->assertStringContainsString('<strong>Custom</strong>', $html);
        $this->assertStringContainsString('<div class=""> Body </div>', $html);
        $this->assertStringNotContainsString('class="p-5"', $html);
    }

    public function test_plain_card(): void
    {
        $html = $this->render('<x-ui::card class="max-w-sm">Only body</x-ui::card>');

        $this->assertStringContainsString('max-w-sm', $html);
        $this->assertStringNotContainsString('<h3', $html);
        $this->assertStringNotContainsString('border-t', $html);
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function alertVariants(): array
    {
        return [
            'info' => ['info', 'status', 'bg-sky-50'],
            'success' => ['success', 'status', 'bg-green-50'],
            'warning' => ['warning', 'alert', 'bg-amber-50'],
            'danger' => ['danger', 'alert', 'bg-red-50'],
        ];
    }

    #[DataProvider('alertVariants')]
    public function test_alert_variants(string $variant, string $role, string $class): void
    {
        $html = $this->render("<x-ui::alert variant=\"{$variant}\" title=\"Heads up\">Message</x-ui::alert>");

        $this->assertStringStartsWith("<div role=\"{$role}\"", $html);
        $this->assertStringContainsString($class, $html);
        $this->assertStringContainsString('<p class="font-semibold">Heads up</p>', $html);
        $this->assertStringContainsString('Message', $html);
    }

    public function test_dismissible_alert(): void
    {
        $html = $this->render('<x-ui::alert dismissible>Saved</x-ui::alert>');

        $this->assertStringContainsString('aria-label="Dismiss"', $html);
        $this->assertStringContainsString("this.closest('[role]').remove()", $html);
        $this->assertStringNotContainsString('aria-label="Dismiss"', $this->render('<x-ui::alert>Saved</x-ui::alert>'));
    }
}
