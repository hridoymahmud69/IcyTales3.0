<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Product;
use App\Support\Site;
use Inertia\Inertia;
use Inertia\Response;

class SpecialOffersController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('Frontend/SpecialOffersPage', [
            'offers' => Product::active()->onOffer()->orderByDesc('discount_percent')->ordered()->get([
                'id', 'name', 'slug', 'short_description', 'price', 'compare_at_price',
                'discount_percent', 'image', 'card_color', 'rating',
            ]),
            'promo' => Coupon::promotion()?->toPromo(),
            'content' => Site::page('offers'),
        ]);
    }
}
