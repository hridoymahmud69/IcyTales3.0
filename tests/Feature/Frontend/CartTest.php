<?php

use App\Models\Coupon;
use App\Models\Product;
use Database\Seeders\ShopSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->vanilla = Product::where('slug', 'classic-vanilla-ice-cream')->first(); // 4.99
    $this->mint = Product::where('slug', 'mint-chocolate-chip-cone')->first(); // 3.99
});

it('adds a product with options to the cart', function () {
    $this->from(route('shop.show', $this->vanilla))
        ->post(route('cart.add'), [
            'product_id' => $this->vanilla->id,
            'quantity' => 2,
            'color' => 'Cream',
            'size' => 'M',
        ])
        ->assertRedirect(route('shop.show', $this->vanilla))
        ->assertSessionHas('success');

    expect(session('cart'))->toBe([
        "{$this->vanilla->id}-cream-m" => [
            'product_id' => $this->vanilla->id,
            'quantity' => 2,
            'color' => 'Cream',
            'size' => 'M',
        ],
    ]);

    $this->get(route('cart.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->component('Frontend/CartPage')
            ->where('cart_count', 2)
            ->has('cart.items', 1)
            ->where('cart.subtotal', 9.98)
            ->where('cart.shipping', 20)
            ->where('cart.total', 29.98)
        );
});

it('defaults to the first options when added from a product grid', function () {
    $this->post(route('cart.add'), ['product_id' => $this->mint->id]);

    expect(session('cart'))->toHaveKey("{$this->mint->id}-red-l");
});

it('merges repeated adds of the same options into one line', function () {
    $payload = ['product_id' => $this->mint->id, 'quantity' => 1, 'color' => 'Mint', 'size' => 'S'];

    $this->post(route('cart.add'), $payload);
    $this->post(route('cart.add'), [...$payload, 'quantity' => 3]);

    expect(session('cart'))->toHaveCount(1)
        ->and(session('cart')["{$this->mint->id}-mint-s"]['quantity'])->toBe(4);
});

it('rejects options the product does not offer', function () {
    $this->post(route('cart.add'), [
        'product_id' => $this->mint->id,
        'color' => 'Blue',
        'size' => 'XXL',
    ])->assertSessionHasErrors(['color', 'size']);

    expect(session('cart'))->toBeNull();
});

it('updates and removes cart lines', function () {
    $this->post(route('cart.add'), ['product_id' => $this->mint->id, 'color' => 'Mint', 'size' => 'S']);
    $key = "{$this->mint->id}-mint-s";

    $this->patch(route('cart.update', $key), ['quantity' => 5])->assertSessionHasNoErrors();
    expect(session("cart.{$key}.quantity"))->toBe(5);

    $this->patch(route('cart.update', $key), ['quantity' => 0])->assertSessionHasErrors('quantity');

    $this->delete(route('cart.remove', $key))->assertSessionHas('success');
    expect(session('cart'))->toBe([]);

    $this->delete(route('cart.remove', $key))->assertNotFound();
});

it('applies and removes a coupon', function () {
    Coupon::create(['code' => 'VEGAN20', 'type' => 'percent', 'value' => 20]);
    $this->post(route('cart.add'), ['product_id' => $this->vanilla->id, 'quantity' => 2]);

    $this->post(route('cart.coupon.apply'), ['code' => 'vegan20'])->assertSessionHasNoErrors();

    $this->get(route('cart.index'))->assertInertia(fn (Assert $page) => $page
        ->where('cart.coupon.code', 'VEGAN20')
        ->where('cart.discount', 2)
        ->where('cart.total', 27.98)
    );

    $this->delete(route('cart.coupon.remove'));
    expect(session('cart_coupon'))->toBeNull();
});

it('rejects unknown, expired and under-minimum coupons', function () {
    Coupon::create(['code' => 'OLD10', 'type' => 'percent', 'value' => 10, 'expires_at' => now()->subDay()]);
    Coupon::create(['code' => 'BIG5', 'type' => 'fixed', 'value' => 5, 'min_subtotal' => 50]);
    $this->post(route('cart.add'), ['product_id' => $this->mint->id]);

    foreach (['NOPE', 'OLD10', 'BIG5'] as $code) {
        $this->post(route('cart.coupon.apply'), ['code' => $code])->assertSessionHasErrors('code');
    }

    expect(session('cart_coupon'))->toBeNull();
});

it('drops cart lines whose product was deleted', function () {
    $this->post(route('cart.add'), ['product_id' => $this->mint->id]);
    $this->mint->delete();

    $this->get(route('cart.index'))->assertInertia(fn (Assert $page) => $page
        ->has('cart.items', 0)
        ->where('cart.shipping', 0)
        ->where('cart.total', 0)
    );
});
