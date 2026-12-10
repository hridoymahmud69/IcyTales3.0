<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Content pages whose copy lives in the Vue page itself (no database data).
 */
class PageController extends Controller
{
    public function about(): Response
    {
        return Inertia::render('Frontend/AboutPage');
    }

    public function team(): Response
    {
        return Inertia::render('Frontend/TeamPage');
    }

    public function reviews(): Response
    {
        return Inertia::render('Frontend/ReviewsPage');
    }

    public function faq(): Response
    {
        return Inertia::render('Frontend/FaqPage', [
            // "Limited Time Offer" section; hidden while its coupon cannot be used.
            'offer' => Coupon::fromSetting('offer_coupon')?->toPromo(),
        ]);
    }

    public function privacy(): Response
    {
        return Inertia::render('Frontend/PrivacyPage');
    }

    public function terms(): Response
    {
        return Inertia::render('Frontend/TermsPage');
    }

    public function comingSoon(): Response
    {
        return Inertia::render('Frontend/ComingSoonPage');
    }
}
