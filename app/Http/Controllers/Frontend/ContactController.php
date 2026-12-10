<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\ContactMessageRequest;
use App\Models\ContactMessage;
use App\Notifications\NewContactMessage;
use App\Support\AdminRecipients;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

class ContactController extends Controller
{
    public function show(): Response
    {
        return Inertia::render('Frontend/ContactPage', ['content' => Site::page('contact')]);
    }

    public function store(ContactMessageRequest $request): RedirectResponse
    {
        $message = ContactMessage::create($request->validated());

        Notification::send(AdminRecipients::withPermission('manage customers'), new NewContactMessage($message));

        return back()->with('success', 'Thanks for reaching out! We will get back to you shortly.');
    }
}
