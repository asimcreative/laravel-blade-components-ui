<?php

/*
 * The examples shown on the preview page. Each "code" string is rendered
 * with the real components by bin/build-preview.php and also printed as the
 * code sample next to it, so the two can never drift apart.
 */

return [

    'button' => [
        'title' => 'Button',
        'intro' => 'Five variants and three sizes. Pass href to render a link with the same look.',
        'examples' => [
            ['label' => 'Variants', 'code' => <<<'BLADE'
<x-ui::button>Save changes</x-ui::button>
<x-ui::button variant="secondary">Secondary</x-ui::button>
<x-ui::button variant="outline">Outline</x-ui::button>
<x-ui::button variant="ghost">Ghost</x-ui::button>
<x-ui::button variant="danger">Delete</x-ui::button>
BLADE],
            ['label' => 'Sizes, links and disabled', 'code' => <<<'BLADE'
<x-ui::button size="sm">Small</x-ui::button>
<x-ui::button size="lg">Large</x-ui::button>
<x-ui::button href="#modal" variant="outline">Link button</x-ui::button>
<x-ui::button disabled>Disabled</x-ui::button>
BLADE],
        ],
    ],

    'input' => [
        'title' => 'Input',
        'intro' => 'Label, hint and validation error wired up with aria-describedby. Errors come from the $errors bag automatically, and old() input is restored.',
        'examples' => [
            ['label' => 'With label and hint', 'code' => <<<'BLADE'
<x-ui::input label="Full name" name="name" placeholder="Ayesha Khan" hint="As written on your CNIC." required />
BLADE],
            ['label' => 'With a validation error', 'code' => <<<'BLADE'
<x-ui::input label="Email" name="email" type="email" value="ayesha@example" />
BLADE],
        ],
    ],

    'select' => [
        'title' => 'Select',
        'intro' => 'Options from an array (with optional groups), a placeholder and the selected value.',
        'examples' => [
            ['label' => 'From an array', 'code' => <<<'BLADE'
<x-ui::select label="City" name="city" placeholder="Choose a city" :options="$cities" selected="lhe" />
BLADE],
        ],
    ],

    'textarea' => [
        'title' => 'Textarea',
        'intro' => 'Same label, hint and error handling as the input.',
        'examples' => [
            ['label' => 'Delivery address', 'code' => <<<'BLADE'
<x-ui::textarea label="Delivery address" name="address" rows="3" placeholder="House, street, area, city" hint="Our rider calls before arriving." />
BLADE],
        ],
    ],

    'checkbox' => [
        'title' => 'Checkbox',
        'intro' => 'A native checkbox tinted with the brand colour, with a label and optional hint.',
        'examples' => [
            ['label' => 'Checked and unchecked', 'code' => <<<'BLADE'
<x-ui::checkbox label="Cash on delivery" name="cod" hint="Pay the rider when the parcel arrives." checked />
<x-ui::checkbox label="Send me order updates on WhatsApp" name="updates" />
BLADE],
        ],
    ],

    'alert' => [
        'title' => 'Alert',
        'intro' => 'Four variants. Warning and danger use role="alert", the others role="status". Dismissible alerts remove themselves.',
        'examples' => [
            ['label' => 'Variants', 'code' => <<<'BLADE'
<x-ui::alert title="New version">Laravel 13 support is here.</x-ui::alert>
<x-ui::alert variant="success" title="Order placed">We have sent a confirmation to your email.</x-ui::alert>
<x-ui::alert variant="warning">Your card expires next month.</x-ui::alert>
<x-ui::alert variant="danger" title="Payment failed" dismissible>Please try another card or choose cash on delivery.</x-ui::alert>
BLADE],
        ],
    ],

    'badge' => [
        'title' => 'Badge',
        'intro' => 'Small status labels in six colours, with an optional dot.',
        'examples' => [
            ['label' => 'Colours', 'code' => <<<'BLADE'
<x-ui::badge>Draft</x-ui::badge>
<x-ui::badge color="brand">New</x-ui::badge>
<x-ui::badge color="green" dot>Paid</x-ui::badge>
<x-ui::badge color="yellow">Pending</x-ui::badge>
<x-ui::badge color="red">Failed</x-ui::badge>
<x-ui::badge color="blue">Shipped</x-ui::badge>
BLADE],
        ],
    ],

    'avatar' => [
        'title' => 'Avatar',
        'intro' => 'An image, initials from the name (Urdu names too), or a placeholder icon. Five sizes, round or square.',
        'examples' => [
            ['label' => 'Initials, sizes and shapes', 'code' => <<<'BLADE'
<x-ui::avatar name="Asim Saleem" size="xs" />
<x-ui::avatar name="Ayesha Khan" size="sm" />
<x-ui::avatar name="Bilal Ahmed" />
<x-ui::avatar name="عاصم سلیم" size="lg" />
<x-ui::avatar size="xl" square />
BLADE],
        ],
    ],

    'card' => [
        'title' => 'Card',
        'intro' => 'A bordered surface with an optional title, description, custom header and footer slot.',
        'examples' => [
            ['label' => 'Title, body and footer', 'code' => <<<'BLADE'
<x-ui::card title="This month" description="1 to 30 November" class="max-w-sm">
    <p class="text-3xl font-semibold">Rs 248,500</p>
    <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">From 312 orders</p>

    <x-slot:footer>
        <x-ui::button variant="ghost" size="sm">Export</x-ui::button>
        <x-ui::button size="sm">View report</x-ui::button>
    </x-slot:footer>
</x-ui::card>
BLADE],
        ],
    ],

    'modal' => [
        'title' => 'Modal',
        'intro' => 'Built on the native <dialog> element: focus is trapped, Escape and a click on the backdrop close it, and no JavaScript library is needed.',
        'examples' => [
            ['label' => 'Confirm dialog', 'code' => <<<'BLADE'
<x-ui::modal.trigger target="delete-order" variant="danger">Delete order</x-ui::modal.trigger>

<x-ui::modal id="delete-order" title="Delete order #1042?">
    The order and its invoice will be removed. This cannot be undone.

    <x-slot:footer>
        <x-ui::modal.close>Cancel</x-ui::modal.close>
        <x-ui::button variant="danger" onclick="this.closest('dialog').close()">Delete</x-ui::button>
    </x-slot:footer>
</x-ui::modal>
BLADE],
        ],
    ],

    'dropdown' => [
        'title' => 'Dropdown',
        'intro' => 'A <details> menu: opens with click, Enter or Space, and closes with Escape or when focus leaves it.',
        'examples' => [
            ['label' => 'Menu with a divider', 'code' => <<<'BLADE'
<x-ui::dropdown label="Order actions">
    <x-ui::dropdown.item href="#dropdown">View invoice</x-ui::dropdown.item>
    <x-ui::dropdown.item href="#dropdown">Print label</x-ui::dropdown.item>
    <x-ui::dropdown.divider />
    <x-ui::dropdown.item danger>Cancel order</x-ui::dropdown.item>
</x-ui::dropdown>
BLADE],
        ],
    ],

    'tabs' => [
        'title' => 'Tabs',
        'intro' => 'CSS-only tabs on radio buttons: click or use the arrow keys. Works without JavaScript.',
        'examples' => [
            ['label' => 'Settings tabs', 'code' => <<<'BLADE'
<x-ui::tabs name="settings" label="Account settings">
    <x-ui::tabs.tab label="Profile" checked>
        Name, photo and the city we deliver to.
    </x-ui::tabs.tab>
    <x-ui::tabs.tab label="Payments">
        JazzCash, Easypaisa, cards and cash on delivery.
    </x-ui::tabs.tab>
    <x-ui::tabs.tab label="Notifications">
        Email, SMS and WhatsApp updates.
    </x-ui::tabs.tab>
</x-ui::tabs>
BLADE],
        ],
    ],

    'table' => [
        'title' => 'Table',
        'intro' => 'Write plain <tr> and <td> rows; the table styles them. Scrolls sideways on small screens.',
        'examples' => [
            ['label' => 'Striped orders table', 'code' => <<<'BLADE'
<x-ui::table striped>
    <x-slot:head>
        <th>Order</th><th>Customer</th><th>City</th><th>Status</th><th class="text-end">Total</th>
    </x-slot:head>

    @foreach ($orders as [$id, $name, $city, $status, $color, $total])
        <tr>
            <td class="font-medium">{{ $id }}</td>
            <td>{{ $name }}</td>
            <td>{{ $city }}</td>
            <td><x-ui::badge :color="$color">{{ $status }}</x-ui::badge></td>
            <td class="text-end tabular-nums">{{ $total }}</td>
        </tr>
    @endforeach
</x-ui::table>
BLADE],
        ],
    ],

    'pagination' => [
        'title' => 'Pagination',
        'intro' => 'Pass any paginator, or use $posts->links(\'ui::pagination\'). Page numbers collapse to "Page x / y" on phones.',
        'examples' => [
            ['label' => 'Length-aware paginator', 'code' => <<<'BLADE'
<x-ui::pagination :paginator="$paginator" />
BLADE],
        ],
    ],

];
