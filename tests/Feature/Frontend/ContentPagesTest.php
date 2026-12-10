<?php

use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\NewsletterSubscriber;
use App\Models\Product;
use Database\Seeders\CouponSeeder;
use Database\Seeders\ShopSeeder;
use Illuminate\Support\Facades\Notification;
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
    'coming soon' => ['coming-soon', 'Frontend/ComingSoonPage'],
]);

it('lists only discounted products on the special offers page', function () {
    $this->seed(ShopSeeder::class);
    Product::where('slug', 'rocky-road-sundae')->update(['compare_at_price' => null, 'discount_percent' => null]);

    $this->get(route('special-offers'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Frontend/SpecialOffersPage')
            ->has('offers', 7)
            ->where('offers.0.name', 'Strawberry Sundae')
            ->where('offers.0.compare_at_price', '12.99')
            ->where('offers.0.discount_percent', 28)
        );
});

it('fills two slider pages with the design offers first', function () {
    $this->seed(ShopSeeder::class);

    $this->get(route('special-offers'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('offers', 8)
            ->where('offers.1.name', 'Chocolate Chip Cookie Cone')
            ->where('offers.2.name', 'Rocky Road Sundae')
            ->where('offers.3.name', 'Peach Melba Sundae')
            ->where('offers.4.name', 'Classic Vanilla Ice Cream')
            ->where('offers.4.compare_at_price', '5.87')
            ->where('offers.4.discount_percent', 15)
        );
});

it('drives the summer banner from the promoted coupon', function () {
    $this->seed(CouponSeeder::class);

    $this->get(route('special-offers'))->assertInertia(fn (Assert $page) => $page
        ->where('promo', [
            'code' => 'SUMMER50',
            'badge' => '15%',
            'min_subtotal' => null,
            'ends_at' => null,
        ])
    );

    // Changing the coupon changes the banner, including conditions.
    Coupon::where('code', 'SUMMER50')->update([
        'type' => 'fixed', 'value' => 5, 'min_subtotal' => 30, 'expires_at' => '2030-08-31 23:59:59',
    ]);

    $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
        ->where('promo.badge', '৳5')
        ->where('promo.min_subtotal', '30.00')
        ->where('promo.ends_at', 'August 31, 2030')
    );
});

it('hides the summer banner when the promoted coupon cannot be redeemed', function (array $state) {
    $this->seed(CouponSeeder::class);
    Coupon::where('code', 'SUMMER50')->update($state);

    $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->where('promo', null));
    $this->get(route('special-offers'))->assertInertia(fn (Assert $page) => $page->where('promo', null));
})->with([
    'switched off' => [['is_active' => false]],
    'expired' => [['expires_at' => '2020-01-01 00:00:00']],
    'not started' => [['starts_at' => '2037-01-01 00:00:00']],
]);

it('seeds a working SUMMER50 code worth 15% off', function () {
    $this->seed(CouponSeeder::class);

    expect(Coupon::findRedeemable('summer50'))
        ->not->toBeNull()
        ->discountFor(40)->toBe(6.0);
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

it('subscribes from the coming soon page and returns to it', function () {
    Notification::fake();

    $this->from(route('coming-soon'))
        ->post(route('newsletter.subscribe'), ['email' => 'soon@example.com', 'agree' => true])
        ->assertRedirect(route('coming-soon'))
        ->assertSessionHas('success');

    expect(NewsletterSubscriber::where('email', 'soon@example.com')->exists())->toBeTrue();
});
