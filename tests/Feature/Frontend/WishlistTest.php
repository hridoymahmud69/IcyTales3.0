<?php

use App\Models\Product;
use Database\Seeders\ShopSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->seed(ShopSeeder::class);
    [$this->first, $this->second] = Product::ordered()->take(2)->get()->all();
});

it('toggles products on and off the wishlist and shares their ids', function () {
    $this->from(route('shop.index'))
        ->post(route('wishlist.toggle'), ['product_id' => $this->first->id])
        ->assertRedirect(route('shop.index'))
        ->assertSessionHas('success', "{$this->first->name} was added to your wishlist.");
    $this->post(route('wishlist.toggle'), ['product_id' => $this->second->id]);

    expect(session('wishlist'))->toBe([$this->first->id, $this->second->id]);
    $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
        ->where('wishlist_ids', [$this->first->id, $this->second->id]));

    $this->post(route('wishlist.toggle'), ['product_id' => $this->first->id])
        ->assertSessionHas('success', "{$this->first->name} was removed from your wishlist.");
    expect(session('wishlist'))->toBe([$this->second->id]);
});

it('rejects unknown and hidden products', function () {
    $this->second->update(['is_active' => false]);

    $this->post(route('wishlist.toggle'), ['product_id' => 99999])->assertSessionHasErrors('product_id');
    $this->post(route('wishlist.toggle'), ['product_id' => $this->second->id])->assertSessionHasErrors('product_id');
    $this->post(route('wishlist.toggle'), [])->assertSessionHasErrors('product_id');

    expect(session('wishlist', []))->toBe([]);
});

it('lists saved products newest first and skips ones taken off sale', function () {
    $third = Product::ordered()->skip(2)->first();
    $this->withSession(['wishlist' => [$this->first->id, $this->second->id, $third->id]]);
    $third->update(['is_active' => false]);

    $this->get(route('wishlist.index'))->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Frontend/WishlistPage')
            ->has('products', 2)
            ->where('products.0.id', $this->second->id)
            ->where('products.1.id', $this->first->id)
            ->has('products.0.slug'));

    expect(session('wishlist'))->toBe([$this->first->id, $this->second->id]);
});

it('shows an empty wishlist', function () {
    $this->get(route('wishlist.index'))->assertInertia(fn (Assert $page) => $page->has('products', 0));
});

it('moves a saved product to the cart', function () {
    $this->withSession(['wishlist' => [$this->first->id]]);

    $this->from(route('wishlist.index'))
        ->post(route('wishlist.move'), ['product_id' => $this->first->id])
        ->assertRedirect(route('wishlist.index'))
        ->assertSessionHas('success', "{$this->first->name} was moved to your cart.");

    expect(session('wishlist'))->toBe([])
        ->and(collect(session('cart'))->first())
        ->product_id->toBe($this->first->id)
        ->quantity->toBe(1)
        ->color->toBe($this->first->colorNames()[0] ?? null)
        ->size->toBe($this->first->sizes[0] ?? null);
});
