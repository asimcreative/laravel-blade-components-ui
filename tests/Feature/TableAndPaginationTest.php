<?php

declare(strict_types=1);

namespace AsimCreative\BladeUi\Tests\Feature;

use AsimCreative\BladeUi\Tests\TestCase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;

class TableAndPaginationTest extends TestCase
{
    public function test_table_with_head_caption_and_rows(): void
    {
        $html = $this->render(
            '<x-ui::table caption="Orders" striped>
                <x-slot:head><th>Order</th><th>City</th></x-slot:head>
                @foreach ($orders as $order)
                    <tr><td>{{ $order[0] }}</td><td>{{ $order[1] }}</td></tr>
                @endforeach
            </x-ui::table>',
            ['orders' => [['#1001', 'Karachi'], ['#1002', 'Lahore']]],
        );

        $this->assertStringContainsString('overflow-x-auto', $html);
        $this->assertStringContainsString('<caption', $html);
        $this->assertStringContainsString('<thead', $html);
        $this->assertStringContainsString('<tr><th>Order</th><th>City</th></tr>', $html);
        $this->assertStringContainsString('<td>Lahore</td>', $html);
        $this->assertStringContainsString('nth-child(even)', $html);
        $this->assertStringContainsString(':hover]', $html);
    }

    public function test_table_without_head_stripes_or_hover(): void
    {
        $html = $this->render('<x-ui::table :hover="false"><tr><td>Only</td></tr></x-ui::table>');

        $this->assertStringNotContainsString('<thead', $html);
        $this->assertStringNotContainsString('<caption', $html);
        $this->assertStringNotContainsString('nth-child(even)', $html);
        $this->assertStringNotContainsString(':hover]', $html);
    }

    public function test_pagination_with_page_numbers(): void
    {
        $paginator = new LengthAwarePaginator(range(1, 10), 200, 10, 5, ['path' => '/orders']);

        $html = $this->render('<x-ui::pagination :paginator="$paginator" />', ['paginator' => $paginator]);

        $this->assertStringContainsString('aria-label="Pagination Navigation"', $html);
        $this->assertStringContainsString('Showing <span class="font-medium text-zinc-900 dark:text-zinc-100">41</span>', $html);
        $this->assertStringContainsString('Page 5 / 20', $html);
        $this->assertStringContainsString('href="/orders?page=4" rel="prev"', $html);
        $this->assertStringContainsString('href="/orders?page=6" rel="next"', $html);
        $this->assertStringContainsString('aria-current="page">5</span>', $html);
        $this->assertStringContainsString('aria-label="Go to page 20">20</a>', $html);
        $this->assertStringContainsString('&hellip;', $html);
    }

    public function test_pagination_first_and_last_pages_disable_arrows(): void
    {
        $first = new LengthAwarePaginator(range(1, 10), 30, 10, 1, ['path' => '/orders']);
        $html = $this->render('<x-ui::pagination :paginator="$p" />', ['p' => $first]);

        $this->assertStringNotContainsString('rel="prev"', $html);
        $this->assertStringContainsString('rel="next"', $html);
        $this->assertStringContainsString('aria-disabled="true"', $html);

        $last = new LengthAwarePaginator(range(1, 10), 30, 10, 3, ['path' => '/orders']);
        $html = $this->render('<x-ui::pagination :paginator="$p" />', ['p' => $last]);

        $this->assertStringContainsString('rel="prev"', $html);
        $this->assertStringNotContainsString('rel="next"', $html);
    }

    public function test_pagination_renders_nothing_for_one_page(): void
    {
        $paginator = new LengthAwarePaginator(range(1, 5), 5, 10, 1);

        $this->assertSame('', $this->render('<x-ui::pagination :paginator="$p" />', ['p' => $paginator]));
    }

    public function test_simple_pagination(): void
    {
        $paginator = new Paginator(range(1, 11), 10, 2, ['path' => '/feed']);

        $html = $this->render('<x-ui::pagination :paginator="$p" />', ['p' => $paginator]);

        $this->assertStringContainsString('href="/feed?page=1" rel="prev"', $html);
        $this->assertStringContainsString('href="/feed?page=3" rel="next"', $html);
        $this->assertStringNotContainsString('Showing', $html);
        $this->assertStringNotContainsString('aria-current', $html);
    }

    public function test_pagination_view_works_with_links(): void
    {
        $paginator = new LengthAwarePaginator(range(1, 10), 50, 10, 2, ['path' => '/orders']);

        $html = (string) $paginator->links('ui::pagination');

        $this->assertStringContainsString('aria-current="page">2</span>', $html);
        $this->assertStringContainsString('href="/orders?page=3"', $html);
    }
}
