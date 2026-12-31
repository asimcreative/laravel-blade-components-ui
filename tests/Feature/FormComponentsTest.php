<?php

declare(strict_types=1);

namespace AsimCreative\BladeUi\Tests\Feature;

use AsimCreative\BladeUi\Tests\TestCase;

class FormComponentsTest extends TestCase
{
    public function test_input_with_label_and_hint(): void
    {
        $html = $this->render('<x-ui::input label="Email" name="email" type="email" hint="We never share it." required />');

        $this->assertStringContainsString('<label for="ui-email"', $html);
        $this->assertStringContainsString('type="email" id="ui-email" name="email"', $html);
        $this->assertStringContainsString('aria-describedby="ui-email-hint"', $html);
        $this->assertStringContainsString('<p id="ui-email-hint"', $html);
        $this->assertStringContainsString('required="required"', $html);
        $this->assertStringContainsString('aria-hidden="true">*</span>', $html);
        $this->assertStringNotContainsString('aria-invalid', $html);
    }

    public function test_input_value_and_custom_id(): void
    {
        $html = $this->render('<x-ui::input name="city" id="city-field" value="Karachi" />');

        $this->assertStringContainsString('id="city-field"', $html);
        $this->assertStringContainsString('value="Karachi"', $html);
    }

    public function test_input_shows_validation_errors_from_the_error_bag(): void
    {
        $this->withViewErrors(['email' => 'The email field must be a valid email address.']);

        $html = $this->render('<x-ui::input label="Email" name="email" />');

        $this->assertStringContainsString('aria-invalid="true"', $html);
        $this->assertStringContainsString('aria-describedby="ui-email-error"', $html);
        $this->assertStringContainsString('The email field must be a valid email address.', $html);
        $this->assertStringContainsString('border-red-500', $html);
    }

    public function test_array_names_map_to_dot_keys_for_errors(): void
    {
        $this->withViewErrors(['items.0.qty' => 'Quantity is required.']);

        $html = $this->render('<x-ui::input name="items[0][qty]" />');

        $this->assertStringContainsString('Quantity is required.', $html);
        $this->assertStringContainsString('name="items[0][qty]"', $html);
    }

    public function test_explicit_error_prop(): void
    {
        $html = $this->render('<x-ui::input name="code" error="Wrong code" />');

        $this->assertStringContainsString('Wrong code', $html);
    }

    public function test_renders_without_an_error_bag(): void
    {
        $html = $this->render('<x-ui::input name="q" placeholder="Search" />');

        $this->assertStringContainsString('placeholder="Search"', $html);
    }

    public function test_password_value_is_never_printed(): void
    {
        $html = $this->render('<x-ui::input type="password" name="password" value="secret" />');

        $this->assertStringNotContainsString('secret', $html);
    }

    public function test_old_input_wins_over_value(): void
    {
        $this->app['session']->put('_old_input', ['name' => 'Asim', 'bio' => 'Old bio', 'city' => 'lhr', 'terms' => '1']);
        $this->app['request']->setLaravelSession($this->app['session']->driver());

        $this->assertStringContainsString('value="Asim"', $this->render('<x-ui::input name="name" value="Default" />'));
        $this->assertStringContainsString('>Old bio</textarea>', $this->render('<x-ui::textarea name="bio">New</x-ui::textarea>'));
        $this->assertStringContainsString('value="lhr" selected', $this->render('<x-ui::select name="city" :options="[\'khi\' => \'Karachi\', \'lhr\' => \'Lahore\']" selected="khi" />'));
        $this->assertMatchesRegularExpression('/name="terms"\s+checked/', $this->render('<x-ui::checkbox name="terms" />'));
    }

    public function test_repeated_array_fields_render_after_a_failed_submit(): void
    {
        $this->app['session']->put('_old_input', ['phones' => ['0300', '0321'], 'notes' => ['first']]);
        $this->app['request']->setLaravelSession($this->app['session']->driver());

        // old('phones') is the whole list, so each field keeps the value it was given.
        $this->assertStringContainsString('value="0333"', $this->render('<x-ui::input name="phones[]" value="0333" />'));
        $this->assertStringNotContainsString('value=', $this->render('<x-ui::input name="phones[]" />'));
        $this->assertStringContainsString('>Saved</textarea>', $this->render('<x-ui::textarea name="notes[]">Saved</x-ui::textarea>'));

        // An indexed name still reads its own old value.
        $this->assertStringContainsString('value="0321"', $this->render('<x-ui::input name="phones[1]" />'));
    }

