<?php

use Inertia\Testing\AssertableInertia as Assert;

it('renders the storefront 404 page for unknown urls', function () {
    $this->get('/no-such-page')
        ->assertNotFound()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Frontend/NotFoundPage')
            ->has('ziggy')
            ->where('cart_count', 0)
        );
});

it('renders the storefront 404 page for missing products', function () {
    $this->get('/shop/not-a-real-flavour')
        ->assertNotFound()
        ->assertInertia(fn (Assert $page) => $page->component('Frontend/NotFoundPage'));
});

it('keeps the default 404 for admin and json requests', function () {
    $admin = $this->get('/admin/no-such-page')->assertNotFound();
    expect($admin->headers->get('X-Inertia'))->toBeNull()
        ->and($admin->getContent())->not->toContain('Frontend/NotFoundPage');

    $json = $this->getJson('/no-such-page')->assertNotFound();
    expect($json->headers->get('Content-Type'))->toContain('application/json');
});
