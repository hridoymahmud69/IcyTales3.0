<?php

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Notifications\NewOrderPlaced;
use App\Notifications\OrderConfirmation;
use App\Services\SiteContentService;
use App\Support\Money;
use Database\Seeders\CouponSeeder;
use Database\Seeders\ShopSeeder;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

const GATEWAY_PAGE = 'https://sandbox.sslcommerz.com/EasyCheckOut/testcde123';

beforeEach(function () {
    Notification::fake();
    config([
        'services.sslcommerz.store_id' => 'teststore',
        'services.sslcommerz.store_password' => 'secret@ssl',
        'services.sslcommerz.sandbox' => true,
    ]);
    $this->seed(ShopSeeder::class);
});

function checkoutDetails(array $overrides = []): array
{
    return [
        'first_name' => 'Ada', 'last_name' => 'Lovelace', 'email' => 'ada@example.com', 'phone' => '01700 000000',
        'address' => '1 Cone St', 'city' => 'Dhaka', 'postcode' => '1207', 'country' => 'Bangladesh',
        'payment_method' => 'sslcommerz',
        ...$overrides,
    ];
}

function fakeGateway(array $validation = [], array $session = []): void
{
    Http::fake([
        'sandbox.sslcommerz.com/gwprocess/*' => Http::response(['status' => 'SUCCESS', 'GatewayPageURL' => GATEWAY_PAGE, ...$session]),
        'sandbox.sslcommerz.com/validator/*' => function (Request $request) use ($validation) {
            $order = Order::latest('id')->first();

            return Http::response([
                'status' => 'VALID',
                'tran_id' => $order->transaction_id,
                'val_id' => $request['val_id'],
                'amount' => (string) $order->total,
                'currency_amount' => (string) $order->total,
                'currency_type' => 'BDT',
                'bank_tran_id' => 'BANK123',
                'card_type' => 'BKASH-BKash',
                'risk_level' => '0',
                ...$validation,
            ]);
        },
    ]);
}

/** Add a product and start an online checkout; returns the pending order. */
function startOnlineCheckout($test, array $overrides = []): Order
{
    $test->post(route('cart.add'), ['product_id' => Product::first()->id, 'quantity' => 2]);
    $test->post(route('checkout.store'), checkoutDetails($overrides))->assertRedirect(GATEWAY_PAGE);

    return Order::latest('id')->first();
}

it('offers online payment only when it is configured and switched on', function () {
    $this->post(route('cart.add'), ['product_id' => Product::first()->id]);

    $this->get(route('checkout.index'))
        ->assertInertia(fn (Assert $page) => $page->where('paymentMethods', ['cod', 'sslcommerz']));

    config(['services.sslcommerz.store_id' => null]);
    $this->get(route('checkout.index'))
        ->assertInertia(fn (Assert $page) => $page->where('paymentMethods', ['cod']));
    $this->post(route('checkout.store'), checkoutDetails())->assertSessionHasErrors('payment_method');

    config(['services.sslcommerz.store_id' => 'teststore']);
    app(SiteContentService::class)->save('store', ['online_payment_enabled' => false, 'cod_enabled' => true]);
    $this->get(route('checkout.index'))
        ->assertInertia(fn (Assert $page) => $page->where('paymentMethods', ['cod']));
});

it('falls back to cash on delivery when every method is switched off', function () {
    config(['services.sslcommerz.store_id' => null]);
    app(SiteContentService::class)->save('store', ['cod_enabled' => false]);
    $this->post(route('cart.add'), ['product_id' => Product::first()->id]);

    $this->get(route('checkout.index'))
        ->assertInertia(fn (Assert $page) => $page->where('paymentMethods', ['cod']));
});

it('creates an order awaiting payment and sends the customer to SSLCommerz in taka', function () {
    fakeGateway();

    $order = startOnlineCheckout($this);

    expect($order)
        ->payment_method->toBe('sslcommerz')
        ->payment_status->toBe('pending')
        ->status->toBe('pending')
        ->transaction_id->toStartWith($order->number.'-');

    Http::assertSent(fn (Request $request) => str_contains($request->url(), '/gwprocess/v4/api.php')
        && $request['store_id'] === 'teststore'
        && $request['currency'] === 'BDT'
        && $request['total_amount'] === number_format((float) $order->total, 2, '.', '')
        && $request['tran_id'] === $order->transaction_id
        && $request['success_url'] === route('payment.sslcommerz.success')
        && $request['ipn_url'] === route('payment.sslcommerz.ipn'));

    // Nothing is emailed and the cart stays until the payment is confirmed.
    Notification::assertNothingSent();
    $this->get(route('cart.index'))->assertInertia(fn (Assert $page) => $page->has('cart.items', 1));
    expect(Order::countsTowardsRevenue()->count())->toBe(0);
});

