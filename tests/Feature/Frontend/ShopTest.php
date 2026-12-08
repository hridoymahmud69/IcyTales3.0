<?php

use App\Models\Product;
use Database\Seeders\ShopSeeder;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => $this->seed(ShopSeeder::class));

it('lists products with categories, featured items and price bounds', function () {
    $this->get(route('shop.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Frontend/ShopPage')
            ->has('products.data', 8)
            ->where('products.total', 8)
            ->has('categories', 4)
            ->where('categories.0.products_count', 4)
            ->has('featured', 4)
            ->where('priceBounds.min', 3)
            ->where('priceBounds.max', 6)
            ->where('filters.sort', 'default')
            ->where('filters.view', 'grid')
        );
});

it('filters products by search term', function () {
    $this->get(route('shop.index', ['q' => 'peach']))
        ->assertInertia(fn (Assert $page) => $page
            ->has('products.data', 1)
            ->where('products.data.0.name', 'Peach Melba Sundae')
            ->where('filters.q', 'peach')
        );
});

it('filters products by category and price range', function () {
    $this->get(route('shop.index', ['categories' => ['sundaes'], 'min_price' => 5.4]))
        ->assertInertia(fn (Assert $page) => $page
            ->where('products.total', 3)
            ->where('filters.categories', ['sundaes'])
        );
});

it('sorts products by price', function () {
    $this->get(route('shop.index', ['sort' => 'price_asc']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('products.data.0.name', 'Mint Chocolate Chip Cone')
        );

    $this->get(route('shop.index', ['sort' => 'price_desc']))
        ->assertInertia(fn (Assert $page) => $page
            ->where('products.data.0.name', 'Strawberry Sundae')
        );
});

it('ignores unknown sort and view values', function () {
    $this->get(route('shop.index', ['sort' => 'drop table', 'view' => 'weird']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('filters.sort', 'default')
            ->where('filters.view', 'grid')
        );
});

it('shows a product with its options, gallery and related products', function () {
    $product = Product::where('slug', 'classic-vanilla-ice-cream')->first();

    $this->get(route('shop.show', $product))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Frontend/ProductPage')
            ->where('product.name', 'Classic Vanilla Ice Cream')
            ->where('product.sizes', ['L', 'M', 'S'])
            ->has('product.colors', 4)
            ->where('product.gallery.0', $product->image)
            ->has('related', 7)
        );
});

it('returns 404 for an unknown product', function () {
    $this->get('/shop/not-a-real-ice-cream')->assertNotFound();
});
