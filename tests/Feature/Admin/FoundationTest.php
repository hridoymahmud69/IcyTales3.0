<?php

use App\Models\Category;
use App\Models\Setting;
use App\Services\ImageUploadService;
use App\Services\SiteContentService;
use Database\Seeders\ShopPermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

describe('admin access', function () {
    it('sends guests to the admin login', function () {
        $this->get(route('super_admin.settings.index'))->assertRedirect(route('admin-login'));
    });

    it('lets an admin with the permission open a screen and shares their permissions', function () {
        actingAsAdmin(['manage setting']);

        $this->get(route('super_admin.settings.index'))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('SuperAdmin/Setting/Index')
                ->where('auth.can.manage setting', true)
            );
    });

    it('forbids an admin without the permission', function () {
        actingAsAdmin([]);

        $this->get(route('super_admin.settings.index'))->assertForbidden();
    });

    it('flashes the success message the layout turns into a toast', function () {
        actingAsAdmin(['manage setting']);

        $this->post(route('super_admin.settings.update', 'social'), ['facebook' => 'https://facebook.com/icytales'])
            ->assertRedirect(route('super_admin.settings.index', ['tab' => 'social']))
            ->assertSessionHas('success', 'Social links settings saved.');
    });
});

it('seeds the storefront permissions idempotently for the super admin', function () {
    $this->seed(ShopPermissionSeeder::class);
    $this->seed(ShopPermissionSeeder::class);

    $names = array_keys(ShopPermissionSeeder::PERMISSIONS);

    expect(Permission::where('guard_name', 'admin')->whereIn('name', $names)->count())->toBe(count($names))
        ->and(Role::findByName('super admin', 'admin')->hasAllPermissions($names))->toBeTrue();
});

describe('site content', function () {
    it('returns the defaults until the admin saves a value', function () {
        $content = app(SiteContentService::class);

        expect($content->get('general', 'shop_name'))->toBe('IcyTales');

        $content->save('general', ['shop_name' => 'Gelato Lab', 'unknown' => 'ignored']);

        expect($content->get('general', 'shop_name'))->toBe('Gelato Lab')
            ->and(Setting::where('type', 'content')->where('key', 'unknown')->exists())->toBeFalse();
    });

    it('keeps arrays and numeric-looking strings intact', function () {
        config()->set('site_content.groups.demo', ['fields' => [
            'items' => ['type' => 'repeater', 'default' => []],
            'code' => ['type' => 'text', 'default' => ''],
        ]]);
        $content = app(SiteContentService::class);

        $content->save('demo', ['items' => [['label' => 'A']], 'code' => '0042']);

        expect($content->group('demo'))->toBe(['items' => [['label' => 'A']], 'code' => '0042']);
    });

    it('clears the cached group when a content setting changes', function () {
        $content = app(SiteContentService::class);
        $content->get('general', 'shop_name'); // warm the cache

        Setting::create([
            'type' => SiteContentService::TYPE, 'group' => 'general',
            'key' => 'shop_name', 'value' => json_encode('Fresh Name'),
        ]);

        expect(Cache::has(SiteContentService::cacheKey('general')))->toBeFalse()
            ->and($content->get('general', 'shop_name'))->toBe('Fresh Name');
    });

    it('shares the global groups with every page', function () {
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
            ->where('site.general.shop_name', 'IcyTales')
        );
    });
});

describe('image uploads', function () {
    beforeEach(fn () => Storage::fake('public'));

    it('stores uploads on the public disk and returns a public path', function () {
        $path = app(ImageUploadService::class)->store(UploadedFile::fake()->image('cone.jpg'), 'products');

        expect($path)->toStartWith('/storage/products/');
        Storage::disk('public')->assertExists(str($path)->after('/storage/')->toString());
    });

    it('deletes the replaced upload but never design assets', function () {
        $uploads = app(ImageUploadService::class);
        $old = $uploads->store(UploadedFile::fake()->image('old.jpg'), 'products');

        $new = $uploads->replace($old, UploadedFile::fake()->image('new.jpg'), 'products');

        Storage::disk('public')->assertMissing(str($old)->after('/storage/')->toString());
        expect($uploads->replace('/assets/frontend/common/product-1.png', null, 'products'))
            ->toBe('/assets/frontend/common/product-1.png')
            ->and($new)->not->toBe($old);
    });
});

describe('manual ordering', function () {
    it('appends new records and moves them up and down', function () {
        $a = Category::create(['name' => 'A', 'slug' => 'a']);
        $b = Category::create(['name' => 'B', 'slug' => 'b']);
        $c = Category::create(['name' => 'C', 'slug' => 'c']);

        expect([$a->sort_order, $b->sort_order, $c->sort_order])->toBe([1, 2, 3]);

        expect($c->moveUp())->toBeTrue()
            ->and(Category::ordered()->pluck('slug')->all())->toBe(['a', 'c', 'b'])
            ->and($a->moveUp())->toBeFalse()
            ->and($b->fresh()->moveDown())->toBeFalse();
    });

    it('repairs duplicate positions when moving', function () {
        $a = Category::create(['name' => 'A', 'slug' => 'a', 'sort_order' => 0]);
        Category::create(['name' => 'B', 'slug' => 'b', 'sort_order' => 0]);

        $a->moveDown();

        expect(Category::ordered()->pluck('slug')->all())->toBe(['b', 'a'])
            ->and(Category::ordered()->pluck('sort_order')->all())->toBe([1, 2]);
    });
});
