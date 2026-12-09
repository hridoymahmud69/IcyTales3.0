<?php

use App\Models\Product;
use App\Models\User;
use App\Notifications\NewContactMessage;
use App\Notifications\NewOrderPlaced;
use App\Notifications\OrderStatusChanged;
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

it('emails the customer about a status change only when asked and only if it changed', function () {
    actingAsAdmin(['manage orders']);
    $order = makeOrder(['email' => 'ada@example.test']);

    $this->patch(route('super_admin.orders.status', $order), ['status' => 'processing', 'notify_customer' => false]);
    Notification::assertNothingSent();

    $this->patch(route('super_admin.orders.status', $order), ['status' => 'processing', 'notify_customer' => true]);
    Notification::assertNothingSent();

    $this->patch(route('super_admin.orders.status', $order), ['status' => 'completed', 'notify_customer' => true])
        ->assertSessionHas('success', "Order {$order->number} is now completed. The customer has been emailed.");

    Notification::assertSentOnDemand(OrderStatusChanged::class, function (OrderStatusChanged $notification, array $channels, AnonymousNotifiable $notifiable) {
        $mail = $notification->toMail($notifiable);

        return $notifiable->routes['mail'] === 'ada@example.test'
            && $mail->subject === "Your IcyTales order {$notification->order->number} is completed";
    });
});
