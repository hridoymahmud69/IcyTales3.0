<?php

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(fn () => Storage::fake('public'));

it('sends guests to the admin login', function () {
    $this->get(route('super_admin.categories.index'))->assertRedirect(route('admin-login'));
});

it('forbids admins without the catalogue permission', function () {
    actingAsAdmin(['manage setting']);

    $this->get(route('super_admin.categories.index'))->assertForbidden();
    $this->post(route('super_admin.categories.store'), ['name' => 'Sorbet'])->assertForbidden();
});

it('lists categories in manual order with product counts', function () {
    actingAsAdmin(['manage catalogue']);
    $cones = Category::create(['name' => 'Cones', 'slug' => 'cones']);
    Category::create(['name' => 'Cups', 'slug' => 'cups']);
    Product::create(['name' => 'Waffle', 'slug' => 'waffle', 'price' => 3, 'category_id' => $cones->id]);

    $this->get(route('super_admin.categories.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Category/Index')
            ->has('categories.data', 2)
            ->where('categories.data.0.name', 'Cones')
            ->where('categories.data.0.products_count', 1)
            ->where('reorderable', true)
        );
});

it('searches and sorts by a whitelisted column only', function () {
    actingAsAdmin(['manage catalogue']);
    Category::create(['name' => 'Cones', 'slug' => 'cones']);
    Category::create(['name' => 'Bars', 'slug' => 'bars']);

    $this->get(route('super_admin.categories.index', ['search' => 'bar']))
        ->assertInertia(fn (Assert $page) => $page->has('categories.data', 1)->where('reorderable', false));

    $this->get(route('super_admin.categories.index', ['sort_by' => 'name; drop table users']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('filters.sort_by', null));
});

it('renders the create, edit and show pages', function () {
    actingAsAdmin(['manage catalogue']);
    $category = Category::create(['name' => 'Cones', 'slug' => 'cones']);
    Product::create(['name' => 'Waffle', 'slug' => 'waffle', 'price' => 3, 'category_id' => $category->id]);

    $this->get(route('super_admin.categories.create'))
        ->assertInertia(fn (Assert $page) => $page->component('SuperAdmin/Category/Create'));
    $this->get(route('super_admin.categories.edit', $category))
        ->assertInertia(fn (Assert $page) => $page->component('SuperAdmin/Category/Edit')->where('category.slug', 'cones'));
    $this->get(route('super_admin.categories.show', $category))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Category/Show')
            ->where('category.name', 'Cones')
            ->where('products.0.name', 'Waffle'));
});

it('forbids the show page without the catalogue permission', function () {
    actingAsAdmin([]);

    $this->get(route('super_admin.categories.show', Category::create(['name' => 'A', 'slug' => 'a'])))->assertForbidden();
});

it('creates a category with a generated slug and an uploaded image', function () {
    actingAsAdmin(['manage catalogue']);

    $this->post(route('super_admin.categories.store'), [
        'name' => 'Frozen Yogurt',
        'image' => UploadedFile::fake()->image('yogurt.png'),
    ])->assertRedirect(route('super_admin.categories.index'))->assertSessionHas('success');

    $category = Category::firstWhere('slug', 'frozen-yogurt');
    expect($category)->not->toBeNull()
        ->and($category->image)->toStartWith('/storage/categories/');
    Storage::disk('public')->assertExists(str($category->image)->after('/storage/')->toString());
});

it('rejects a duplicate slug and a non-image upload', function () {
    actingAsAdmin(['manage catalogue']);
    Category::create(['name' => 'Cones', 'slug' => 'cones']);

    $this->post(route('super_admin.categories.store'), [
        'name' => 'Cones',
        'image' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf'),
    ])->assertSessionHasErrors(['slug', 'image']);
});

it('updates a category, keeping its own slug and removing the image', function () {
    actingAsAdmin(['manage catalogue']);
    $category = Category::create(['name' => 'Cones', 'slug' => 'cones', 'image' => '/assets/frontend/common/cone.png']);

    $this->put(route('super_admin.categories.update', $category), [
        'name' => 'Waffle Cones',
        'slug' => 'cones',
        'remove_image' => true,
    ])->assertRedirect(route('super_admin.categories.show', $category))->assertSessionHasNoErrors();

    expect($category->fresh())
        ->name->toBe('Waffle Cones')
        ->image->toBeNull();
});

it('deletes a category and leaves its products uncategorised', function () {
    actingAsAdmin(['manage catalogue']);
    $category = Category::create(['name' => 'Cones', 'slug' => 'cones']);
    $product = Product::create(['name' => 'Waffle', 'slug' => 'waffle', 'price' => 3, 'category_id' => $category->id]);

    $this->delete(route('super_admin.categories.destroy', $category))->assertSessionHas('success');

    expect(Category::count())->toBe(0)
        ->and($product->fresh()->category_id)->toBeNull();
});

it('moves a category up', function () {
    actingAsAdmin(['manage catalogue']);
    Category::create(['name' => 'A', 'slug' => 'a']);
    $b = Category::create(['name' => 'B', 'slug' => 'b']);

    $this->post(route('super_admin.categories.reorder', $b), ['direction' => 'up'])->assertRedirect();
    $this->post(route('super_admin.categories.reorder', $b), ['direction' => 'sideways'])->assertSessionHasErrors('direction');

    expect(Category::ordered()->pluck('slug')->all())->toBe(['b', 'a']);
});
