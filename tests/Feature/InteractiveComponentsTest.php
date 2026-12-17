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

    public function test_tabs_follow_the_wai_aria_tabs_pattern(): void
    {
        $html = $this->render('<x-ui::tabs name="settings" label="Settings"><x-ui::tabs.tab label="Profile" checked>Profile form</x-ui::tabs.tab><x-ui::tabs.tab label="Billing">Billing form</x-ui::tabs.tab></x-ui::tabs>');

        $this->assertStringContainsString('role="tablist" aria-label="Settings"', $html);
        $this->assertSame(2, substr_count($html, 'role="tab"'));
        $this->assertSame(2, substr_count($html, 'role="tabpanel"'));
        $this->assertStringNotContainsString('type="radio"', $html);
        $this->assertStringNotContainsString('radiogroup', $html);

        // The selected tab is in the Tab order, the other one is reached with the arrow keys.
        $this->assertStringContainsString('<button type="button" role="tab" id="settings-profile" aria-selected="true" aria-controls="settings-profile-panel" tabindex="0"', $html);
        $this->assertStringContainsString('<button type="button" role="tab" id="settings-billing" aria-selected="false" aria-controls="settings-billing-panel" tabindex="-1"', $html);

        // Panels are labelled by their tab, focusable, and only the selected one is shown.
        $this->assertStringContainsString('<div id="settings-profile-panel" role="tabpanel" aria-labelledby="settings-profile" tabindex="0" class=', $html);
        $this->assertStringContainsString('<div id="settings-billing-panel" role="tabpanel" aria-labelledby="settings-billing" tabindex="0" hidden class=', $html);
        $this->assertStringContainsString('Billing form', $html);
        $this->assertStringContainsString('aria-selected:border-brand-600', $html);
    }

    public function test_the_tablist_holds_only_the_tabs_and_the_panels_follow_it(): void
    {
        $html = $this->render('<x-ui::tabs name="t"><x-ui::tabs.tab label="One">1</x-ui::tabs.tab><x-ui::tabs.tab label="Two">2</x-ui::tabs.tab></x-ui::tabs>');

        $this->assertMatchesRegularExpression('/role="tablist"(?:(?!role="tabpanel").)*id="t-one"(?:(?!role="tabpanel").)*id="t-two".*<\/div> <div id="t-one-panel" role="tabpanel".*<div id="t-two-panel" role="tabpanel"/s', $html);
        $this->assertStringNotContainsString('<!--ui-tab', $html, 'the internal markers are removed');
        $this->assertStringNotContainsString('aria-label=', $html, 'no label, no aria-label');
    }

    public function test_the_first_tab_is_selected_when_none_is_checked(): void
    {
        $html = $this->render('<x-ui::tabs name="t"><x-ui::tabs.tab label="One">1</x-ui::tabs.tab><x-ui::tabs.tab label="Two">2</x-ui::tabs.tab></x-ui::tabs>');

        $this->assertStringContainsString('id="t-one" aria-selected="true" aria-controls="t-one-panel" tabindex="0"', $html);
        $this->assertStringContainsString('id="t-two" aria-selected="false" aria-controls="t-two-panel" tabindex="-1"', $html);
        $this->assertStringContainsString('aria-labelledby="t-one" tabindex="0" class=', $html);
        $this->assertStringContainsString('aria-labelledby="t-two" tabindex="0" hidden class=', $html);
    }

    public function test_only_the_first_checked_tab_is_selected(): void
    {
        $html = $this->render('<x-ui::tabs name="t"><x-ui::tabs.tab label="One">1</x-ui::tabs.tab><x-ui::tabs.tab label="Two" checked>2</x-ui::tabs.tab><x-ui::tabs.tab label="Three" checked>3</x-ui::tabs.tab></x-ui::tabs>');

        $this->assertSame(1, substr_count($html, 'aria-selected="true"'));
        $this->assertSame(1, substr_count($html, 'role="tab" id="t-two" aria-selected="true"'));
        $this->assertSame(2, substr_count($html, 'tabindex="-1"'));
        $this->assertSame(2, substr_count($html, ' hidden '));
    }

    public function test_tabs_keyboard_and_click_handlers(): void
    {
        $html = $this->render('<x-ui::tabs name="t"><x-ui::tabs.tab label="One">1</x-ui::tabs.tab></x-ui::tabs>');

        $this->assertMatchesRegularExpression('/role="tablist" onclick="[^"]+" onkeydown="[^"]+"/', $html);
        foreach (['ArrowLeft', 'ArrowRight', 'Home', 'End', "direction === 'rtl'", 'tab.focus()', '.hidden = '] as $needle) {
            $this->assertStringContainsString($needle, $html);
        }
    }

    public function test_tabs_with_non_latin_labels_get_ids(): void
    {
        $html = $this->render('<x-ui::tabs name="t"><x-ui::tabs.tab label="پروفائل" checked>A</x-ui::tabs.tab><x-ui::tabs.tab label="Orders" id="custom">B</x-ui::tabs.tab></x-ui::tabs>');

        $this->assertMatchesRegularExpression('/role="tab" id="t-[a-z0-9-]+"/', $html);
        $this->assertStringContainsString('role="tab" id="custom"', $html);
        $this->assertStringContainsString('aria-controls="custom-panel"', $html);
        $this->assertStringContainsString('id="custom-panel" role="tabpanel" aria-labelledby="custom"', $html);
    }

    public function test_two_tab_groups_get_their_own_ids(): void
    {
        $html = $this->render('<x-ui::tabs name="a"><x-ui::tabs.tab label="One">1</x-ui::tabs.tab></x-ui::tabs><x-ui::tabs name="b"><x-ui::tabs.tab label="One">1</x-ui::tabs.tab></x-ui::tabs>');

        $this->assertStringContainsString('role="tab" id="a-one"', $html);
        $this->assertStringContainsString('role="tab" id="b-one"', $html);
        $this->assertSame(2, substr_count($html, 'role="tablist"'));
    }

    public function test_nested_tabs_keep_their_own_tablist(): void
    {
        $html = $this->render('<x-ui::tabs name="outer"><x-ui::tabs.tab label="A">a</x-ui::tabs.tab><x-ui::tabs.tab label="B"><x-ui::tabs name="inner"><x-ui::tabs.tab label="X">x</x-ui::tabs.tab><x-ui::tabs.tab label="Y" checked>y</x-ui::tabs.tab></x-ui::tabs></x-ui::tabs.tab></x-ui::tabs>');

        $this->assertSame(2, substr_count($html, 'role="tablist"'));
        $this->assertSame(4, substr_count($html, 'role="tabpanel"'));
        $this->assertStringContainsString('id="outer-a" aria-selected="true"', $html);
        $this->assertStringContainsString('id="inner-y" aria-selected="true"', $html);
        $this->assertStringContainsString('id="outer-b-panel" role="tabpanel" aria-labelledby="outer-b" tabindex="0" hidden', $html);
        $this->assertStringNotContainsString('<!--ui-tab', $html);
    }

    public function test_tab_attributes_go_to_the_panel(): void
    {
        $html = $this->render('<x-ui::tabs name="t" class="mt-6"><x-ui::tabs.tab label="One" class="px-2" data-test="p">1</x-ui::tabs.tab></x-ui::tabs>');

        $this->assertStringStartsWith('<div class="mt-6">', $html);
        $this->assertMatchesRegularExpression('/role="tabpanel"[^>]*class="[^"]*px-2[^"]*" data-test="p"/', $html);
    }
}
