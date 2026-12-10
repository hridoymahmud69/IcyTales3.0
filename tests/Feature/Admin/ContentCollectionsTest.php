<?php

use App\Models\Faq;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Database\Seeders\ContentSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

function makeTestimonial(array $attributes = []): Testimonial
{
    return Testimonial::create([
        'name' => 'Ada',
        'role' => 'Happy Customer',
        'quote' => 'Best gelato in town.',
        'rating' => 5,
        ...$attributes,
    ]);
}

describe('permissions', function () {
    it('forbids admins without the content permission', function (string $index) {
        actingAsAdmin(['manage catalogue']);

        $this->get(route($index))->assertForbidden();
    })->with(['super_admin.testimonials.index', 'super_admin.team.index', 'super_admin.faqs.index']);

    it('sends guests to the admin login', function () {
        $this->get(route('super_admin.faqs.index'))->assertRedirect(route('admin-login'));
    });
});

describe('testimonials', function () {
    beforeEach(fn () => actingAsAdmin(['manage content']));

    it('lists, searches and renders the create, show and edit pages', function () {
        $first = makeTestimonial();
        makeTestimonial(['name' => 'Grace', 'quote' => 'Lovely sundaes']);

        $this->get(route('super_admin.testimonials.index'))->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('SuperAdmin/Testimonial/Index')
                ->has('testimonials.data', 2)
                ->where('testimonials.data.0.name', 'Ada')
                ->where('reorderable', true));
        $this->get(route('super_admin.testimonials.index', ['search' => 'sundae']))
            ->assertInertia(fn (Assert $page) => $page->has('testimonials.data', 1)->where('reorderable', false));

        $this->get(route('super_admin.testimonials.create'))->assertInertia(fn (Assert $page) => $page->component('SuperAdmin/Testimonial/Create'));
        $this->get(route('super_admin.testimonials.show', $first))->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Testimonial/Show')->where('testimonial.quote', 'Best gelato in town.'));
        $this->get(route('super_admin.testimonials.edit', $first))->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Testimonial/Edit')->where('testimonial.rating', 5));
    });

    it('creates, updates (with a photo) and deletes a testimonial', function () {
        Storage::fake('public');

        $this->post(route('super_admin.testimonials.store'), [
            'name' => 'Sam', 'role' => 'Regular', 'quote' => 'Great cones', 'rating' => 4,
            'show_on_home' => '1', 'show_on_reviews' => '0', 'is_active' => '1',
            'avatar' => UploadedFile::fake()->image('sam.jpg', 100, 100),
        ])->assertSessionHasNoErrors();

        $testimonial = Testimonial::firstWhere('name', 'Sam');
        expect($testimonial)->rating->toBe(4)->show_on_home->toBeTrue()->show_on_reviews->toBeFalse()
            ->and($testimonial->avatar)->toStartWith('/storage/testimonials/');
        $avatar = $testimonial->avatar;

        $this->post(route('super_admin.testimonials.update', $testimonial), [
            '_method' => 'put', 'name' => 'Sam S', 'quote' => 'Great cones!', 'rating' => 5,
            'is_active' => '0', 'remove_avatar' => '1',
        ])->assertRedirect(route('super_admin.testimonials.show', $testimonial));

        expect($testimonial->fresh())->name->toBe('Sam S')->is_active->toBeFalse()->avatar->toBeNull();
        Storage::disk('public')->assertMissing(str($avatar)->after('/storage/'));

        $this->delete(route('super_admin.testimonials.destroy', $testimonial))
            ->assertRedirect(route('super_admin.testimonials.index'));
        expect(Testimonial::count())->toBe(0);
    });

    it('validates testimonials', function (array $overrides, string $field) {
        $this->post(route('super_admin.testimonials.store'), [
            'name' => 'Sam', 'quote' => 'Great', 'rating' => 5, ...$overrides,
        ])->assertSessionHasErrors($field);
    })->with([
        'no name' => [['name' => ''], 'name'],
        'no quote' => [['quote' => ''], 'quote'],
        'rating too high' => [['rating' => 6], 'rating'],
        'rating zero' => [['rating' => 0], 'rating'],
        'avatar not an image' => [['avatar' => UploadedFile::fake()->create('x.pdf', 5, 'application/pdf')], 'avatar'],
    ]);

    it('moves testimonials up and down', function () {
        $a = makeTestimonial(['name' => 'A']);
        $b = makeTestimonial(['name' => 'B']);

        $this->post(route('super_admin.testimonials.reorder', $b), ['direction' => 'up']);

        expect(Testimonial::ordered()->pluck('name')->all())->toBe(['B', 'A']);
    });
});

