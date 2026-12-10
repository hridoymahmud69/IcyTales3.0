<?php

use App\Http\Controllers\SuperAdmin\PageContentController;
use App\Services\SiteContentService;
use App\Support\Site;
use Database\Seeders\ContentSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function pageDefault(string $group, string $key): mixed
{
    return config("site_content.groups.{$group}.fields.{$key}.default");
}

/**
 * Every field of a group with its current value, as the admin form submits it.
 *
 * @return array<string, mixed>
 */
function pageForm(string $group, array $overrides = []): array
{
    $values = collect(app(SiteContentService::class)->group($group))
        ->reject(fn ($value, string $key) => config("site_content.groups.{$group}.fields.{$key}.type") === 'image')
        ->all();

    return [...$values, ...$overrides];
}

describe('admin pages screen', function () {
    it('is only for admins who manage content', function () {
        $this->get(route('super_admin.pages.index'))->assertRedirect(route('admin-login'));

        actingAsAdmin(['manage setting']);
        $this->get(route('super_admin.pages.index'))->assertForbidden();
        $this->post(route('super_admin.pages.update', 'page_home'), pageForm('page_home'))->assertForbidden();
    });

    it('lists every page and opens the one picked', function () {
        actingAsAdmin(['manage content']);

        $this->get(route('super_admin.pages.index'))->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('SuperAdmin/Page/Index')
                ->has('pages', count(PageContentController::GROUPS))
                ->where('current', 'page_home')
                ->where('group.label', 'Home')
                ->where('group.values.hero_heading', "Discover *Sweet*\nDelights!")
                ->missing('group.fields.hero_heading.default')
                ->missing('group.fields.hero_heading.rules')
                ->where('viewUrl', route('home')));

        $this->get(route('super_admin.pages.index', ['page' => 'block_newsletter']))
            ->assertInertia(fn (Assert $page) => $page
                ->where('current', 'block_newsletter')
                ->where('pages.12.shared', true)
                ->where('viewUrl', null));

        // Unknown pages fall back to the first one; settings groups are not editable here.
        $this->get(route('super_admin.pages.index', ['page' => 'seo']))
            ->assertInertia(fn (Assert $page) => $page->where('current', 'page_home'));
        $this->post(route('super_admin.pages.update', 'seo'), ['meta_description' => 'x'])->assertClientError();
    });

    it('saves a page and the storefront shows it', function () {
        actingAsAdmin(['manage content']);

        $this->post(route('super_admin.pages.update', 'page_home'), pageForm('page_home', [
            'hero_heading' => "Fresh *Gelato*\nDaily",
            'hero_button' => 'Shop now',
        ]))->assertRedirect(route('super_admin.pages.index', ['page' => 'page_home']))
            ->assertSessionHas('success', 'Home saved.');

        expect(Site::page('home'))
            ->hero_heading->toBe("Fresh *Gelato*\nDaily")
            ->hero_button->toBe('Shop now')
            ->hero_text->toBe(pageDefault('page_home', 'hero_text'));

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
            ->where('content.hero_heading', "Fresh *Gelato*\nDaily")
            ->where('content.hero_button', 'Shop now'));
    });

    it('validates required text and repeater rows', function () {
        actingAsAdmin(['manage content']);

        $this->post(route('super_admin.pages.update', 'page_contact'), pageForm('page_contact', ['heading' => '']))
            ->assertSessionHasErrors('heading');

        $this->post(route('super_admin.pages.update', 'page_about'), pageForm('page_about', [
            'stats' => [['value' => 'lots', 'suffix' => '+', 'label' => 'Awards']],
        ]))->assertSessionHasErrors('stats.0.value');

        $this->post(route('super_admin.pages.update', 'page_about'), pageForm('page_about', [
            'stats' => array_fill(0, 5, ['value' => 1, 'suffix' => '+', 'label' => 'x']),
        ]))->assertSessionHasErrors('stats');
    });

    it('stores statistics as numbers and drops empty rows', function () {
        actingAsAdmin(['manage content']);

        $this->post(route('super_admin.pages.update', 'page_about'), pageForm('page_about', [
            'stats' => [
                ['value' => '12', 'suffix' => '+', 'label' => 'Shops'],
                ['value' => '', 'suffix' => '', 'label' => ''],
            ],
        ]))->assertSessionHasNoErrors();

        expect(Site::page('about')['stats'])->toBe([['value' => 12, 'suffix' => '+', 'label' => 'Shops']]);
    });

    it('uploads and removes the commitments picture, falling back to the original', function () {
        Storage::fake('public');
        actingAsAdmin(['manage content']);

        expect(Site::page('offers')['commitments_image'])->toBe('/assets/frontend/offers/commitment-image.png');

        $this->post(route('super_admin.pages.update', 'page_offers'), pageForm('page_offers', [
            'commitments_image' => UploadedFile::fake()->image('cone.png', 400, 400),
        ]))->assertSessionHasNoErrors();

        $path = Site::page('offers')['commitments_image'];
        expect($path)->toStartWith('/storage/pages/');
        Storage::disk('public')->assertExists(str($path)->after('/storage/'));

        $this->post(route('super_admin.pages.update', 'page_offers'), pageForm('page_offers', ['commitments_image_remove' => '1']))
            ->assertSessionHasNoErrors();

        expect(Site::page('offers')['commitments_image'])->toBeNull();
        Storage::disk('public')->assertMissing(str($path)->after('/storage/'));
    });

    it('edits shared sections, sent to every page', function () {
        actingAsAdmin(['manage content']);

        $this->post(route('super_admin.pages.update', 'block_newsletter'), pageForm('block_newsletter', ['heading' => 'Join *us*']))
            ->assertSessionHasNoErrors();

        $this->get(route('faq'))->assertInertia(fn (Assert $page) => $page
            ->where('site.block_newsletter.heading', 'Join *us*')
            ->where('site.block_promo.button', 'Get This Deal'));
    });
});

