<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => Storage::fake('public'));

function productPayload(array $overrides = []): array
{
    return [
        'category_id' => null,
        'name' => 'Mango Sorbet',
        'slug' => '',
        'short_description' => 'Sunny and sharp.',
        'description' => "First paragraph.\n\nSecond paragraph.",
        'price' => 8,
        'compare_at_price' => null,
        'discount_percent' => null,
        'image' => UploadedFile::fake()->image('mango.png'),
        'card_color' => '#FFE4EC',
        'colors' => [['name' => 'Orange', 'hex' => '#FFA500']],
        'sizes' => ['S', ' M ', ''],
        'is_featured' => true,
        'is_best_seller' => false,
        'is_active' => true,
        ...$overrides,
    ];
}

function makeProduct(array $attributes = []): Product
{
    static $n = 0;
    $n++;

    return Product::create([
        'name' => "Product {$n}",
        'slug' => "product-{$n}",
        'price' => 5,
        'image' => '/assets/frontend/common/product-1.png',
        ...$attributes,
    ]);
}

describe('admin', function () {
    it('forbids admins without the catalogue permission', function () {
        actingAsAdmin(['manage orders']);

        $this->get(route('super_admin.products.index'))->assertForbidden();
        $this->get(route('super_admin.products.create'))->assertForbidden();
    });

    it('lists and filters products', function () {
        actingAsAdmin(['manage catalogue']);
        $cones = Category::create(['name' => 'Cones', 'slug' => 'cones']);
        makeProduct(['name' => 'Waffle', 'category_id' => $cones->id, 'is_featured' => true]);
        makeProduct(['name' => 'Hidden', 'is_active' => false]);
        makeProduct(['name' => 'Deal', 'price' => 4, 'compare_at_price' => 5]);

        $this->get(route('super_admin.products.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('SuperAdmin/Product/Index')
                ->has('products.data', 3)
                ->where('products.data.0.category.name', 'Cones')
                ->has('categories', 1)
                ->where('reorderable', true)
            );

        $filter = fn (array $query, array $names) => $this->get(route('super_admin.products.index', $query))
            ->assertInertia(fn (Assert $page) => $page
                ->where('products.data', fn ($rows) => collect($rows)->pluck('name')->all() === $names)
                ->where('reorderable', false));

        $filter(['category' => (string) $cones->id], ['Waffle']);
        $filter(['category' => 'none'], ['Hidden', 'Deal']);
        $filter(['status' => 'inactive'], ['Hidden']);
        $filter(['on_offer' => 1], ['Deal']);
        $filter(['featured' => 1], ['Waffle']);
        $filter(['search' => 'dea'], ['Deal']);
        $filter(['sort_by' => 'price'], ['Deal', 'Waffle', 'Hidden']);
    });

    it('creates a product with images, options and a worked-out slug', function () {
        actingAsAdmin(['manage catalogue']);

        $response = $this->post(route('super_admin.products.store'), productPayload([
            'compare_at_price' => 10,
            'gallery' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.jpg')],
        ]));

        $product = Product::firstWhere('slug', 'mango-sorbet');
        $response->assertRedirect(route('super_admin.products.show', $product))->assertSessionHas('success');

        expect($product)
            ->image->toStartWith('/storage/products/')
            ->discount_percent->toBe(20)
            ->sizes->toBe(['S', 'M'])
            ->colors->toEqual([['name' => 'Orange', 'hex' => '#FFA500']])
            ->is_featured->toBeTrue()
            ->and($product->images()->pluck('sort_order')->all())->toBe([1, 2]);
        Storage::disk('public')->assertExists(str($product->image)->after('/storage/')->toString());
    });

    it('renders the create, edit and show pages', function () {
        actingAsAdmin(['manage catalogue']);
        $category = Category::create(['name' => 'Cones', 'slug' => 'cones']);
        $product = makeProduct(['category_id' => $category->id, 'description' => 'Hi', 'sizes' => ['S']]);
        $product->images()->create(['path' => '/storage/products/g.jpg']);
        OrderItem::create([
            'order_id' => Order::create([
                'number' => 'IT-1', 'first_name' => 'A', 'last_name' => 'B', 'email' => 'a@b.test', 'phone' => '1',
                'address' => 'x', 'city' => 'y', 'postcode' => '1', 'country' => 'z', 'subtotal' => 10, 'total' => 10,
            ])->id,
            'product_id' => $product->id, 'product_name' => $product->name,
            'unit_price' => 5, 'quantity' => 2, 'line_total' => 10,
        ]);

        $this->get(route('super_admin.products.create'))
            ->assertInertia(fn (Assert $page) => $page->component('SuperAdmin/Product/Create')->has('categories', 1));

        $this->get(route('super_admin.products.edit', $product))
            ->assertInertia(fn (Assert $page) => $page
                ->component('SuperAdmin/Product/Edit')
                ->where('product.id', $product->id)
                ->has('product.images', 1));

        $this->get(route('super_admin.products.show', $product))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('SuperAdmin/Product/Show')
                ->where('product.category.name', 'Cones')
                ->where('product.sold', 2)
                ->where('product.orders', 1)
                ->has('product.images', 1));
    });

    it('validates product fields', function (array $overrides, string $field) {
        actingAsAdmin(['manage catalogue']);
        makeProduct(['slug' => 'taken']);

        $this->post(route('super_admin.products.store'), productPayload($overrides))->assertSessionHasErrors($field);
    })->with([
        'missing name' => [['name' => ''], 'name'],
        'duplicate slug' => [['slug' => 'taken'], 'slug'],
        'negative price' => [['price' => -1], 'price'],
        'compare-at not above price' => [['compare_at_price' => 8], 'compare_at_price'],
        'missing image on create' => [['image' => null], 'image'],
        'not an image' => [['image' => UploadedFile::fake()->create('a.pdf', 5, 'application/pdf')], 'image'],
        'bad card colour' => [['card_color' => 'pink'], 'card_color'],
        'bad option colour' => [['colors' => [['name' => 'Red', 'hex' => 'red']]], 'colors.0.hex'],
        'duplicate sizes' => [['sizes' => ['M', 'M']], 'sizes.1'],
        'unknown category' => [['category_id' => 999], 'category_id'],
    ]);

    it('updates a product without a new image and keeps the admin discount', function () {
        actingAsAdmin(['manage catalogue']);
        $product = makeProduct(['slug' => 'mango-sorbet']);

        $this->put(route('super_admin.products.update', $product), productPayload([
            'image' => null,
            'compare_at_price' => 10,
            'discount_percent' => 25,
            'colors' => null,
            'sizes' => null,
            'is_active' => false,
        ]))->assertRedirect(route('super_admin.products.show', $product))->assertSessionHasNoErrors();

        expect($product->fresh())
            ->name->toBe('Mango Sorbet')
            ->image->toBe('/assets/frontend/common/product-1.png')
            ->discount_percent->toBe(25)
            ->colors->toBe([])
            ->is_active->toBeFalse();
    });

    it('clears the discount when the compare-at price is removed', function () {
        actingAsAdmin(['manage catalogue']);
        $product = makeProduct(['slug' => 'mango-sorbet', 'compare_at_price' => 9, 'discount_percent' => 30]);

        $this->put(route('super_admin.products.update', $product), productPayload(['image' => null, 'discount_percent' => 30]))
            ->assertSessionHasNoErrors();

        expect($product->fresh()->discount_percent)->toBeNull();
    });

    it('replaces an uploaded image and deletes the old file', function () {
        actingAsAdmin(['manage catalogue']);
        $old = UploadedFile::fake()->image('old.png')->store('products', 'public');
        $product = makeProduct(['slug' => 'mango-sorbet', 'image' => '/storage/'.$old]);

        $this->put(route('super_admin.products.update', $product), productPayload())->assertSessionHasNoErrors();

        Storage::disk('public')->assertMissing($old);
        expect($product->fresh()->image)->not->toBe('/storage/'.$old);
    });

    it('reorders and removes gallery images', function () {
        actingAsAdmin(['manage catalogue']);
        $product = makeProduct();
        $first = $product->images()->create(['path' => '/storage/products/1.jpg']);
        $second = $product->images()->create(['path' => '/storage/products/2.jpg']);
        makeProduct()->images()->create(['path' => '/storage/products/other.jpg']);

        $this->post(route('super_admin.product-images.reorder', $second), ['direction' => 'up'])->assertRedirect();
        expect($product->images()->pluck('id')->all())->toBe([$second->id, $first->id]);

        $this->delete(route('super_admin.product-images.destroy', $first))->assertSessionHas('success');
        expect($product->images()->count())->toBe(1)
            ->and(ProductImage::count())->toBe(2);
    });

    it('deletes a product with its uploaded files but never design assets', function () {
        actingAsAdmin(['manage catalogue']);
        $upload = UploadedFile::fake()->image('g.png')->store('products', 'public');
        $product = makeProduct();
        $product->images()->create(['path' => '/storage/'.$upload]);

        $this->delete(route('super_admin.products.destroy', $product))->assertSessionHas('success');

        expect(Product::count())->toBe(0)->and(ProductImage::count())->toBe(0);
        Storage::disk('public')->assertMissing($upload);
    });

    it('moves a product down', function () {
        actingAsAdmin(['manage catalogue']);
        $a = makeProduct();
        $b = makeProduct();

        $this->post(route('super_admin.products.reorder', $a), ['direction' => 'down'])->assertRedirect();

        expect(Product::ordered()->pluck('id')->all())->toBe([$b->id, $a->id]);
    });
});

