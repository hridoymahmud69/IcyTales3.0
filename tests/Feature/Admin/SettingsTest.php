<?php

use App\Models\Coupon;
use App\Models\Product;
use App\Notifications\NewsletterWelcome;
use App\Services\SiteContentService;
use Database\Seeders\CouponSeeder;
use Database\Seeders\ShopSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

describe('admin screen', function () {
    it('forbids admins without the settings permission', function () {
        actingAsAdmin(['manage orders']);

        $this->get(route('super_admin.settings.index'))->assertForbidden();
        $this->post(route('super_admin.settings.update', 'general'), ['shop_name' => 'Nope'])->assertForbidden();

        expect(app(SiteContentService::class)->get('general', 'shop_name'))->toBe('IcyTales');
    });

    it('renders one tab per group with values, field definitions and the coupons to pick from', function () {
        actingAsAdmin(['manage setting']);
        $this->seed(CouponSeeder::class);

        $this->get(route('super_admin.settings.index', ['tab' => 'store']))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('SuperAdmin/Setting/Index')
                ->where('tab', 'store')
                ->has('groups', 5)
                ->where('groups.general.values.shop_name', 'IcyTales')
                ->where('groups.contact.values.phones.0.number', '+61 3 8376 6284')
                ->where('groups.store.values.shipping_flat', fn ($value) => (float) $value === (float) config('shop.shipping_flat'))
                ->where('groups.store.fields.promo_coupon.type', 'coupon')
                ->missing('groups.general.fields.shop_name.rules')
                ->where('coupons', fn ($coupons) => collect($coupons)->pluck('code')->contains('VEGAN20')));

        $this->get(route('super_admin.settings.index', ['tab' => 'bogus']))
            ->assertInertia(fn (Assert $page) => $page->where('tab', 'general'));
    });

    it('refuses groups that are not settings tabs', function () {
        actingAsAdmin(['manage setting']);

        $this->post('/admin/settings/demo', [])->assertClientError();
    });
});

describe('saving', function () {
    beforeEach(fn () => actingAsAdmin(['manage setting']));

    it('saves the general tab and shares it with every page', function () {
        $this->post(route('super_admin.settings.update', 'general'), [
            'shop_name' => 'Gelato Lab',
            'copyright' => '© :year Gelato Lab',
        ])->assertRedirect(route('super_admin.settings.index', ['tab' => 'general']))
            ->assertSessionHas('success', 'General settings saved.');

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
            ->where('site.general.shop_name', 'Gelato Lab')
            ->where('site.general.copyright', '© :year Gelato Lab'));
    });

    it('requires a shop name', function () {
        $this->post(route('super_admin.settings.update', 'general'), ['shop_name' => ''])
            ->assertSessionHasErrors('shop_name');
    });

    it('saves contact repeaters, dropping empty rows and validating each row', function () {
        $this->post(route('super_admin.settings.update', 'contact'), [
            'address' => '1 Cone St, Sydney',
            'phones' => [['number' => '+61 2 9000 0000'], ['number' => '']],
            'phone_note' => '',
            'emails' => [['address' => 'not-an-email']],
            'opening_hours' => '',
            'map_query' => '',
        ])->assertSessionHasErrors('emails.0.address');

        $this->post(route('super_admin.settings.update', 'contact'), [
            'address' => '1 Cone St, Sydney',
            'phones' => [['number' => '+61 2 9000 0000'], ['number' => '']],
            'phone_note' => '',
            'emails' => [['address' => 'hi@gelato.test']],
            'opening_hours' => "Mon–Fri 9–5\nSat 10–2",
            'map_query' => '',
        ])->assertSessionHasNoErrors();

        expect(app(SiteContentService::class)->group('contact'))
            ->phones->toBe([['number' => '+61 2 9000 0000']])
            ->emails->toBe([['address' => 'hi@gelato.test']])
            ->opening_hours->toBe("Mon–Fri 9–5\nSat 10–2")
            ->map_query->toBeNull();
    });

    it('accepts only http(s) social links and keeps empty ones empty', function (string $url, bool $valid) {
        $response = $this->post(route('super_admin.settings.update', 'social'), ['facebook' => $url]);

        $valid ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrors('facebook');
    })->with([
        'https' => ['https://facebook.com/icytales', true],
        'empty' => ['', true],
        'javascript' => ['javascript:alert(1)', false],
        'ftp' => ['ftp://files.example.com', false],
        'not a url' => ['facebook', false],
    ]);

    it('uploads, replaces and removes a logo', function () {
        Storage::fake('public');

        $this->post(route('super_admin.settings.update', 'general'), [
            'shop_name' => 'IcyTales',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 70),
        ])->assertSessionHasNoErrors();
        $first = app(SiteContentService::class)->get('general', 'logo');
        expect($first)->toStartWith('/storage/settings/');
        Storage::disk('public')->assertExists(str($first)->after('/storage/'));

        $this->post(route('super_admin.settings.update', 'general'), [
            'shop_name' => 'IcyTales',
            'logo' => UploadedFile::fake()->image('logo2.png', 200, 70),
        ]);
        $second = app(SiteContentService::class)->get('general', 'logo');
        expect($second)->not->toBe($first);
        Storage::disk('public')->assertMissing(str($first)->after('/storage/'));

        // Saving without a file keeps the logo; the remove flag clears it.
        $this->post(route('super_admin.settings.update', 'general'), ['shop_name' => 'IcyTales']);
        expect(app(SiteContentService::class)->get('general', 'logo'))->toBe($second);

        $this->post(route('super_admin.settings.update', 'general'), ['shop_name' => 'IcyTales', 'logo_remove' => '1']);
        expect(app(SiteContentService::class)->get('general', 'logo'))->toBeNull();
        Storage::disk('public')->assertMissing(str($second)->after('/storage/'));
    });

    it('refuses non-images and an SVG favicon', function () {
        Storage::fake('public');

        $this->post(route('super_admin.settings.update', 'general'), [
            'shop_name' => 'IcyTales',
            'logo' => UploadedFile::fake()->create('logo.pdf', 10, 'application/pdf'),
            'favicon' => UploadedFile::fake()->create('icon.svg', 1, 'image/svg+xml'),
        ])->assertSessionHasErrors(['logo', 'favicon']);
    });

    it('validates store values and coupon picks', function () {
        $this->seed(CouponSeeder::class);

        $this->post(route('super_admin.settings.update', 'store'), [
            'shipping_flat' => -1,
            'per_page' => 2,
            'default_country' => '',
            'cod_instructions' => '',
            'promo_coupon' => 'NOPE',
        ])->assertSessionHasErrors(['shipping_flat', 'per_page', 'default_country', 'cod_instructions', 'promo_coupon']);
    });
});

