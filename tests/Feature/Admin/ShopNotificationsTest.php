<?php

use App\Models\Product;
use App\Models\User;
use App\Notifications\NewContactMessage;
use App\Notifications\NewOrderPlaced;
use App\Notifications\OrderConfirmation;
use App\Notifications\OrderStatusChanged;
use App\Support\Money;
use Database\Seeders\ShopSeeder;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;

beforeEach(fn () => Notification::fake());

it('emails admins who manage orders when an order is placed', function () {
    $this->seed(ShopSeeder::class);
    $orders = actingAsAdmin(['manage orders']);
    $other = User::factory()->create();
    auth('admin')->logout();

    $this->post(route('cart.add'), ['product_id' => Product::first()->id]);
    $this->post(route('checkout.store'), [
        'first_name' => 'Ada', 'last_name' => 'Lovelace', 'email' => 'ada@example.com', 'phone' => '0400 000 000',
        'address' => '1 Cone St', 'city' => 'Melbourne', 'postcode' => '3000', 'country' => 'Australia',
        'payment_method' => 'cod',
    ])->assertRedirect(route('checkout.thank-you'));

    Notification::assertSentTo($orders, NewOrderPlaced::class, function (NewOrderPlaced $notification) use ($orders) {
        $mail = $notification->toMail($orders);

        return str_starts_with($mail->subject, 'New order IT-') && $mail->actionUrl === route('super_admin.orders.show', $notification->order);
    });
    Notification::assertNotSentTo($other, NewOrderPlaced::class);
});

it('emails admins who manage customers about a new contact message', function () {
    $customers = actingAsAdmin(['manage customers']);
    auth('admin')->logout();

    $this->post(route('contact.store'), [
        'first_name' => 'Sam', 'last_name' => 'Scoop', 'email' => 'sam@example.test', 'message' => "Hello\nthere",
    ])->assertSessionHasNoErrors();

    Notification::assertSentTo($customers, NewContactMessage::class, function (NewContactMessage $notification) use ($customers) {
        $mail = $notification->toMail($customers);

        return $mail->subject === 'New message from Sam Scoop' && in_array('“Hello there”', $mail->introLines, true);
    });
});

it('emails the customer whenever the status really changes', function () {
    actingAsAdmin(['manage orders']);
    $order = makeOrder(['email' => 'ada@example.test']);

    // Saving the same status sends nothing.
    $this->patch(route('super_admin.orders.status', $order), ['status' => $order->status])
        ->assertSessionHas('success', "Order {$order->number} is now pending.");
    Notification::assertNothingSent();

    $this->patch(route('super_admin.orders.status', $order), ['status' => 'completed'])
        ->assertSessionHas('success', "Order {$order->number} is now completed. The customer has been emailed.");

    Notification::assertSentOnDemand(OrderStatusChanged::class, function (OrderStatusChanged $notification, array $channels, AnonymousNotifiable $notifiable) {
        $mail = $notification->toMail($notifiable);

        return $notifiable->routes['mail'] === 'ada@example.test'
            && $mail->subject === "Your IcyTales order {$notification->order->number} is completed";
    });
    Notification::assertSentOnDemandTimes(OrderStatusChanged::class, 1);
});

it('sends the customer an order confirmation at checkout', function () {
    $this->seed(ShopSeeder::class);
    $product = Product::first();

    $this->post(route('cart.add'), ['product_id' => $product->id, 'quantity' => 2]);
    $this->post(route('checkout.store'), [
        'first_name' => 'Ada', 'last_name' => 'Lovelace', 'email' => 'ada@example.com', 'phone' => '0400 000 000',
        'address' => '1 Cone St', 'city' => 'Melbourne', 'postcode' => '3000', 'country' => 'Australia',
        'payment_method' => 'cod',
    ])->assertRedirect(route('checkout.thank-you'));

    Notification::assertSentOnDemand(OrderConfirmation::class, function (OrderConfirmation $notification, array $channels, AnonymousNotifiable $notifiable) use ($product) {
        $mail = $notification->toMail($notifiable);
        $lines = implode('
', $mail->introLines);

        return $notifiable->routes['mail'] === 'ada@example.com'
            && $mail->subject === "Your IcyTales order {$notification->order->number} is confirmed"
            && str_contains($lines, "2 × {$product->name}")
            && str_contains($lines, '**Total: '.Money::format($notification->order->total).'**')
            && str_contains($lines, '1 Cone St, Melbourne 3000, Australia');
    });
});

it('sends no confirmation when the checkout fails validation', function () {
    $this->seed(ShopSeeder::class);
    $this->post(route('cart.add'), ['product_id' => Product::first()->id]);

    $this->post(route('checkout.store'), ['email' => 'not-an-email'])->assertSessionHasErrors('email');

    Notification::assertNothingSent();
});
