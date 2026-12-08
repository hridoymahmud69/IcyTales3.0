<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\NewsletterSubscribeRequest;
use App\Models\NewsletterSubscriber;
use App\Notifications\NewsletterWelcome;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;

class NewsletterController extends Controller
{
    public function store(NewsletterSubscribeRequest $request): RedirectResponse
    {
        $subscriber = NewsletterSubscriber::firstOrCreate(['email' => $request->validated('email')]);

        if (! $subscriber->wasRecentlyCreated) {
            return back()->with('success', "You're already subscribed. Thanks for being part of IcyTales!");
        }

        // Queued: the visitor never waits on the mail server.
        Notification::route('mail', $subscriber->email)
            ->notify(new NewsletterWelcome(config('shop.newsletter_coupon')));

        return back()->with('success', "Thanks for subscribing! We've emailed you a 10% welcome code.");
    }
}
