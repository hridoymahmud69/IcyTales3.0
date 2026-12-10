<?php

use App\Models\Order;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

it('sends guests to the admin login and forbids admins without the orders permission', function () {
    $this->get(route('super_admin.orders.index'))->assertRedirect(route('admin-login'));

    actingAsAdmin(['manage catalogue']);
    $order = makeOrder();

    $this->get(route('super_admin.orders.index'))->assertForbidden();
    $this->get(route('super_admin.orders.show', $order))->assertForbidden();
    $this->patch(route('super_admin.orders.status', $order), ['status' => 'completed'])->assertForbidden();
});

it('lists orders newest first with a revenue summary that skips cancelled orders', function () {
    actingAsAdmin(['manage orders']);
    makeOrder(['total' => 10], [['product_name' => 'A'], ['product_name' => 'B']]);
    makeOrder(['total' => 30, 'status' => 'cancelled']);
    $latest = makeOrder(['total' => 5, 'first_name' => 'Grace', 'last_name' => 'Hopper']);

    $this->get(route('super_admin.orders.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Order/Index')
            ->has('orders.data', 3)
            ->where('orders.data.0.number', $latest->number)
            ->where('orders.data.0.customer', 'Grace Hopper')
            ->where('orders.data.2.items_count', 2)
            ->where('summary.count', 3)
            ->where('summary.revenue', 15)
            ->has('statuses', 4));
});

it('filters orders by search, status and date', function () {
    actingAsAdmin(['manage orders']);
    $old = makeOrder(['email' => 'old@example.test']);
    $old->forceFill(['created_at' => now()->subDays(10)])->save();
    $done = makeOrder(['status' => 'completed', 'first_name' => 'Grace', 'last_name' => 'Hopper']);

    $numbers = fn (array $query) => $this->get(route('super_admin.orders.index', $query))->viewData('page')['props']['orders']['data'];
    $only = fn (array $query, Order $order) => expect(array_column($numbers($query), 'number'))->toBe([$order->number]);

    $only(['search' => 'old@'], $old);
    $only(['search' => 'grace hop'], $done);
    $only(['search' => $done->number], $done);
    $only(['status' => 'completed'], $done);
    $only(['to' => now()->subDays(5)->toDateString()], $old);
    $only(['from' => now()->toDateString()], $done);

    // Junk filter values are ignored rather than breaking the query.
    $this->get(route('super_admin.orders.index', ['status' => 'shipped', 'from' => 'yesterday', 'sort_by' => 'email']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('orders.data', 2)
            ->where('filters.status', '')
            ->where('filters.from', '')
            ->where('filters.sort_by', null));
});

it('shows an order with its items, totals and customer history', function () {
    actingAsAdmin(['manage orders']);
    makeOrder();
    $order = makeOrder(
        ['coupon_code' => 'VEGAN20', 'discount' => 2, 'notes' => "Ring twice\nThanks"],
        [['product_name' => 'Mint Cone', 'color' => 'Green', 'size' => 'M', 'quantity' => 2, 'line_total' => 10]],
    );

    $this->get(route('super_admin.orders.show', $order))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Order/Show')
            ->where('order.number', $order->number)
            ->where('order.coupon_code', 'VEGAN20')
            ->where('order.notes', "Ring twice\nThanks")
            ->where('order.previous_orders', 1)
            ->where('order.items.0.product_name', 'Mint Cone')
            ->where('order.items.0.size', 'M')
            ->where('order.items.0.product_id', null));
});

it('updates the order status', function () {
    Notification::fake();
    actingAsAdmin(['manage orders']);
    $order = makeOrder();

    $this->from(route('super_admin.orders.show', $order))
        ->patch(route('super_admin.orders.status', $order), ['status' => 'processing'])
        ->assertRedirect(route('super_admin.orders.show', $order))
        ->assertSessionHas('success', "Order {$order->number} is now processing. The customer has been emailed.");

    expect($order->fresh()->status)->toBe('processing');
});

it('rejects an unknown status', function (mixed $status) {
    actingAsAdmin(['manage orders']);
    $order = makeOrder();

    $this->patch(route('super_admin.orders.status', $order), ['status' => $status])->assertSessionHasErrors('status');

    expect($order->fresh()->status)->toBe('pending');
})->with(['shipped', '', null, 'PENDING']);