describe('storefront', function () {
    it('renders the design defaults while nothing is saved', function () {
        $this->get(route('contact'))->assertInertia(fn (Assert $page) => $page
            ->where('site.general.shop_name', 'IcyTales')
            ->where('site.contact.emails.0.address', 'info@icedelights.com')
            ->where('site.social.facebook', '')
            ->where('site.newsletter_offer', null));
    });

    it('uses the store settings for shipping, page size, checkout and coupons', function () {
        $this->seed(ShopSeeder::class);
        $this->seed(CouponSeeder::class);
        $content = app(SiteContentService::class);
        $content->save('store', [
            'shipping_flat' => 7.5,
            'per_page' => 3,
            'default_country' => 'New Zealand',
            'cod_instructions' => 'Cash only, please.',
            'promo_coupon' => null,
            'offer_coupon' => 'SUMMER50',
            'newsletter_coupon' => 'VEGAN20',
        ]);

        $this->get(route('shop.index'))->assertInertia(fn (Assert $page) => $page->has('products.data', 3));
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
            ->where('promo', null)
            ->where('site.newsletter_offer', '20%'));
        $this->get(route('faq'))->assertInertia(fn (Assert $page) => $page
            ->where('offer.code', 'SUMMER50')
            ->where('offer.badge', '15%'));

        $this->post(route('cart.add'), ['product_id' => Product::first()->id]);
        $this->get(route('checkout.index'))->assertInertia(fn (Assert $page) => $page
            ->where('cart.shipping', 7.5)
            ->where('defaultCountry', 'New Zealand')
            ->where('codInstructions', 'Cash only, please.'));

        Notification::fake();
        $this->post(route('newsletter.subscribe'), ['email' => 'fan@example.com', 'agree' => true])
            ->assertSessionHas('success', "Thanks for subscribing! We've emailed you a 20% welcome code.");
        Notification::assertSentOnDemand(NewsletterWelcome::class, fn (NewsletterWelcome $n) => $n->couponCode === 'VEGAN20');
    });

    it('hides offers whose coupon cannot be used and sends the welcome email without a code', function () {
        $this->seed(CouponSeeder::class);
        Coupon::where('code', 'VEGAN20')->update(['is_active' => false]);
        app(SiteContentService::class)->save('store', ['newsletter_coupon' => null]);

        $this->get(route('faq'))->assertInertia(fn (Assert $page) => $page->where('offer', null));

        Notification::fake();
        $this->post(route('newsletter.subscribe'), ['email' => 'fan@example.com', 'agree' => true])
            ->assertSessionHas('success', "Thanks for subscribing! We've sent you a welcome email.");
        Notification::assertSentOnDemand(NewsletterWelcome::class, fn (NewsletterWelcome $n) => $n->couponCode === null);
    });

    it('lets search engines in only when allowed, and never on admin pages', function () {
        $this->get(route('about'))
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee('<link rel="icon" href="/favicon.ico">', false);

        app(SiteContentService::class)->save('seo', [
            'allow_indexing' => true,
            'meta_description' => 'Scoops & sundaes',
            'og_image' => '/storage/settings/share.jpg',
        ]);

        $this->get(route('about'))
            ->assertSee('<meta name="robots" content="index, follow">', false)
            ->assertSee('<meta name="description" content="Scoops &amp; sundaes">', false)
            ->assertSee('<meta property="og:image" content="'.url('/storage/settings/share.jpg').'">', false);

        $this->get(route('admin-login'))->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    });

    it('sends every email under the shop name', function () {
        config(['mail.default' => 'array', 'mail.from.address' => 'shop@example.test']);
        app(SiteContentService::class)->save('general', ['shop_name' => 'Gelato Lab']);

        Notification::route('mail', 'fan@example.com')->notifyNow(new NewsletterWelcome('https://example.test/unsubscribe'));

        $sent = app('mailer')->getSymfonyTransport()->messages()->first()->getOriginalMessage();
        expect($sent->getFrom()[0]->getName())->toBe('Gelato Lab')
            ->and($sent->getSubject())->toBe('Welcome to Gelato Lab!');
    });
});