it('uses an Inertia location visit to leave for the gateway', function () {
    fakeGateway();
    $this->post(route('cart.add'), ['product_id' => Product::first()->id]);

    $this->withHeaders(['X-Inertia' => 'true'])
        ->post(route('checkout.store'), checkoutDetails())
        ->assertStatus(409)
        ->assertHeader('X-Inertia-Location', GATEWAY_PAGE);
});

it('gives up on the order when the gateway refuses to start a payment', function () {
    Http::fake(['sandbox.sslcommerz.com/*' => Http::response(['status' => 'FAILED', 'failedreason' => 'Store Credential Error Or Store is De-active'])]);
    $this->post(route('cart.add'), ['product_id' => Product::first()->id]);

    $this->post(route('checkout.store'), checkoutDetails())
        ->assertRedirect(route('checkout.index'))
        ->assertSessionHas('error');

    expect(Order::latest('id')->first())
        ->payment_status->toBe('failed')
        ->status->toBe('cancelled');
    Notification::assertNothingSent();
});

it('confirms a successful payment, emails once and shows the thank-you page', function () {
    fakeGateway();
    $order = startOnlineCheckout($this);

    $response = $this->post(route('payment.sslcommerz.success'), ['tran_id' => $order->transaction_id, 'val_id' => 'VAL1', 'status' => 'VALID'])
        ->assertRedirect(route('checkout.payment-result'));

    // The callback must not start a session (it would replace the customer's cookie).
    $response->assertCookieMissing(config('session.cookie'));

    expect($order->fresh())
        ->payment_status->toBe('paid')
        ->paid_at->not->toBeNull()
        ->payment_details->toMatchArray(['val_id' => 'VAL1', 'bank_tran_id' => 'BANK123', 'card_type' => 'BKASH-BKash']);

    Http::assertSent(fn (Request $request) => str_contains($request->url(), '/validator/api/validationserverAPI.php')
        && $request['val_id'] === 'VAL1' && $request['store_passwd'] === 'secret@ssl');

    // The IPN for the same payment changes nothing and sends nothing again.
    $this->post(route('payment.sslcommerz.ipn'), ['tran_id' => $order->transaction_id, 'val_id' => 'VAL1', 'status' => 'VALID'])
        ->assertOk();

    Notification::assertSentOnDemandTimes(OrderConfirmation::class, 1);
    Notification::assertSentOnDemand(OrderConfirmation::class, function (OrderConfirmation $notification, array $channels, $notifiable) {
        return str_contains(implode("\n", $notification->toMail($notifiable)->introLines), 'Payment: paid online');
    });

    $this->get(route('checkout.payment-result'))->assertRedirect(route('checkout.thank-you'));
    $this->get(route('checkout.thank-you'))->assertInertia(fn (Assert $page) => $page->where('orderNumber', $order->number));
    $this->get(route('cart.index'))->assertInertia(fn (Assert $page) => $page->has('cart.items', 0));
});

it('marks the order paid from the IPN alone', function () {
    fakeGateway();
    $admin = actingAsAdmin(['manage orders']);
    auth('admin')->logout();
    $order = startOnlineCheckout($this);

    $this->post(route('payment.sslcommerz.ipn'), ['tran_id' => $order->transaction_id, 'val_id' => 'VAL2', 'status' => 'VALID'])
        ->assertOk();

    expect($order->fresh()->isPaid())->toBeTrue();
    Notification::assertSentTo($admin, NewOrderPlaced::class);
});

it('does not trust a success callback the validation API does not confirm', function (array $validation) {
    fakeGateway($validation);
    $order = startOnlineCheckout($this);

    $this->post(route('payment.sslcommerz.success'), ['tran_id' => $order->transaction_id, 'val_id' => 'VAL3']);

    expect($order->fresh()->payment_status)->toBe('pending');
    Notification::assertNothingSent();

    $this->get(route('checkout.payment-result'))
        ->assertRedirect(route('checkout.index'))
        ->assertSessionHas('error');
})->with([
    'invalid' => [['status' => 'INVALID_TRANSACTION']],
    'wrong amount' => [['currency_amount' => '1.00', 'amount' => '1.00']],
    'wrong currency' => [['currency_type' => 'USD']],
    'other transaction' => [['tran_id' => 'IT-OTHER-1']],
]);

