<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\ListsResources;
use App\Http\Requests\SuperAdmin\UpdateReviewStatusRequest;
use App\Models\ProductReview;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Moderation of customer product reviews: only approved reviews reach the
 * storefront and the product's rating.
 */
class ProductReviewController extends Controller
{
    use ListsResources;

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', ProductReview::class);

        $status = $request->query('status', 'pending');
        $filters = [
            ...$this->listFilters($request, ['created_at', 'rating', 'name']),
            // Pending first: that is the queue to work through. "all" shows every review.
            'status' => in_array($status, [...ProductReview::STATUSES, 'all'], true) ? $status : 'pending',
        ];

        $query = ProductReview::query()
            ->with('product:id,name,slug')
            ->when($filters['search'], fn (Builder $q, string $term) => $q->where(fn (Builder $inner) => $inner
                ->where('name', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhere('body', 'like', "%{$term}%")
                ->orWhereHas('product', fn (Builder $product) => $product->where('name', 'like', "%{$term}%"))))
            ->when($filters['status'] !== 'all', fn (Builder $q) => $q->where('status', $filters['status']));

        $reviews = $this->applySort($query, $filters, fn (Builder $q) => $q->latest('id'))
            ->paginate($filters['per_page'])
            ->withQueryString()
            ->through(fn (ProductReview $review) => [
                ...$review->only(['id', 'name', 'email', 'rating', 'status']),
                'excerpt' => Str::limit(preg_replace('/\s+/', ' ', $review->body), 80),
                'product' => $review->product?->only(['id', 'name']),
                'created_at' => $review->created_at?->format('M j, Y H:i'),
            ]);

        return Inertia::render('SuperAdmin/Review/Index', [
            'reviews' => $reviews,
            'filters' => $filters,
            'counts' => ProductReview::query()
                ->selectRaw('status, count(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
        ]);
    }

    public function show(ProductReview $review): Response
    {
        Gate::authorize('view', $review);

        $review->load('product:id,name,slug,rating,reviews_count,is_active');

        return Inertia::render('SuperAdmin/Review/Show', [
            'review' => [
                ...$review->only(['id', 'name', 'email', 'rating', 'body', 'status']),
                'product' => $review->product?->only(['id', 'name', 'slug', 'rating', 'reviews_count', 'is_active']),
                'created_at' => $review->created_at?->format('M j, Y H:i'),
                'approved_at' => $review->approved_at?->format('M j, Y H:i'),
            ],
        ]);
    }

    public function updateStatus(UpdateReviewStatusRequest $request, ProductReview $review): RedirectResponse
    {
        Gate::authorize('update', $review);

        $review->moderate($request->validated('status'));

        return back()->with('success', __('Review :status.', ['status' => $review->status]));
    }

    public function destroy(ProductReview $review): RedirectResponse
    {
        Gate::authorize('delete', $review);

        $review->delete();

        return to_route('super_admin.reviews.index')->with('success', __('Review deleted.'));
    }
}
