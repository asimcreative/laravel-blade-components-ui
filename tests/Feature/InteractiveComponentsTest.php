<?php

declare(strict_types=1);

namespace AsimCreative\BladeUi\Tests\Feature;

use AsimCreative\BladeUi\Tests\TestCase;

class InteractiveComponentsTest extends TestCase
{
    public function test_modal_uses_a_native_dialog(): void
    {
        $html = $this->render('<x-ui::modal id="delete-order" title="Delete order?">This cannot be undone.</x-ui::modal>');

        $this->assertStringStartsWith('<dialog id="delete-order"', $html);
        $this->assertStringContainsString('aria-labelledby="delete-order-title"', $html);
        $this->assertStringContainsString('<h2 id="delete-order-title"', $html);
        $this->assertStringContainsString('closedby="any"', $html);
        $this->assertStringContainsString('<form method="dialog"', $html);
        $this->assertStringContainsString('aria-label="Close"', $html);
        $this->assertStringContainsString('This cannot be undone.', $html);
        $this->assertStringNotContainsString('x-data', $html, 'no Alpine');
    }

    public function test_modal_sizes_footer_and_no_close_button(): void
    {
        $html = $this->render('<x-ui::modal id="m" size="xl" :close-button="false">Body<x-slot:footer><x-ui::modal.close>Cancel</x-ui::modal.close></x-slot:footer></x-ui::modal>');

        $this->assertStringContainsString('max-w-4xl', $html);
        $this->assertStringNotContainsString('<form method="dialog"', $html);
        $this->assertStringNotContainsString('aria-labelledby', $html);
        $this->assertStringContainsString("this.closest(&#039;dialog&#039;)?.close()", $html);
        $this->assertStringContainsString('>Cancel</button>', $html);
    }

    public function test_modal_trigger_opens_the_dialog(): void
    {
        $html = $this->render('<x-ui::modal.trigger target="delete-order" variant="danger">Delete</x-ui::modal.trigger>');

        $this->assertStringStartsWith('<button type="button"', $html);
        $this->assertStringContainsString('aria-haspopup="dialog"', $html);
        $this->assertStringContainsString('aria-controls="delete-order"', $html);
        $this->assertStringContainsString("document.getElementById(&#039;delete-order&#039;)?.showModal()", $html);
        $this->assertStringContainsString('bg-red-700', $html, 'button props pass through');
    }

    public function test_modal_trigger_target_is_safely_quoted(): void
    {
        $html = $this->render('<x-ui::modal.trigger target="a\'b">Open</x-ui::modal.trigger>');

        // The id is encoded as a JavaScript string, so a quote cannot break out of it.
        $this->assertStringContainsString('getElementById(&#039;a\\u0027b&#039;)', $html);
    }

    public function test_dropdown(): void
    {
        $html = $this->render('<x-ui::dropdown label="Account" align="end"><x-ui::dropdown.item href="/profile">Profile</x-ui::dropdown.item><x-ui::dropdown.divider /><x-ui::dropdown.item danger type="submit" form="logout">Sign out</x-ui::dropdown.item></x-ui::dropdown>');

        $this->assertStringStartsWith('<details', $html);
        $this->assertStringContainsString('<summary', $html);
        $this->assertStringContainsString('Account', $html);
        $this->assertStringContainsString('end-0', $html);
        $this->assertStringContainsString('<a href="/profile"', $html);
        $this->assertStringContainsString('<hr class="my-1', $html);
        $this->assertStringContainsString('form="logout"', $html);
        $this->assertStringContainsString('text-red-700', $html);
        $this->assertStringContainsString("event.key === 'Escape'", $html);
    }

    public function test_dropdown_with_custom_trigger(): void
    {
        $html = $this->render('<x-ui::dropdown><x-slot:trigger><x-ui::avatar name="Asim Saleem" /></x-slot:trigger><x-ui::dropdown.item>Settings</x-ui::dropdown.item></x-ui::dropdown>');

        $this->assertStringContainsString('>AS</span>', $html);
        $this->assertStringContainsString('start-0', $html);
        $this->assertStringContainsString('<button type="button"', $html);
    }

    public function test_tabs(): void
    {
        $html = $this->render('<x-ui::tabs name="settings" label="Settings"><x-ui::tabs.tab label="Profile" checked>Profile form</x-ui::tabs.tab><x-ui::tabs.tab label="Billing">Billing form</x-ui::tabs.tab></x-ui::tabs>');

        $this->assertStringContainsString('role="radiogroup" aria-label="Settings"', $html);
        $this->assertSame(2, substr_count($html, 'type="radio" name="settings"'));
        $this->assertMatchesRegularExpression('/id="settings-profile"[^>]*checked>/', $html);
        $this->assertDoesNotMatchRegularExpression('/id="settings-billing"[^>]*checked>/', $html);
        $this->assertStringContainsString('<label for="settings-billing"', $html);
        $this->assertStringContainsString('id="settings-billing-panel"', $html);
        $this->assertStringContainsString('peer-checked:block', $html);
        $this->assertStringContainsString('Billing form', $html);
    }

    public function test_tabs_with_non_latin_labels_get_ids(): void
    {
        $html = $this->render('<x-ui::tabs name="t"><x-ui::tabs.tab label="پروفائل" checked>A</x-ui::tabs.tab><x-ui::tabs.tab label="Orders" id="custom">B</x-ui::tabs.tab></x-ui::tabs>');

        $this->assertMatchesRegularExpression('/id="t-[a-z0-9-]+"/', $html);
        $this->assertStringContainsString('id="custom"', $html);
    }

    public function test_two_tab_groups_do_not_share_radio_names(): void
    {
        $html = $this->render('<x-ui::tabs name="a"><x-ui::tabs.tab label="One">1</x-ui::tabs.tab></x-ui::tabs><x-ui::tabs name="b"><x-ui::tabs.tab label="One">1</x-ui::tabs.tab></x-ui::tabs>');

        $this->assertStringContainsString('name="a" id="a-one"', $html);
        $this->assertStringContainsString('name="b" id="b-one"', $html);
    }
}
