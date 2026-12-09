<?php

use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\Product;
use Database\Seeders\ShopSeeder;
use Illuminate\Support\Facades\Notification;

beforeEach(fn () => Notification::fake());

$contact = fn (array $overrides = []) => [
    'first_name' => 'Sam',
    'last_name' => 'Scoop',
    'email' => 'sam@example.test',
    'message' => 'Do you deliver?',
    ...$overrides,
];

it('silently drops contact messages and signups that fill the honeypot', function () use ($contact) {
    $this->from(route('contact'))
        ->post(route('contact.store'), $contact(['website' => 'http://spam.test']))
        ->assertRedirect(route('contact'))
        ->assertSessionHas('success')
        ->assertSessionHasNoErrors();

    $this->post(route('newsletter.subscribe'), ['email' => 'bot@spam.test', 'agree' => true, 'website' => 'x'])
        ->assertSessionHas('success');

    expect(ContactMessage::count())->toBe(0)
        ->and(NewsletterSubscriber::count())->toBe(0);
    Notification::assertNothingSent();
});

it('drops checkouts that fill the honeypot', function () {
    $this->seed(ShopSeeder::class);
    $this->post(route('cart.add'), ['product_id' => Product::first()->id]);

    $this->post(route('checkout.store'), [
        'first_name' => 'Bot', 'last_name' => 'Bot', 'email' => 'bot@spam.test', 'phone' => '0400 000 000',
        'address' => '1 Spam St', 'city' => 'Nowhere', 'postcode' => '0000', 'country' => 'Australia',
        'payment_method' => 'cod', 'website' => 'http://spam.test',
    ])->assertSessionHas('success');

    expect(Order::count())->toBe(0);
});

it('accepts real submissions with the honeypot left empty', function () use ($contact) {
    $this->post(route('contact.store'), $contact(['website' => '']))->assertSessionHasNoErrors();

    expect(ContactMessage::count())->toBe(1);
});

it('rate limits each public form per visitor and explains why in a toast', function () use ($contact) {
    foreach (range(1, 6) as $i) {
        $this->post(route('contact.store'), $contact(['message' => "Message number {$i}"]))->assertSessionHasNoErrors();
    }

    $this->from(route('contact'))
        ->post(route('contact.store'), $contact())
        ->assertRedirect(route('contact'))
        ->assertSessionHas('error', 'Too many tries in a short time. Please wait a minute and try again.');

    expect(ContactMessage::count())->toBe(6);

    // Other forms keep their own allowance.
    $this->post(route('newsletter.subscribe'), ['email' => 'fan@example.test', 'agree' => true])->assertSessionHas('success');
    expect(NewsletterSubscriber::count())->toBe(1);
});
