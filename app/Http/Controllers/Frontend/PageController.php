<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Faq;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Support\Site;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Content pages whose copy lives in the Vue page itself (no database data).
 */
class PageController extends Controller
{
    public function about(): Response
    {
        return Inertia::render('Frontend/AboutPage', [
            'team' => $this->teamMembers(),
            'content' => Site::page('about'),
        ]);
    }

    public function team(): Response
    {
        return Inertia::render('Frontend/TeamPage', [
            'team' => $this->teamMembers(),
            'content' => Site::page('team'),
        ]);
    }

    public function reviews(): Response
    {
        return Inertia::render('Frontend/ReviewsPage', [
            'reviews' => Testimonial::active()->where('show_on_reviews', true)->ordered()->get()
                ->map->toCard(),
            'content' => Site::page('reviews'),
        ]);
    }

    public function faq(): Response
    {
        return Inertia::render('Frontend/FaqPage', [
            'faqs' => Faq::active()->ordered()->get(['id', 'question', 'answer']),
            // "Limited Time Offer" section; hidden while its coupon cannot be used.
            'offer' => Coupon::fromSetting('offer_coupon')?->toPromo(),
            'content' => Site::page('faq'),
        ]);
    }

    public function privacy(): Response
    {
        return Inertia::render('Frontend/PrivacyPage', ['content' => Site::page('privacy')]);
    }

    public function terms(): Response
    {
        return Inertia::render('Frontend/TermsPage', ['content' => Site::page('terms')]);
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function teamMembers(): Collection
    {
        return TeamMember::active()->ordered()->get()->map->toCard();
    }

    public function comingSoon(): Response
    {
        return Inertia::render('Frontend/ComingSoonPage', ['content' => Site::page('coming_soon')]);
    }
}
