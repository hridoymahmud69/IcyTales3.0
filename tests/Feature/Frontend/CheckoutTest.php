<?php

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Database\Seeders\ShopSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->vanilla = Product::where('slug', 'classic-vanilla-ice-cream')->first(); // 4.99
});

function checkoutPayload(array $overrides = []): array
{
    return [
        'first_name' => 'Ada',
        'last_name' => 'Lovelace',
        'email' => 'ada@example.com',
        'phone' => '+61 3 8376 6284',
        'address' => '121 King Street',
        'city' => 'Melbourne',
        'state' => 'VIC',
        'postcode' => '3000',
        'country' => 'Australia',
        'notes' => 'Ring the bell twice.',
        'payment_method' => 'cod',
        ...$overrides,
    ];
}

it('redirects to the cart when checking out with an empty cart', function () {
    $this->get(route('checkout.index'))->assertRedirect(route('cart.index'));
    $this->post(route('checkout.store'), checkoutPayload())->assertRedirect(route('cart.index'));

    expect(Order::count())->toBe(0);
});

it('renders the checkout page with the cart summary', function () {
    $this->post(route('cart.add'), ['product_id' => $this->vanilla->id]);

    $this->get(route('checkout.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Frontend/CheckoutPage')
            ->has('cart.items', 1)
            ->where('cart.total', 24.99)
        );
});

it('places an order, snapshots the items and clears the cart', function () {
    Coupon::create(['code' => 'VEGAN20', 'type' => 'percent', 'value' => 20]);
    $this->post(route('cart.add'), [
        'product_id' => $this->vanilla->id, 'quantity' => 2, 'color' => 'Cream', 'size' => 'M',
    ]);
    $this->post(route('cart.coupon.apply'), ['code' => 'VEGAN20']);

    $this->post(route('checkout.store'), checkoutPayload())
        ->assertRedirect(route('checkout.thank-you'));

    $order = Order::with('items')->sole();

    expect($order)
        ->status->toBe('pending')
        ->payment_method->toBe('cod')
        ->coupon_code->toBe('VEGAN20')
        ->subtotal->toBe('9.98')
        ->discount->toBe('2.00')
        ->shipping->toBe('20.00')
        ->total->toBe('27.98')
        ->and($order->number)->toStartWith('IT-')
        ->and($order->items)->toHaveCount(1)
        ->and($order->items[0])
        ->product_name->toBe('Classic Vanilla Ice Cream')
        ->color->toBe('Cream')
        ->size->toBe('M')
        ->quantity->toBe(2)
        ->unit_price->toBe('4.99')
        ->line_total->toBe('9.98');

    expect(session('cart'))->toBeNull()
        ->and(session('cart_coupon'))->toBeNull();

    $this->get(route('checkout.thank-you'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Frontend/ThankYouPage')
            ->where('orderNumber', $order->number)
            ->where('cart_count', 0)
        );
});

it('uses catalogue prices even if a price changes after adding to the cart', function () {
    $this->post(route('cart.add'), ['product_id' => $this->vanilla->id]);
    $this->vanilla->update(['price' => 6.50]);

    $this->post(route('checkout.store'), checkoutPayload());

    expect(Order::sole()->subtotal)->toBe('6.50');
});

it('validates the checkout form', function () {
    $this->post(route('cart.add'), ['product_id' => $this->vanilla->id]);

    $this->post(route('checkout.store'), checkoutPayload([
        'first_name' => '',
        'email' => 'not-an-email',
        'phone' => 'call me',
        'postcode' => '',
        'payment_method' => 'bitcoin',
    ]))->assertSessionHasErrors(['first_name', 'email', 'phone', 'postcode', 'payment_method']);

    expect(Order::count())->toBe(0)
        ->and(session('cart'))->not->toBeEmpty();
});

it('sends visitors without a recent order away from the thank-you page', function () {
    $this->get(route('checkout.thank-you'))->assertRedirect(route('home'));
});
