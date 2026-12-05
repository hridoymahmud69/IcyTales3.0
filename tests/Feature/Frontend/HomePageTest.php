<?php

use App\Models\NewsletterSubscriber;
use Database\Seeders\ShopSeeder;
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

it('subscribes an email to the newsletter', function () {
    $this->from(route('home'))
        ->post(route('newsletter.subscribe'), ['email' => 'fan@example.com', 'agree' => true])
        ->assertRedirect(route('home'))
        ->assertSessionHas('success');

    expect(NewsletterSubscriber::where('email', 'fan@example.com')->exists())->toBeTrue();
});

it('does not duplicate an existing newsletter subscriber', function () {
    NewsletterSubscriber::create(['email' => 'fan@example.com']);

    $this->post(route('newsletter.subscribe'), ['email' => 'fan@example.com', 'agree' => true])
        ->assertSessionHasNoErrors();

    expect(NewsletterSubscriber::count())->toBe(1);
});

it('requires a valid email and privacy consent to subscribe', function () {
    $this->post(route('newsletter.subscribe'), ['email' => 'not-an-email'])
        ->assertSessionHasErrors(['email', 'agree']);

    expect(NewsletterSubscriber::count())->toBe(0);
});
