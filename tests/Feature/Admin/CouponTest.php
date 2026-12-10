<?php

use App\Models\Coupon;
use App\Models\Order;
use Inertia\Testing\AssertableInertia as Assert;

function couponPayload(array $overrides = []): array
{
    return [
        'code' => 'summer10',
        'type' => 'percent',
        'value' => 10,
        'min_subtotal' => null,
        'is_active' => true,
        'starts_at' => null,
        'expires_at' => null,
        ...$overrides,
    ];
}

it('forbids admins without the catalogue permission', function () {
    actingAsAdmin([]);

    $this->get(route('super_admin.coupons.index'))->assertForbidden();
});

it('lists coupons with their status and how often orders used them', function () {
    actingAsAdmin(['manage catalogue']);
    Coupon::create(['code' => 'OLD', 'type' => 'fixed', 'value' => 5, 'expires_at' => now()->subDay()]);
    Coupon::create(['code' => 'LATER', 'type' => 'percent', 'value' => 5, 'starts_at' => now()->addDay()]);
    Coupon::create(['code' => 'OFF', 'type' => 'percent', 'value' => 5, 'is_active' => false]);
    Coupon::create(['code' => 'NOW', 'type' => 'percent', 'value' => 5]);
    Order::create([
        'number' => 'IT-1', 'first_name' => 'A', 'last_name' => 'B', 'email' => 'a@b.test', 'phone' => '1',
        'address' => 'x', 'city' => 'y', 'postcode' => '1', 'country' => 'z',
        'coupon_code' => 'NOW', 'subtotal' => 10, 'discount' => 0.5, 'total' => 9.5,
    ]);

    $this->get(route('super_admin.coupons.index', ['sort_by' => 'code']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Coupon/Index')
            ->where('coupons.data.0.code', 'LATER')
            ->where('coupons.data.0.status', 'scheduled')
            ->where('coupons.data.1.code', 'NOW')
            ->where('coupons.data.1.status', 'active')
            ->where('coupons.data.1.uses', 1)
            ->where('coupons.data.2.status', 'inactive')
            ->where('coupons.data.3.status', 'expired')
            ->where('coupons.data.3.label', '৳5 off')
        );
});

it('renders the create, edit and show pages with usage', function () {
    actingAsAdmin(['manage catalogue']);
    $coupon = Coupon::create(['code' => 'NOW', 'type' => 'percent', 'value' => 10]);
    Order::create([
        'number' => 'IT-7', 'first_name' => 'Ada', 'last_name' => 'Lovelace', 'email' => 'a@b.test', 'phone' => '1',
        'address' => 'x', 'city' => 'y', 'postcode' => '1', 'country' => 'z',
        'coupon_code' => 'NOW', 'subtotal' => 20, 'discount' => 2, 'total' => 18,
    ]);

    $this->get(route('super_admin.coupons.create'))
        ->assertInertia(fn (Assert $page) => $page->component('SuperAdmin/Coupon/Create'));
    $this->get(route('super_admin.coupons.edit', $coupon))
        ->assertInertia(fn (Assert $page) => $page->component('SuperAdmin/Coupon/Edit')->where('coupon.uses', 1));
    $this->get(route('super_admin.coupons.show', $coupon))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Coupon/Show')
            ->where('coupon.status', 'active')
            ->where('coupon.uses', 1)
            ->where('coupon.total_discount', 2)
            ->where('recentOrders.0.number', 'IT-7')
            ->where('recentOrders.0.customer', 'Ada Lovelace'));
});

it('creates a coupon with an upper-cased code and a date window', function () {
    actingAsAdmin(['manage catalogue']);

    $this->post(route('super_admin.coupons.store'), couponPayload([
        'starts_at' => '2030-01-01T09:00',
        'expires_at' => '2030-01-31T23:59',
    ]))->assertRedirect(route('super_admin.coupons.index'));

    $coupon = Coupon::firstWhere('code', 'SUMMER10');
    expect($coupon)->not->toBeNull()
        ->and($coupon->expires_at->format('Y-m-d H:i'))->toBe('2030-01-31 23:59')
        // Not redeemable before its start date.
        ->and(Coupon::findRedeemable('summer10'))->toBeNull();
});

it('validates coupon fields', function (array $overrides, string $field) {
    actingAsAdmin(['manage catalogue']);
    Coupon::create(['code' => 'TAKEN', 'type' => 'percent', 'value' => 5]);

    $this->post(route('super_admin.coupons.store'), couponPayload($overrides))->assertSessionHasErrors($field);
})->with([
    'duplicate code (any case)' => [['code' => 'taken'], 'code'],
    'spaces in code' => [['code' => 'TWO WORDS'], 'code'],
    'unknown type' => [['type' => 'bogo'], 'type'],
    'percent over 100' => [['value' => 150], 'value'],
    'zero value' => [['value' => 0], 'value'],
    'end before start' => [['starts_at' => '2026-12-10T00:00', 'expires_at' => '2026-12-01T00:00'], 'expires_at'],
    'zero uses allowed' => [['max_uses' => 0], 'max_uses'],
    'fractional uses' => [['max_uses' => 1.5], 'max_uses'],
]);

it('saves usage limits and marks a used-up coupon', function () {
    actingAsAdmin(['manage catalogue']);

    $this->post(route('super_admin.coupons.store'), couponPayload(['max_uses' => 2, 'once_per_customer' => true]))
        ->assertSessionHasNoErrors();
    $coupon = Coupon::where('code', 'SUMMER10')->first();
    expect($coupon)->max_uses->toBe(2)->once_per_customer->toBeTrue();

    makeOrder(['coupon_code' => 'SUMMER10']);
    makeOrder(['coupon_code' => 'SUMMER10', 'status' => 'cancelled']);

    $this->get(route('super_admin.coupons.show', $coupon))
        ->assertInertia(fn (Assert $page) => $page->where('coupon.uses', 1)->where('coupon.status', 'active'));

    makeOrder(['coupon_code' => 'SUMMER10']);

    $this->get(route('super_admin.coupons.index'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('coupons.data.0.uses', 2)
            ->where('coupons.data.0.max_uses', 2)
            ->where('coupons.data.0.status', 'used_up'));
});

it('allows large fixed amounts but keeps its own code on update', function () {
    actingAsAdmin(['manage catalogue']);
    $coupon = Coupon::create(['code' => 'BIG', 'type' => 'percent', 'value' => 5]);

    $this->put(route('super_admin.coupons.update', $coupon), couponPayload([
        'code' => 'BIG', 'type' => 'fixed', 'value' => 150, 'is_active' => false,
    ]))->assertRedirect(route('super_admin.coupons.show', $coupon))->assertSessionHasNoErrors();

    expect($coupon->fresh())
        ->type->toBe('fixed')
        ->is_active->toBeFalse()
        ->and(Coupon::findRedeemable('BIG'))->toBeNull();
});

it('deletes a coupon', function () {
    actingAsAdmin(['manage catalogue']);
    $coupon = Coupon::create(['code' => 'BYE', 'type' => 'percent', 'value' => 5]);

    $this->delete(route('super_admin.coupons.destroy', $coupon))->assertSessionHas('success');

    expect(Coupon::count())->toBe(0);
});
