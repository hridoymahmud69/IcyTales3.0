<?php

use App\Models\Product;
use App\Models\ProductReview;
use Database\Seeders\ShopSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    $this->product = Product::ordered()->first();
});

function makeReview(Product $product, array $attributes = []): ProductReview
{
    return $product->reviews()->create([
        'name' => 'Ada',
        'email' => 'ada@example.test',
        'rating' => 2,
        'body' => 'Too sweet for me.',
        'status' => 'pending',
        ...$attributes,
    ]);
}

it('is only for admins who manage customers', function () {
    $review = makeReview($this->product);

    $this->get(route('super_admin.reviews.index'))->assertRedirect(route('admin-login'));

    actingAsAdmin(['manage catalogue']);
    $this->get(route('super_admin.reviews.index'))->assertForbidden();
    $this->patch(route('super_admin.reviews.status', $review), ['status' => 'approved'])->assertForbidden();
    $this->delete(route('super_admin.reviews.destroy', $review))->assertForbidden();
});

it('lists pending reviews first, with status tabs, counts and search', function () {
    actingAsAdmin(['manage customers']);
    makeReview($this->product, ['name' => 'Waiting']);
    makeReview($this->product, ['name' => 'Shown', 'status' => 'approved']);
    makeReview($this->product, ['name' => 'Hidden', 'status' => 'rejected']);

    $this->get(route('super_admin.reviews.index'))->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Review/Index')
            ->where('filters.status', 'pending')
            ->has('reviews.data', 1)
            ->where('reviews.data.0.name', 'Waiting')
            ->where('reviews.data.0.product.name', $this->product->name)
            ->where('counts.pending', 1)
            ->where('counts.approved', 1)
            ->where('counts.rejected', 1));

    $this->get(route('super_admin.reviews.index', ['status' => 'all']))
        ->assertInertia(fn (Assert $page) => $page->has('reviews.data', 3));
    $this->get(route('super_admin.reviews.index', ['status' => 'all', 'search' => $this->product->name]))
        ->assertInertia(fn (Assert $page) => $page->has('reviews.data', 3));
    $this->get(route('super_admin.reviews.index', ['status' => 'all', 'search' => 'Shown']))
        ->assertInertia(fn (Assert $page) => $page->has('reviews.data', 1));
});

it('shows a review', function () {
    actingAsAdmin(['manage customers']);
    $review = makeReview($this->product);

    $this->get(route('super_admin.reviews.show', $review))->assertInertia(fn (Assert $page) => $page
        ->component('SuperAdmin/Review/Show')
        ->where('review.email', 'ada@example.test')
        ->where('review.product.slug', $this->product->slug));
});

it('approves and rejects reviews, updating the product rating', function () {
    actingAsAdmin(['manage customers']);
    $review = makeReview($this->product);

    $this->from(route('super_admin.reviews.index'))
        ->patch(route('super_admin.reviews.status', $review), ['status' => 'approved'])
        ->assertRedirect(route('super_admin.reviews.index'))
        ->assertSessionHas('success', 'Review approved.');

    expect($review->fresh())->status->toBe('approved')->approved_at->not->toBeNull()
        ->and($this->product->fresh())->rating->toEqual('2.0')->reviews_count->toBe(1);

    $this->patch(route('super_admin.reviews.status', $review), ['status' => 'rejected']);
    expect($this->product->fresh())->rating->toEqual('4.9')->reviews_count->toBe(0);

    $this->patch(route('super_admin.reviews.status', $review), ['status' => 'deleted'])
        ->assertSessionHasErrors('status');
});

it('deletes a review and recalculates the rating', function () {
    actingAsAdmin(['manage customers']);
    $review = makeReview($this->product, ['status' => 'approved', 'rating' => 1]);
    expect($this->product->fresh()->rating)->toEqual('1.0');

    $this->delete(route('super_admin.reviews.destroy', $review))
        ->assertRedirect(route('super_admin.reviews.index'));

    expect(ProductReview::count())->toBe(0)
        ->and($this->product->fresh()->rating)->toEqual('4.9');
});

it('shows the pending count as a sidebar badge', function () {
    actingAsAdmin(['manage customers']);
    makeReview($this->product);
    makeReview($this->product);

    $this->get(route('super_admin.reviews.index'))
        ->assertInertia(fn (Assert $page) => $page->where('admin_counts.pending_reviews', 2));
});

it('lets the admin set the starting rating, used until reviews are approved', function () {
    actingAsAdmin(['manage catalogue']);

    $this->put(route('super_admin.products.update', $this->product), [
        ...$this->product->only(['category_id', 'name', 'slug', 'price']),
        'colors' => [], 'sizes' => [], 'initial_rating' => 4.2,
    ])->assertSessionHasNoErrors();
    expect($this->product->fresh())->initial_rating->toEqual('4.2')->rating->toEqual('4.2');

    makeReview($this->product, ['status' => 'approved', 'rating' => 5]);
    $this->put(route('super_admin.products.update', $this->product), [
        ...$this->product->only(['category_id', 'name', 'slug', 'price']),
        'colors' => [], 'sizes' => [], 'initial_rating' => 3,
    ])->assertSessionHasNoErrors();
    expect($this->product->fresh())->initial_rating->toEqual('3.0')->rating->toEqual('5.0');

    $this->put(route('super_admin.products.update', $this->product), [
        ...$this->product->only(['category_id', 'name', 'slug', 'price']),
        'colors' => [], 'sizes' => [], 'initial_rating' => 6,
    ])->assertSessionHasErrors('initial_rating');
});