    public function test_textarea(): void
    {
        $html = $this->render('<x-ui::textarea label="Address" name="address" rows="3" placeholder="House, street, city">Clifton, Karachi</x-ui::textarea>');

        $this->assertStringContainsString('<textarea id="ui-address" rows="3" name="address"', $html);
        $this->assertStringContainsString('placeholder="House, street, city"', $html);
        $this->assertStringContainsString('>Clifton, Karachi</textarea>', $html);
    }

    public function test_textarea_errors(): void
    {
        $this->withViewErrors(['address' => 'Address is too short.']);

        $html = $this->render('<x-ui::textarea name="address" />');

        $this->assertStringContainsString('aria-invalid="true"', $html);
        $this->assertStringContainsString('Address is too short.', $html);
    }

    public function test_select_options_placeholder_and_selected(): void
    {
        $html = $this->render(
            '<x-ui::select label="City" name="city" placeholder="Choose a city" :options="$cities" selected="lhr" />',
            ['cities' => ['khi' => 'Karachi', 'lhr' => 'Lahore', 'isb' => 'Islamabad']],
        );

        $this->assertStringContainsString('<option value="" >Choose a city</option>', $html);
        $this->assertStringContainsString('<option value="khi" >Karachi</option>', $html);
        $this->assertStringContainsString('<option value="lhr" selected>Lahore</option>', $html);
    }

    public function test_select_placeholder_is_selected_when_nothing_is(): void
    {
        $html = $this->render('<x-ui::select name="city" placeholder="Choose" :options="[1 => \'One\']" />');

        $this->assertStringContainsString('<option value="" selected>Choose</option>', $html);
    }

    public function test_select_option_groups_and_multiple(): void
    {
        $html = $this->render(
            '<x-ui::select name="cities[]" multiple :options="$groups" :selected="[\'khi\', \'lhe\']" />',
            ['groups' => ['Sindh' => ['khi' => 'Karachi', 'hyd' => 'Hyderabad'], 'Punjab' => ['lhe' => 'Lahore']]],
        );

        $this->assertStringContainsString('<optgroup label="Sindh">', $html);
        $this->assertStringContainsString('<option value="khi" selected>Karachi</option>', $html);
        $this->assertStringContainsString('<option value="hyd" >Hyderabad</option>', $html);
        $this->assertStringContainsString('<option value="lhe" selected>Lahore</option>', $html);
        $this->assertStringContainsString('multiple="multiple"', $html);
    }

    public function test_a_multiple_select_left_empty_stays_empty_after_a_failed_submit(): void
    {
        // Nothing was chosen in "cities[]", so the browser sent no "cities" key at all.
        $this->app['session']->put('_old_input', ['name' => 'Asim']);
        $this->app['request']->setLaravelSession($this->app['session']->driver());

        $options = ['options' => ['khi' => 'Karachi', 'lhr' => 'Lahore']];

        $this->assertStringNotContainsString(' selected>', $this->render('<x-ui::select name="cities[]" multiple :options="$options" :selected="[\'khi\']" />', $options));
        // A single select always sends a value, so a missing key still means "use the default".
        $this->assertStringContainsString('value="khi" selected', $this->render('<x-ui::select name="city" :options="$options" selected="khi" />', $options));
    }

    public function test_select_accepts_a_collection_or_an_enum_as_the_selected_value(): void
    {
        $options = [1 => 'Admin', 2 => 'Editor', 3 => 'Guest'];

        $html = $this->render('<x-ui::select name="roles[]" multiple :options="$options" :selected="$selected" />', ['options' => $options, 'selected' => collect([1, 3])]);

        $this->assertStringContainsString('<option value="1" selected>Admin</option>', $html);
        $this->assertStringContainsString('<option value="2" >Editor</option>', $html);
        $this->assertStringContainsString('<option value="3" selected>Guest</option>', $html);

        $html = $this->render('<x-ui::select name="role" :options="$options" :selected="$selected" />', ['options' => $options, 'selected' => Role::Editor]);

        $this->assertStringContainsString('<option value="2" selected>Editor</option>', $html);
    }

