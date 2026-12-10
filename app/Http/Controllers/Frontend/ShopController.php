<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductReview;
use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;

class ShopController extends Controller
{
    // The shop grid shows the current price only (no "was" price, matching the design).
    public const CARD_COLUMNS = [
        'id', 'category_id', 'name', 'slug', 'short_description', 'price',
        'image', 'card_color', 'rating',
    ];

    public function index(Request $request): Response
    {
        $filters = $this->filters($request);

        $products = Product::active()
            ->filter($filters)
            ->paginate((int) Site::get('store.per_page', config('shop.per_page')), self::CARD_COLUMNS)
            ->withQueryString();

        return Inertia::render('Frontend/ShopPage', [
            'products' => $products,
            'filters' => $filters,
            'categories' => Category::withCount(['products' => fn ($query) => $query->active()])->ordered()->get(['id', 'name', 'slug']),
            'featured' => Product::active()->where('is_featured', true)->ordered()->limit(4)
                ->get(['id', 'name', 'slug', 'price', 'compare_at_price', 'image', 'card_color']),
            'priceBounds' => [
                'min' => (float) floor((float) Product::active()->min('price')),
                'max' => (float) ceil((float) Product::active()->max('price')),
            ],
            'sorts' => Product::SORTS,
        ]);
    }

    public function show(Product $product): Response
    {
        abort_unless($product->is_active, 404);

        $product->load(['category:id,name,slug', 'images:id,product_id,path']);

        $related = Product::active()->whereKeyNot($product->id)
            ->orderByRaw('category_id = ? desc', [$product->category_id])
            ->ordered()
            ->limit(8)
            ->get(self::CARD_COLUMNS);

        return Inertia::render('Frontend/ProductPage', [
            'product' => [
                ...$product->only([
                    'id', 'name', 'slug', 'short_description', 'description', 'price',
                    'compare_at_price', 'image', 'card_color', 'rating', 'reviews_count', 'colors', 'sizes',
                ]),
                'category' => $product->category?->only(['name', 'slug']),
                // Main image first, then any extra gallery shots.
                'gallery' => collect([$product->image])
                    ->concat($product->images->pluck('path'))
                    ->unique()
                    ->values(),
            ],
            'related' => $related,
            // Approved reviews, newest first; paged with ?reviews_page= (partial reloads).
            'reviews' => $product->reviews()->approved()
                ->latest('approved_at')->latest('id')
                ->paginate(5, ['*'], 'reviews_page')
                ->through(fn (ProductReview $review) => $review->toPublic()),
        ]);
    }

    /**
     * Normalised, safe filter values from the query string.
     *
     * @return array{q: ?string, categories: list<string>, min_price: ?float, max_price: ?float, sort: string, view: string}
     */
    private function filters(Request $request): array
    {
        $categories = array_values(array_filter(
            Arr::wrap($request->query('categories', [])),
            fn ($slug) => is_string($slug) && $slug !== ''
        ));

        $sort = (string) $request->query('sort', 'default');

        return [
            'q' => trim((string) $request->query('q', '')) ?: null,
            'categories' => $categories,
            'min_price' => is_numeric($request->query('min_price')) ? (float) $request->query('min_price') : null,
            'max_price' => is_numeric($request->query('max_price')) ? (float) $request->query('max_price') : null,
            'sort' => array_key_exists($sort, Product::SORTS) ? $sort : 'default',
            'view' => $request->query('view') === 'list' ? 'list' : 'grid',
        ];
    }
}
