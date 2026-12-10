<?php

use App\Models\Product;
use App\Models\ProductReview;
use Database\Seeders\ShopSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->product = Product::ordered()->first();
});

function reviewData(array $overrides = []): array
{
    return [
        'name' => 'Ada',
        'email' => 'ada@example.test',
        'rating' => 4,
        'body' => 'Creamy, rich and not too sweet.',
        ...$overrides,
    ];
}

function approvedReview(Product $product, int $rating, array $attributes = []): ProductReview
{
    return $product->reviews()->create([
        ...reviewData(['rating' => $rating]),
        'status' => 'approved',
        'approved_at' => now(),
        ...$attributes,
    ]);
}

it('stores a review as pending, without touching the rating', function () {
    $this->from(route('shop.show', $this->product))
        ->post(route('shop.reviews.store', $this->product), reviewData())
        ->assertRedirect(route('shop.show', $this->product))
        ->assertSessionHas('success', 'Thank you! Your review will appear once it has been approved.');

    $review = ProductReview::sole();
    expect($review)->status->toBe('pending')->rating->toBe(4)->product_id->toBe($this->product->id)
        ->and($this->product->fresh())->rating->toEqual('4.9')->reviews_count->toBe(0);
});

it('validates reviews', function (array $overrides, string $field) {
    $this->post(route('shop.reviews.store', $this->product), reviewData($overrides))
        ->assertSessionHasErrors($field);

    expect(ProductReview::count())->toBe(0);
})->with([
    'no name' => [['name' => ''], 'name'],
    'bad email' => [['email' => 'not-an-email'], 'email'],
    'no rating' => [['rating' => null], 'rating'],
    'rating too high' => [['rating' => 6], 'rating'],
    'rating zero' => [['rating' => 0], 'rating'],
    'review too short' => [['body' => 'Yum'], 'body'],
]);

it('drops reviews that fill the honeypot and rate limits the form', function () {
    $this->post(route('shop.reviews.store', $this->product), reviewData(['website' => 'http://spam.test']))
        ->assertSessionHas('success');
    expect(ProductReview::count())->toBe(0);

    // The honeypot post used one of the six tries a minute.
    foreach (range(1, 5) as $i) {
        $this->post(route('shop.reviews.store', $this->product), reviewData(['body' => "Lovely scoop number {$i}"]))
            ->assertSessionHasNoErrors();
    }
    $this->post(route('shop.reviews.store', $this->product), reviewData())
        ->assertSessionHas('error');

    expect(ProductReview::count())->toBe(5);
});

it('refuses reviews of hidden products', function () {
    $this->product->update(['is_active' => false]);

    $this->post(route('shop.reviews.store', $this->product), reviewData())->assertNotFound();
});

it('shows only approved reviews on the product page, newest first and paged', function () {
    approvedReview($this->product, 5, ['name' => 'Old', 'approved_at' => now()->subDay()]);
    approvedReview($this->product, 3, ['name' => 'New']);
    $this->product->reviews()->create([...reviewData(['name' => 'Waiting']), 'status' => 'pending']);
    $this->product->reviews()->create([...reviewData(['name' => 'Spam']), 'status' => 'rejected']);

    $this->get(route('shop.show', $this->product))->assertInertia(fn (Assert $page) => $page
        ->component('Frontend/ProductPage')
        ->where('reviews.total', 2)
        ->where('reviews.data.0.name', 'New')
        ->where('reviews.data.1.name', 'Old')
        ->missing('reviews.data.0.email')
        ->where('product.rating', '4.0')
        ->where('product.reviews_count', 2));

    foreach (range(1, 5) as $i) {
        approvedReview($this->product, 5, ['name' => "Fan {$i}"]);
    }
    $this->get(route('shop.show', [$this->product, 'reviews_page' => 2]))
        ->assertInertia(fn (Assert $page) => $page
            ->where('reviews.current_page', 2)
            ->where('reviews.last_page', 2)
            ->has('reviews.data', 2));
});

it('keeps the cached rating in step with approved reviews', function () {
    $five = approvedReview($this->product, 5);
    $two = approvedReview($this->product, 2);

    expect($this->product->fresh())->rating->toEqual('3.5')->reviews_count->toBe(2);

    $two->moderate('rejected');
    expect($this->product->fresh())->rating->toEqual('5.0')->reviews_count->toBe(1);

    $five->delete();
    // No approved reviews left: back to the admin's starting rating.
    expect($this->product->fresh())->rating->toEqual('4.9')->reviews_count->toBe(0);
});

it('sorts the shop by the review-based rating', function () {
    $last = Product::ordered()->get()->last();
    approvedReview($last, 5);
    approvedReview($this->product, 1);

    $this->get(route('shop.index', ['sort' => 'rating']))->assertInertia(fn (Assert $page) => $page
        ->where('products.data.0.id', $last->id)
        ->where('products.data.7.id', $this->product->id));
});