    public function test_select_with_slot_options(): void
    {
        $html = $this->render('<x-ui::select name="size"><option value="s">Small</option></x-ui::select>');

        $this->assertStringContainsString('<option value="s">Small</option>', $html);
    }

    public function test_checkbox(): void
    {
        $html = $this->render('<x-ui::checkbox label="Cash on delivery" name="cod" hint="Pay when the parcel arrives." checked />');

        $this->assertStringContainsString('type="checkbox" id="ui-cod" value="1" name="cod"', $html);
        $this->assertMatchesRegularExpression('/name="cod"\s+checked/', $html);
        $this->assertStringContainsString('<label for="ui-cod"', $html);
        $this->assertStringContainsString('Pay when the parcel arrives.', $html);
    }

    public function test_checkbox_array_names_get_unique_ids(): void
    {
        $html = $this->render('<x-ui::checkbox name="days[]" value="mon" label="Mon" /><x-ui::checkbox name="days[]" value="tue" label="Tue" />');

        $this->assertStringContainsString('id="ui-days-mon"', $html);
        $this->assertStringContainsString('id="ui-days-tue"', $html);
    }

    public function test_checkbox_array_values_with_spaces_give_valid_ids(): void
    {
        $html = $this->render('<x-ui::checkbox name="cities[]" value="Dera Ghazi Khan" label="Dera Ghazi Khan" hint="Two days" />');

        $this->assertStringContainsString('id="ui-cities-Dera-Ghazi-Khan" value="Dera Ghazi Khan"', $html);
        $this->assertStringContainsString('<label for="ui-cities-Dera-Ghazi-Khan"', $html);
        $this->assertStringContainsString('aria-describedby="ui-cities-Dera-Ghazi-Khan-hint"', $html);
        $this->assertStringContainsString('<p id="ui-cities-Dera-Ghazi-Khan-hint"', $html);

        // Other characters are allowed in an id, so Urdu values stay distinct.
        $this->assertStringContainsString('id="ui-cities-ڈیرہ-غازی-خان"', $this->render('<x-ui::checkbox name="cities[]" value="ڈیرہ غازی خان" />'));
    }

    public function test_a_checkbox_left_unchecked_stays_unchecked_after_a_failed_submit(): void
    {
        // The user unchecked "newsletter" and one of the "days[]" boxes, so the browser sent no
        // "newsletter" key and only "tue"; the form comes back with the other fields as old input.
        $this->app['session']->put('_old_input', ['name' => 'Asim', 'days' => ['tue']]);
        $this->app['request']->setLaravelSession($this->app['session']->driver());

        $this->assertDoesNotMatchRegularExpression('/\schecked/', $this->render('<x-ui::checkbox name="newsletter" checked />'));
        $this->assertDoesNotMatchRegularExpression('/\schecked/', $this->render('<x-ui::checkbox name="days[]" value="mon" checked />'));
        $this->assertMatchesRegularExpression('/name="days\[\]"\s+checked/', $this->render('<x-ui::checkbox name="days[]" value="tue" />'));
    }

    public function test_checkbox_default_applies_without_old_input(): void
    {
        $this->app['request']->setLaravelSession($this->app['session']->driver());

        $this->assertMatchesRegularExpression('/name="newsletter"\s+checked/', $this->render('<x-ui::checkbox name="newsletter" checked />'));
    }

    public function test_checkbox_unchecked_and_error(): void
    {
        $this->withViewErrors(['terms' => 'You must accept the terms.']);

        $html = $this->render('<x-ui::checkbox label="I accept" name="terms" />');

        $this->assertDoesNotMatchRegularExpression('/\schecked/', $html);
        $this->assertStringContainsString('You must accept the terms.', $html);
        $this->assertStringContainsString('aria-invalid="true"', $html);
    }
}

enum Role: int
{
    case Admin = 1;
    case Editor = 2;
}
