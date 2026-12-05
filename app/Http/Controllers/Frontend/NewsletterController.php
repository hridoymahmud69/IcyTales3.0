<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\NewsletterSubscribeRequest;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;

class NewsletterController extends Controller
{
    public function store(NewsletterSubscribeRequest $request): RedirectResponse
    {
        NewsletterSubscriber::firstOrCreate(['email' => $request->validated('email')]);

        return back()->with('success', 'Thanks for subscribing! Check your inbox for 10% off.');
    }
}