describe('storefront', function () {
    it('hides inactive products everywhere', function () {
        $visible = makeProduct(['name' => 'Visible', 'is_featured' => true, 'compare_at_price' => 9]);
        $hidden = makeProduct(['name' => 'Hidden', 'is_featured' => true, 'compare_at_price' => 9, 'is_active' => false]);

        $names = fn (string $prop) => fn (Assert $page) => $page->where($prop, fn ($rows) => collect($rows)->pluck('name')->all() === ['Visible']);

        $this->get(route('home'))->assertInertia($names('favorites'));
        $this->get(route('shop.index'))->assertInertia($names('products.data'));
        $this->get(route('shop.index'))->assertInertia($names('featured'));
        $this->get(route('special-offers'))->assertInertia($names('offers'));
        $this->get(route('shop.show', $hidden->slug))->assertNotFound();
        $this->get(route('shop.show', $visible->slug))->assertOk();
    });

    it('will not add an inactive product to the cart and drops it from existing carts', function () {
        $product = makeProduct();

        $this->post(route('cart.add'), ['product_id' => $product->id])->assertSessionHasNoErrors();
        $product->update(['is_active' => false]);

        $this->post(route('cart.add'), ['product_id' => $product->id])->assertSessionHasErrors('product_id');
        $this->get(route('cart.index'))->assertInertia(fn (Assert $page) => $page->has('cart.items', 0));
    });

    it('counts only active products per shop category', function () {
        $cones = Category::create(['name' => 'Cones', 'slug' => 'cones']);
        makeProduct(['category_id' => $cones->id]);
        makeProduct(['category_id' => $cones->id, 'is_active' => false]);

        $this->get(route('shop.index'))->assertInertia(fn (Assert $page) => $page
            ->where('categories.0.products_count', 1));
    });
});