describe('storefront pages', function () {
    beforeEach(fn () => $this->seed(ContentSeeder::class));

    it('sends each page its copy, defaulting to the design text', function (string $route, string $group, string $key) {
        $this->get(route($route))->assertOk()
            ->assertInertia(fn (Assert $page) => $page->where("content.{$key}", pageDefault($group, $key)));
    })->with([
        ['home', 'page_home', 'hero_heading'],
        ['about', 'page_about', 'journey_text'],
        ['team', 'page_team', 'heading'],
        ['reviews', 'page_reviews', 'heading'],
        ['special-offers', 'page_offers', 'empty_text'],
        ['faq', 'page_faq', 'offer_text'],
        ['contact', 'page_contact', 'subtitle'],
        ['privacy', 'page_privacy', 'intro'],
        ['terms', 'page_terms', 'outro'],
        ['coming-soon', 'page_coming_soon', 'text'],
    ]);

    it('sends structured defaults (statistics, commitments, legal sections)', function () {
        $this->get(route('about'))->assertInertia(fn (Assert $page) => $page
            ->has('content.stats', 4)
            ->where('content.stats.0', ['value' => 91, 'suffix' => '+', 'label' => 'Awards Win']));

        $this->get(route('special-offers'))->assertInertia(fn (Assert $page) => $page
            ->has('content.commitments', 4)
            ->where('content.commitments.0.title', 'Free Shipping'));

        $this->get(route('privacy'))->assertInertia(fn (Assert $page) => $page
            ->has('content.sections', 5)
            ->where('content.sections.4.heading', '5. Your Choices:'));
    });

    it('uses the page copy on the 404 and Thank You pages', function () {
        $this->get('/no-such-page')->assertNotFound()
            ->assertInertia(fn (Assert $page) => $page
                ->component('Frontend/NotFoundPage')
                ->where('content.heading', 'Sorry! The Page Not Found ;('));

        $this->withSession(['last_order_number' => 'IT-1001'])->get(route('checkout.thank-you'))
            ->assertInertia(fn (Assert $page) => $page
                ->component('Frontend/ThankYouPage')
                ->where('content.heading', 'Thank You!'));
    });

    it('uses a page meta description, else the site default', function () {
        app(SiteContentService::class)->save('page_about', ['meta_description' => 'Our story & our team.']);

        $this->get(route('about'))->assertSee('<meta name="description" content="Our story &amp; our team.">', false);
        $this->get(route('team'))->assertSee(
            '<meta name="description" content="'.e(config('site_content.groups.seo.fields.meta_description.default')).'">',
            false,
        );
    });

    it('never sends the page copy of other pages', function () {
        $this->get(route('contact'))->assertInertia(fn (Assert $page) => $page
            ->missing('content.hero_heading')
            ->missing('site.page_home'));
    });
});

describe('about page buttons', function () {
    it('link to the Team and Reviews pages by default', function () {
        $this->get(route('about'))->assertInertia(fn (Assert $page) => $page
            ->where('content.journey_link', '/team')
            ->where('content.mission_link', '/reviews')
            ->where('content.journey_button', 'Read More'));
    });

    it('accept site paths and web addresses only', function (string $link, bool $valid) {
        actingAsAdmin(['manage content']);

        $response = $this->post(route('super_admin.pages.update', 'page_about'), pageForm('page_about', ['mission_link' => $link]));

        $valid ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrors('mission_link');
    })->with([
        'site path' => ['/shop', true],
        'web address' => ['https://example.com/story', true],
        'empty hides the button' => ['', true],
        'protocol-relative' => ['//evil.test', false],
        'javascript' => ['javascript:alert(1)', false],
        'bare word' => ['team', false],
    ]);
});
