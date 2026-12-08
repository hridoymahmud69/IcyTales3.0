<?php

use App\Models\NewsletterSubscriber;
use Inertia\Testing\AssertableInertia as Assert;

it('shows a confirmation screen without unsubscribing on open', function () {
    $subscriber = NewsletterSubscriber::create(['email' => 'fan@example.com']);

    $this->get($subscriber->unsubscribeUrl())
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Frontend/NewsletterUnsubscribePage')
            ->where('email', 'fan@example.com')
            ->where('action', $subscriber->unsubscribeUrl())
        );

    expect(NewsletterSubscriber::count())->toBe(1);
});

it('unsubscribes after confirming with the signed link', function () {
    $subscriber = NewsletterSubscriber::create(['email' => 'fan@example.com']);

    $this->post($subscriber->unsubscribeUrl())
        ->assertRedirect(route('home'))
        ->assertSessionHas('success');

    expect(NewsletterSubscriber::count())->toBe(0);
});

it('tells already-removed subscribers they are unsubscribed', function () {
    $subscriber = NewsletterSubscriber::create(['email' => 'fan@example.com']);
    $url = $subscriber->unsubscribeUrl();
    $subscriber->delete();

    $this->get($url)
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('email', null)
            ->where('action', null)
        );
});

it('rejects unsigned or tampered unsubscribe links', function () {
    $subscriber = NewsletterSubscriber::create(['email' => 'fan@example.com']);
    $other = NewsletterSubscriber::create(['email' => 'other@example.com']);

    $this->get("/newsletter/unsubscribe/{$subscriber->id}")->assertForbidden();
    $this->post(str_replace("/{$subscriber->id}?", "/{$other->id}?", $subscriber->unsubscribeUrl()))
        ->assertForbidden();

    expect(NewsletterSubscriber::count())->toBe(2);
});
