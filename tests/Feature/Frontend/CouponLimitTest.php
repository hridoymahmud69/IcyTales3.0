<?php

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Database\Seeders\ShopSeeder;
use Illuminate\Support\Facades\Notification;

beforeEach(function () {
    Notification::fake();
    $this->seed(ShopSeeder::class);
    $this->coupon = Coupon::create(['code' => 'LIMITED', 'type' => 'percent', 'value' => 10, 'is_active' => true]);
    $this->post(route('cart.add'), ['product_id' => Product::first()->id]);
});

function limitedCheckout(array $overrides = []): array
{
    return [
        'first_name' => 'Ada', 'last_name' => 'Lovelace', 'email' => 'ada@example.com', 'phone' => '0400 000 000',
        'address' => '1 Cone St', 'city' => 'Melbourne', 'postcode' => '3000', 'country' => 'Australia',
        'payment_method' => 'cod', ...$overrides,
    ];
}

it('refuses a coupon once its total uses are taken, counting only orders that were not cancelled', function () {
    $this->coupon->update(['max_uses' => 2]);
    makeOrder(['coupon_code' => 'LIMITED']);
    makeOrder(['coupon_code' => 'LIMITED', 'status' => 'cancelled']);

    $this->post(route('cart.coupon.apply'), ['code' => 'LIMITED'])->assertSessionHasNoErrors();

    makeOrder(['coupon_code' => 'LIMITED']);
    expect(Coupon::findRedeemable('LIMITED'))->toBeNull();
    $this->post(route('cart.coupon.apply'), ['code' => 'limited'])
        ->assertSessionHasErrors(['code' => 'This coupon code is invalid, has expired or has been used up.']);

    // Cancelling an order gives its use back.
    Order::where(['coupon_code' => 'LIMITED', 'status' => 'pending'])->first()->update(['status' => 'cancelled']);
    expect(Coupon::findRedeemable('LIMITED'))->not->toBeNull();
});

it('stops checkout when the applied coupon was used up meanwhile, keeping the visitor on the form', function () {
    $this->post(route('cart.coupon.apply'), ['code' => 'LIMITED']);
    $this->coupon->update(['max_uses' => 1]);
    makeOrder(['coupon_code' => 'LIMITED']);

    $this->from(route('checkout.index'))
        ->post(route('checkout.store'), limitedCheckout())
        ->assertRedirect(route('checkout.index'))
        ->assertSessionHasErrors(['coupon' => 'Coupon LIMITED is no longer available, so we removed it. Please check your new total and place the order again.']);

    expect(Order::count())->toBe(1)->and(session('cart_coupon'))->toBeNull();

    // Placing it again goes through at full price.
    $this->post(route('checkout.store'), limitedCheckout())->assertRedirect(route('checkout.thank-you'));
    expect(Order::latest('id')->first())->coupon_code->toBeNull()->discount->toEqual(0);
});

it('allows a once-per-customer coupon once per email address', function () {
    $this->coupon->update(['once_per_customer' => true]);
    makeOrder(['coupon_code' => 'LIMITED', 'email' => 'ADA@example.com']);
    $this->post(route('cart.coupon.apply'), ['code' => 'LIMITED'])->assertSessionHasNoErrors();

    $this->post(route('checkout.store'), limitedCheckout())
        ->assertSessionHasErrors(['coupon' => 'You have already used coupon LIMITED, so we removed it. Please check your new total and place the order again.']);
    expect(Order::count())->toBe(1)->and(session('cart_coupon'))->toBeNull();

    // Someone else can still use it.
    $this->post(route('cart.coupon.apply'), ['code' => 'LIMITED']);
    $this->post(route('checkout.store'), limitedCheckout(['email' => 'grace@example.com']))->assertRedirect(route('checkout.thank-you'));
    expect(Order::latest('id')->first()->coupon_code)->toBe('LIMITED');
});