it('cancels the order on a failed or cancelled payment and refills the checkout form', function (string $callback, string $paymentStatus) {
    fakeGateway();
    $this->seed(CouponSeeder::class);
    $coupon = Coupon::where('code', 'VEGAN20')->first();
    $coupon->update(['max_uses' => 1]);

    $this->post(route('cart.add'), ['product_id' => Product::first()->id, 'quantity' => 2]);
    $this->post(route('cart.coupon.apply'), ['code' => 'VEGAN20']);
    $this->post(route('checkout.store'), checkoutDetails())->assertRedirect(GATEWAY_PAGE);
    $order = Order::latest('id')->first();

    // The pending order holds the only use of the coupon.
    expect($coupon->isUsedUp())->toBeTrue();

    $this->post(route("payment.sslcommerz.{$callback}"), ['tran_id' => $order->transaction_id, 'status' => strtoupper($paymentStatus)])
        ->assertRedirect(route('checkout.payment-result'));

    expect($order->fresh())
        ->payment_status->toBe($paymentStatus)
        ->status->toBe('cancelled');
    expect($coupon->isUsedUp())->toBeFalse();
    Notification::assertNothingSent();

    $this->get(route('checkout.payment-result'))->assertRedirect(route('checkout.index'))->assertSessionHas('error');
    $this->get(route('checkout.index'))->assertInertia(fn (Assert $page) => $page
        ->where('prefill.email', 'ada@example.com')
        ->where('prefill.city', 'Dhaka')
        ->has('cart.items', 1));
})->with([
    'failed' => ['fail', 'failed'],
    'cancelled' => ['cancel', 'cancelled'],
]);

it('ignores callbacks for unknown transactions', function () {
    fakeGateway();
    $order = startOnlineCheckout($this);

    $this->post(route('payment.sslcommerz.fail'), ['tran_id' => 'NOPE'])->assertRedirect(route('checkout.payment-result'));
    $this->post(route('payment.sslcommerz.ipn'), ['status' => 'VALID'])->assertOk();

    expect($order->fresh()->payment_status)->toBe('pending');
});

it('cancels online orders left unpaid for too long', function () {
    $old = makeOrder(['payment_method' => 'sslcommerz', 'payment_status' => 'pending', 'transaction_id' => 'T-OLD']);
    $old->forceFill(['created_at' => now()->subHours(2)])->save();
    $recent = makeOrder(['payment_method' => 'sslcommerz', 'payment_status' => 'pending', 'transaction_id' => 'T-NEW']);
    $cod = makeOrder();
    $cod->forceFill(['created_at' => now()->subHours(2)])->save();

    $this->artisan('orders:expire-unpaid')->expectsOutput('Cancelled 1 unpaid online order.')->assertSuccessful();

    expect($old->fresh())->status->toBe('cancelled')->payment_status->toBe('cancelled');
    expect($recent->fresh()->payment_status)->toBe('pending');
    expect($cod->fresh())->status->toBe('pending')->payment_status->toBe('unpaid');
});

it('shows the payment on the admin order screens', function () {
    actingAsAdmin(['manage orders']);
    $order = makeOrder([
        'payment_method' => 'sslcommerz', 'payment_status' => 'paid', 'transaction_id' => 'IT-X-ABC', 'paid_at' => now(),
        'payment_details' => ['bank_tran_id' => 'BANK9', 'card_type' => 'VISA-Dutch Bangla'],
    ]);

    $this->get(route('super_admin.orders.show', $order))->assertInertia(fn (Assert $page) => $page
        ->where('order.payment_status', 'paid')
        ->where('order.transaction_id', 'IT-X-ABC')
        ->where('order.payment_details.bank_tran_id', 'BANK9')
        ->where('paymentMethods.sslcommerz', 'Online payment (SSLCommerz)')
        ->has('order.paid_at'));

    $this->get(route('super_admin.orders.index'))->assertInertia(fn (Assert $page) => $page
        ->where('orders.data.0.payment_status', 'paid')
        ->where('paymentStatuses.paid', 'Paid'));
});

it('formats prices in taka', function () {
    expect(Money::format(1250.5))->toBe('৳1,250.50');

    $this->seed(CouponSeeder::class);
    $coupon = Coupon::first();
    $coupon->forceFill(['type' => Coupon::TYPE_FIXED, 'value' => 50])->save();
    expect($coupon->badge())->toBe('৳50');
});
