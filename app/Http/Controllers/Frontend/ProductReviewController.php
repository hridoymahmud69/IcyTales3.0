<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreProductReviewRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;

class ProductReviewController extends Controller
{
    /**
     * Store a customer review. It waits for an admin to approve it (admin > Reviews).
     */
    public function store(StoreProductReviewRequest $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $product->reviews()->create([
            ...$request->validated(),
            'status' => 'pending',
        ]);

        return back()->with('success', __('Thank you! Your review will appear once it has been approved.'));
    }
}