describe('team', function () {
    beforeEach(fn () => actingAsAdmin(['manage content']));

    it('creates a member with social links and refuses unsafe links', function () {
        $this->post(route('super_admin.team.store'), [
            'name' => 'Lee', 'role' => 'Scooper', 'is_active' => '1',
            'socials' => ['facebook' => 'javascript:alert(1)', 'instagram' => '', 'youtube' => ''],
        ])->assertSessionHasErrors('socials.facebook');

        $this->post(route('super_admin.team.store'), [
            'name' => 'Lee', 'role' => 'Scooper', 'is_active' => '1',
            'socials' => ['facebook' => 'https://facebook.com/lee', 'instagram' => '', 'youtube' => ''],
        ])->assertSessionHasNoErrors();

        $member = TeamMember::firstWhere('name', 'Lee');
        expect($member->socials)->toEqual(['facebook' => 'https://facebook.com/lee', 'instagram' => null, 'youtube' => null])
            ->and($member->toCard()['socials'])->toBe(['facebook' => 'https://facebook.com/lee']);

        $this->get(route('super_admin.team.show', $member))->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/TeamMember/Show')->where('member.name', 'Lee'));
        $this->get(route('super_admin.team.edit', $member))->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/TeamMember/Edit'));
    });

    it('updates, reorders and removes members', function () {
        $a = TeamMember::create(['name' => 'A', 'role' => 'x']);
        $b = TeamMember::create(['name' => 'B', 'role' => 'y']);

        $this->post(route('super_admin.team.update', $a), ['_method' => 'put', 'name' => 'A2', 'role' => 'z', 'is_active' => '0'])
            ->assertRedirect(route('super_admin.team.show', $a));
        expect($a->fresh())->name->toBe('A2')->is_active->toBeFalse();

        $this->post(route('super_admin.team.reorder', $a), ['direction' => 'down']);
        expect(TeamMember::ordered()->pluck('name')->all())->toBe(['B', 'A2']);

        $this->delete(route('super_admin.team.destroy', $b))->assertRedirect(route('super_admin.team.index'));
        expect(TeamMember::pluck('name')->all())->toBe(['A2']);
        $this->get(route('super_admin.team.index'))->assertInertia(fn (Assert $page) => $page->has('members.data', 1));
    });
});

describe('faqs', function () {
    beforeEach(fn () => actingAsAdmin(['manage content']));

    it('creates, shows, updates, reorders and deletes questions', function () {
        $this->post(route('super_admin.faqs.store'), ['question' => 'Open late?', 'answer' => "Yes\nuntil 10", 'is_active' => '1'])
            ->assertSessionHasNoErrors();
        $faq = Faq::firstWhere('question', 'Open late?');

        $this->get(route('super_admin.faqs.show', $faq))->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Faq/Show')->where('faq.answer', "Yes\nuntil 10"));

        $this->put(route('super_admin.faqs.update', $faq), ['question' => 'Open late at night?', 'answer' => 'Yes', 'is_active' => false])
            ->assertRedirect(route('super_admin.faqs.show', $faq));
        expect($faq->fresh())->question->toBe('Open late at night?')->is_active->toBeFalse();

        $second = Faq::create(['question' => 'Parking?', 'answer' => 'Street parking.']);
        $this->post(route('super_admin.faqs.reorder', $second), ['direction' => 'up']);
        expect(Faq::ordered()->pluck('question')->first())->toBe('Parking?');

        $this->delete(route('super_admin.faqs.destroy', $faq))->assertRedirect(route('super_admin.faqs.index'));
        expect(Faq::count())->toBe(1);
    });

    it('requires a question and an answer', function () {
        $this->post(route('super_admin.faqs.store'), ['question' => '', 'answer' => ''])
            ->assertSessionHasErrors(['question', 'answer']);
    });
});

describe('storefront', function () {
    beforeEach(fn () => $this->seed(ContentSeeder::class));

    it('shows active home testimonials on the home page and review ones on the Reviews page', function () {
        Testimonial::where('name', 'Emma Collins')->where('show_on_home', true)->update(['is_active' => false]);

        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
            ->has('testimonials', 2)
            ->where('testimonials.0.name', 'Sophia Turner')
            ->where('testimonials.0.rating', 5)
            ->missing('testimonials.0.show_on_home'));

        $this->get(route('reviews'))->assertInertia(fn (Assert $page) => $page
            ->has('reviews', 6)
            ->where('reviews.0.name', 'Kevin Andrew')
            ->where('reviews.0.avatar', '/assets/frontend/review/client-1.jpg'));
    });

    it('shows active team members on the About and Team pages', function () {
        TeamMember::where('name', 'Lauren Trout')->update(['is_active' => false]);

        foreach (['about', 'team'] as $route) {
            $this->get(route($route))->assertInertia(fn (Assert $page) => $page
                ->has('team', 5)
                ->where('team.0.name', 'Marvin Joner')
                ->where('team.0.image', '/assets/frontend/team/member-1.jpg')
                ->where('team.0.socials', []));
        }
    });

    it('shows active FAQs in order', function () {
        Faq::where('question', 'like', 'Do you have gluten-free%')->update(['is_active' => false]);

        $this->get(route('faq'))->assertInertia(fn (Assert $page) => $page
            ->has('faqs', 5)
            ->where('faqs.0.question', 'Do you offer dairy-free or vegan options?'));
    });

    it('seeds idempotently without undoing admin edits', function () {
        Faq::first()->update(['answer' => 'Edited by the admin.']);

        $this->seed(ContentSeeder::class);

        expect(Testimonial::count())->toBe(9)
            ->and(TeamMember::count())->toBe(6)
            ->and(Faq::count())->toBe(6)
            ->and(Faq::ordered()->first()->answer)->toBe('Edited by the admin.');
    });
});
