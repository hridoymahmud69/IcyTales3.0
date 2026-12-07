<?php

use App\Models\ContactMessage;
use Database\Seeders\ShopSeeder;
use Inertia\Testing\AssertableInertia as Assert;

it('renders the content page', function (string $route, string $component) {
    $this->get(route($route))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component($component));
})->with([
    'about' => ['about', 'Frontend/AboutPage'],
    'team' => ['team', 'Frontend/TeamPage'],
    'reviews' => ['reviews', 'Frontend/ReviewsPage'],
    'faq' => ['faq', 'Frontend/FaqPage'],
    'privacy' => ['privacy', 'Frontend/PrivacyPage'],
    'terms' => ['terms', 'Frontend/TermsPage'],
    'contact' => ['contact', 'Frontend/ContactPage'],
]);

it('lists only discounted products on the special offers page', function () {
    $this->seed(ShopSeeder::class);

    $this->get(route('special-offers'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Frontend/SpecialOffersPage')
            ->has('offers', 4)
            ->where('offers.0.name', 'Strawberry Sundae')
            ->where('offers.0.compare_at_price', '12.99')
            ->where('offers.0.discount_percent', 28)
        );
});

it('does not send offer data to the home page cards', function () {
    $this->seed(ShopSeeder::class);

    $this->get(route('home'))
        ->assertInertia(fn (Assert $page) => $page
            ->missing('bestSellers.0.compare_at_price')
            ->missing('bestSellers.0.discount_percent')
        );
});

it('stores a contact message', function () {
    $this->from(route('contact'))
        ->post(route('contact.store'), [
            'first_name' => 'Ada',
            'last_name' => 'Lovelace',
            'email' => 'ada@example.com',
            'phone' => '+61 3 8376 6284',
            'message' => 'Can I book the store for a birthday party?',
        ])
        ->assertRedirect(route('contact'))
        ->assertSessionHas('success');

    expect(ContactMessage::where('email', 'ada@example.com')->exists())->toBeTrue();
});

it('validates the contact form', function () {
    $this->post(route('contact.store'), [
        'email' => 'not-an-email',
        'phone' => 'call me maybe',
        'message' => 'Hi',
    ])->assertSessionHasErrors(['first_name', 'last_name', 'email', 'phone', 'message']);

    expect(ContactMessage::count())->toBe(0);
});
