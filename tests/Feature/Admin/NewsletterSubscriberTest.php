<?php

use App\Http\Controllers\SuperAdmin\NewsletterSubscriberController;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Inertia\Testing\AssertableInertia as Assert;

it('forbids admins without the customers permission, including the export', function () {
    actingAsAdmin(['manage orders']);
    $subscriber = NewsletterSubscriber::create(['email' => 'a@example.test']);

    $this->get(route('super_admin.subscribers.index'))->assertForbidden();
    $this->get(route('super_admin.subscribers.show', $subscriber))->assertForbidden();
    $this->get(route('super_admin.subscribers.export'))->assertForbidden();
});

it('lists and searches subscribers', function () {
    actingAsAdmin(['manage customers']);
    NewsletterSubscriber::create(['email' => 'first@example.test']);
    NewsletterSubscriber::create(['email' => 'second@icy.test']);

    $this->get(route('super_admin.subscribers.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Subscriber/Index')
            ->where('total', 2)
            ->where('subscribers.data.0.email', 'second@icy.test'));

    $this->get(route('super_admin.subscribers.index', ['search' => 'first']))
        ->assertInertia(fn (Assert $page) => $page->has('subscribers.data', 1)->where('total', 2));
});

it('shows a subscriber with their orders and messages', function () {
    actingAsAdmin(['manage customers']);
    $subscriber = NewsletterSubscriber::create(['email' => 'ada@example.test']);
    makeOrder(['email' => 'ada@example.test']);
    makeOrder(['email' => 'someone@else.test']);
    ContactMessage::create(['first_name' => 'Ada', 'last_name' => 'L', 'email' => 'ada@example.test', 'message' => "Hello\n\nthere"]);

    $this->get(route('super_admin.subscribers.show', $subscriber))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Subscriber/Show')
            ->where('subscriber.email', 'ada@example.test')
            ->has('orders', 1)
            ->has('messages', 1)
            ->where('messages.0.excerpt', 'Hello there')
            ->where('messages.0.unread', true));
});

it('exports subscribers as csv, honouring the search', function () {
    actingAsAdmin(['manage customers']);
    NewsletterSubscriber::create(['email' => 'first@example.test']);
    NewsletterSubscriber::create(['email' => 'second@icy.test']);

    $response = $this->get(route('super_admin.subscribers.export'));
    $response->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    expect($response->headers->get('content-disposition'))->toContain('subscribers-'.now()->format('Y-m-d').'.csv');

    $rows = array_map('str_getcsv', explode("\n", trim($response->streamedContent())));
    expect($rows[0])->toBe(['email', 'subscribed_at'])
        ->and(array_column(array_slice($rows, 1), 0))->toBe(['first@example.test', 'second@icy.test']);

    $filtered = $this->get(route('super_admin.subscribers.export', ['search' => 'icy']))->streamedContent();
    expect($filtered)->toContain('second@icy.test')->not->toContain('first@example.test');
});

it('neutralises spreadsheet formulas in exported values', function () {
    expect(NewsletterSubscriberController::csvSafe('=HYPERLINK("x")@a.test'))->toBe("'=HYPERLINK(\"x\")@a.test")
        ->and(NewsletterSubscriberController::csvSafe('-1@a.test'))->toBe("'-1@a.test")
        ->and(NewsletterSubscriberController::csvSafe('ok@a.test'))->toBe('ok@a.test');
});

it('deletes a subscriber', function () {
    actingAsAdmin(['manage customers']);
    $subscriber = NewsletterSubscriber::create(['email' => 'bye@example.test']);

    $this->delete(route('super_admin.subscribers.destroy', $subscriber))
        ->assertRedirect(route('super_admin.subscribers.index'))
        ->assertSessionHas('success');

    expect(NewsletterSubscriber::count())->toBe(0);
});
