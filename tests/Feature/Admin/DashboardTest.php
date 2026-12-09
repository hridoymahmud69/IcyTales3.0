<?php

use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use Inertia\Testing\AssertableInertia as Assert;

it('shows sales and customer figures to admins with both permissions', function () {
    actingAsAdmin(['manage orders', 'manage customers']);

    makeOrder(['total' => 20]);
    makeOrder(['total' => 15, 'status' => 'completed']);
    makeOrder(['total' => 99, 'status' => 'cancelled']);
    $lastMonth = makeOrder(['total' => 50, 'status' => 'completed']);
    $lastMonth->forceFill(['created_at' => now()->subMonthNoOverflow()->startOfMonth()])->save();

    ContactMessage::create(['first_name' => 'A', 'last_name' => 'B', 'email' => 'a@b.test', 'message' => 'Hi']);
    NewsletterSubscriber::create(['email' => 'new@example.test']);
    NewsletterSubscriber::create(['email' => 'old@example.test'])
        ->forceFill(['created_at' => now()->subMonthNoOverflow()->startOfMonth()])->save();

    $this->get(route('super_admin.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Dashboard')
            ->where('sales.orders_today', 3)
            ->where('sales.orders_month', 3)
            ->where('sales.revenue_month', 35)
            ->where('sales.pending', 1)
            ->has('sales.latest', 4)
            ->where('customers.unread_messages', 1)
            ->where('customers.subscribers', 2)
            ->where('customers.subscribers_month', 1));
});

it('hides figures the admin may not see', function () {
    actingAsAdmin(['manage customers']);

    $this->get(route('super_admin.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('sales', null)
            ->where('customers.subscribers', 0));

    actingAsAdmin([]);

    $this->get(route('super_admin.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('sales', null)->where('customers', null));
});
