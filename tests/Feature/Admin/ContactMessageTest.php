<?php

use App\Models\ContactMessage;
use Inertia\Testing\AssertableInertia as Assert;

function makeMessage(array $attributes = []): ContactMessage
{
    return ContactMessage::create([
        'first_name' => 'Sam',
        'last_name' => 'Scoop',
        'email' => 'sam@example.test',
        'message' => 'Do you deliver to Richmond?',
        ...$attributes,
    ]);
}

it('forbids admins without the customers permission', function () {
    actingAsAdmin(['manage orders']);
    $message = makeMessage();

    $this->get(route('super_admin.messages.index'))->assertForbidden();
    $this->get(route('super_admin.messages.show', $message))->assertForbidden();
    $this->delete(route('super_admin.messages.destroy', $message))->assertForbidden();
    expect($message->fresh()->read_at)->toBeNull();
});

it('lists messages with unread ones flagged and counted', function () {
    actingAsAdmin(['manage customers']);
    makeMessage(['message' => 'Old and read'])->markAsRead();
    makeMessage(['first_name' => 'Kim', 'message' => str_repeat('Long message ', 20)]);

    $this->get(route('super_admin.messages.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Message/Index')
            ->where('unreadCount', 1)
            ->where('messages.data.0.sender', 'Kim Scoop')
            ->where('messages.data.0.unread', true)
            ->where('messages.data.0.excerpt', fn (string $excerpt) => mb_strlen($excerpt) <= 93)
            ->where('messages.data.1.unread', false));

    $this->get(route('super_admin.messages.index', ['state' => 'unread']))
        ->assertInertia(fn (Assert $page) => $page->has('messages.data', 1)->where('messages.data.0.sender', 'Kim Scoop'));
    $this->get(route('super_admin.messages.index', ['state' => 'read', 'search' => 'old and']))
        ->assertInertia(fn (Assert $page) => $page->has('messages.data', 1));
});

it('marks a message read when opened, and unread on request', function () {
    actingAsAdmin(['manage customers']);
    $message = makeMessage(['phone' => '0400 111 222']);

    $this->get(route('super_admin.messages.show', $message))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('SuperAdmin/Message/Show')
            ->where('message.phone', '0400 111 222')
            ->where('message.read_at', fn ($value) => $value !== null));
    expect($message->fresh()->read_at)->not->toBeNull();

    $this->patch(route('super_admin.messages.unread', $message))
        ->assertRedirect(route('super_admin.messages.index'))
        ->assertSessionHas('success');
    expect($message->fresh()->read_at)->toBeNull();
});

it('shares the unread count for the sidebar badge only with allowed admins', function () {
    makeMessage();
    makeMessage();

    actingAsAdmin(['manage customers']);
    $this->get(route('super_admin.dashboard'))
        ->assertInertia(fn (Assert $page) => $page->where('admin_counts.unread_messages', 2));

    actingAsAdmin(['manage orders']);
    $this->get(route('super_admin.dashboard'))
        ->assertInertia(fn (Assert $page) => $page->where('admin_counts', null));
});

it('deletes a message', function () {
    actingAsAdmin(['manage customers']);
    $message = makeMessage();

    $this->delete(route('super_admin.messages.destroy', $message))
        ->assertRedirect(route('super_admin.messages.index'))
        ->assertSessionHas('success');

    expect(ContactMessage::count())->toBe(0);
});
