<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\NewsletterSubscribeRequest;
use App\Models\NewsletterSubscriber;
use App\Notifications\NewsletterWelcome;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

class NewsletterController extends Controller
{
    public function store(NewsletterSubscribeRequest $request): RedirectResponse
    {
        $subscriber = NewsletterSubscriber::firstOrCreate(['email' => $request->validated('email')]);

        if (! $subscriber->wasRecentlyCreated) {
            return back()->with('success', "You're already subscribed. Thanks for being part of IcyTales!");
        }

        // Queued: the visitor never waits on the mail server.
        Notification::route('mail', $subscriber->email)->notify(new NewsletterWelcome(
            config('shop.newsletter_coupon'),
            $subscriber->unsubscribeUrl(),
        ));

        return back()->with('success', "Thanks for subscribing! We've emailed you a 10% welcome code.");
    }

    /**
     * Confirmation screen behind the signed link in every newsletter email. Opening the
     * link never unsubscribes on its own: mail scanners prefetch links.
     */
    public function confirmUnsubscribe(Request $request, int $subscriber): Response
    {
        $record = NewsletterSubscriber::find($subscriber);

        return Inertia::render('Frontend/NewsletterUnsubscribePage', [
            'email' => $record?->email,
            // The signed URL itself, so the confirm POST carries the same signature.
            'action' => $record ? $request->fullUrl() : null,
        ]);
    }

    public function unsubscribe(int $subscriber): RedirectResponse
    {
        NewsletterSubscriber::whereKey($subscriber)->delete();

        return to_route('home')->with('success', 'You have been unsubscribed. We are sorry to see you go!');
    }
}
