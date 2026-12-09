<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $products = Product::ordered()->get([
            'id', 'name', 'slug', 'short_description', 'price', 'image',
            'card_color', 'rating', 'is_featured', 'is_best_seller',
        ]);

        // Each carousel leads with its own picks, then continues with the rest of the catalogue.
        [$favorites, $others] = $products->partition->is_featured;
        [$bestSellers, $rest] = $products->partition->is_best_seller;

        return Inertia::render('Frontend/HomePage', [
            'favorites' => $favorites->concat($others)->values(),
            'bestSellers' => $bestSellers->concat($rest)->values(),
            'categories' => Category::orderBy('sort_order')->get(['id', 'name', 'slug', 'image']),
            'promo' => Coupon::promotion()?->toPromo(),
        ]);
    }
}
