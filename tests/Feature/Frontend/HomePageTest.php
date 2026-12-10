<?php

use App\Models\Coupon;
use App\Models\NewsletterSubscriber;
use App\Notifications\NewsletterWelcome;
use Database\Seeders\CouponSeeder;
use Database\Seeders\ShopSeeder;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Inertia\Testing\AssertableInertia as Assert;

it('renders the storefront home page with catalogue data', function () {
    $this->seed(ShopSeeder::class);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Frontend/HomePage')
            ->has('categories', 4)
            ->has('favorites', 8)
            ->where('favorites.0.name', 'Chocolate Brownie Sundae')
            ->has('bestSellers', 8)
            ->where('bestSellers.0.name', 'Chocolate Chip Cookie Cone')
            ->where('cart_count', 0)
        );
});

it('subscribes an email to the newsletter and emails the welcome coupon', function () {
    Notification::fake();
    $this->seed(CouponSeeder::class);

    $this->from(route('home'))
        ->post(route('newsletter.subscribe'), ['email' => 'fan@example.com', 'agree' => true])
        ->assertRedirect(route('home'))
        ->assertSessionHas('success', "Thanks for subscribing! We've emailed you a 10% welcome code.");

    expect(NewsletterSubscriber::where('email', 'fan@example.com')->exists())->toBeTrue();

    Notification::assertSentOnDemand(
        NewsletterWelcome::class,
        fn (NewsletterWelcome $notification, array $channels, object $notifiable) => $notifiable->routes['mail'] === 'fan@example.com'
            && $notification->couponCode === 'WELCOME10'
            && $notification->unsubscribeUrl === NewsletterSubscriber::sole()->unsubscribeUrl()
    );
});

it('accepts mixed-case emails and stores them in lowercase', function () {
    Notification::fake();

    $this->post(route('newsletter.subscribe'), ['email' => '  Fan@Example.COM ', 'agree' => true])
        ->assertSessionHasNoErrors();

    expect(NewsletterSubscriber::sole()->email)->toBe('fan@example.com');
});

it('does not duplicate or re-email an existing newsletter subscriber', function () {
    Notification::fake();
    NewsletterSubscriber::create(['email' => 'fan@example.com']);

    $this->post(route('newsletter.subscribe'), ['email' => 'FAN@example.com', 'agree' => true])
        ->assertSessionHasNoErrors()
        ->assertSessionHas('success', "You're already subscribed. Thanks for being part of IcyTales!");

    expect(NewsletterSubscriber::count())->toBe(1);
    Notification::assertNothingSent();
});

it('seeds a working welcome coupon', function () {
    $this->seed(CouponSeeder::class);

    expect(Coupon::findRedeemable('WELCOME10'))
        ->not->toBeNull()
        ->discountFor(50)->toBe(5.0);
});

it('renders the welcome email with the coupon code and an unsubscribe link', function () {
    $mail = (new NewsletterWelcome('https://example.test/unsubscribe', 'WELCOME10', '10%'))
        ->toMail(new AnonymousNotifiable);

    expect($mail->subject)->toContain('10% off')
        ->and(implode(' ', $mail->introLines))->toContain('WELCOME10')
        ->and($mail->actionUrl)->toBe(route('shop.index'))
        ->and($mail->salutation)->toContain('https://example.test/unsubscribe');
});

it('requires a valid email and privacy consent to subscribe', function () {
    $this->post(route('newsletter.subscribe'), ['email' => 'not-an-email'])
        ->assertSessionHasErrors(['email', 'agree']);

    expect(NewsletterSubscriber::count())->toBe(0);
});
