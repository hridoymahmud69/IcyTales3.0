<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\ListsResources;
use App\Http\Requests\SuperAdmin\ProductRequest;
use App\Http\Requests\SuperAdmin\ReorderRequest;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ProductController extends Controller
{
    use ListsResources;

    private const FOLDER = 'products';

    public function __construct(private readonly ImageUploadService $uploads) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Product::class);

        $filters = [
            ...$this->listFilters($request, ['name', 'price']),
            // '' = any, 'none' = uncategorised, otherwise a category id
            'category' => (string) $request->query('category', ''),
            'status' => in_array($request->query('status'), ['active', 'inactive'], true) ? $request->query('status') : '',
            'on_offer' => $request->boolean('on_offer'),
            'featured' => $request->boolean('featured'),
        ];

        $query = Product::query()
            ->with('category:id,name')
            ->when($filters['search'], fn (Builder $q, string $term) => $q
                ->where(fn (Builder $inner) => $inner
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('slug', 'like', "%{$term}%")))
            ->when($filters['category'] === 'none', fn (Builder $q) => $q->whereNull('category_id'))
            ->when(ctype_digit($filters['category']), fn (Builder $q) => $q->where('category_id', (int) $filters['category']))
            ->when($filters['status'], fn (Builder $q, string $status) => $q->where('is_active', $status === 'active'))
            ->when($filters['on_offer'], fn (Builder $q) => $q->onOffer())
            ->when($filters['featured'], fn (Builder $q) => $q->where('is_featured', true));

        $filtered = $filters['search'] !== '' || $filters['category'] !== '' || $filters['status'] !== ''
            || $filters['on_offer'] || $filters['featured'];

        return Inertia::render('SuperAdmin/Product/Index', [
            'products' => $this->applySort($query, $filters, fn (Builder $q) => $q->ordered())
                ->paginate($filters['per_page'], [
                    'id', 'category_id', 'name', 'slug', 'price', 'compare_at_price', 'image', 'card_color',
                    'is_featured', 'is_best_seller', 'is_active', 'sort_order',
                ])
                ->withQueryString(),
            'filters' => $filters,
            'categories' => Category::ordered()->get(['id', 'name']),
            'reorderable' => ! $filters['sort_by'] && ! $filtered,
            'lastPosition' => (int) Product::max('sort_order'),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Product::class);

        return Inertia::render('SuperAdmin/Product/Create', [
            'categories' => Category::ordered()->get(['id', 'name']),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);

        $product = DB::transaction(function () use ($request) {
            $product = Product::create([
                ...$request->productData(),
                'image' => $this->uploads->store($request->file('image'), self::FOLDER),
            ]);
            $this->addGallery($product, $request->file('gallery', []));
            $product->refreshRating();

            return $product;
        });

        return to_route('super_admin.products.show', $product)->with('success', __('Product created.'));
    }

    public function show(Product $product): Response
    {
        Gate::authorize('view', $product);

        $sales = OrderItem::where('product_id', $product->id);

        return Inertia::render('SuperAdmin/Product/Show', [
            'product' => [
                ...$product->only([
                    'id', 'name', 'slug', 'short_description', 'description', 'price', 'compare_at_price',
                    'discount_percent', 'image', 'card_color', 'colors', 'sizes', 'rating',
                    'initial_rating', 'reviews_count', 'is_featured', 'is_best_seller', 'is_active', 'sort_order',
                ]),
                'category' => $product->category?->only(['id', 'name']),
                'images' => $product->images()->get(['id', 'path']),
                'created_at' => $product->created_at?->format('M j, Y H:i'),
                'updated_at' => $product->updated_at?->format('M j, Y H:i'),
                // Order lines keep a snapshot, so these are real sales figures.
                'sold' => (int) (clone $sales)->sum('quantity'),
                'orders' => (clone $sales)->distinct()->count('order_id'),
            ],
        ]);
    }

    public function edit(Product $product): Response
    {
        Gate::authorize('update', $product);

        return Inertia::render('SuperAdmin/Product/Edit', [
            'product' => [
                ...$product->only([
                    'id', 'category_id', 'name', 'slug', 'short_description', 'description', 'price',
                    'compare_at_price', 'discount_percent', 'image', 'card_color', 'colors', 'sizes',
                    'is_featured', 'is_best_seller', 'is_active', 'initial_rating', 'reviews_count',
                ]),
                'images' => $product->images()->get(['id', 'path']),
            ],
            'categories' => Category::ordered()->get(['id', 'name']),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        DB::transaction(function () use ($request, $product) {
            $product->update([
                ...$request->productData(),
                'image' => $this->uploads->replace($product->image, $request->file('image'), self::FOLDER),
            ]);
            $this->addGallery($product, $request->file('gallery', []));
            $product->refreshRating();
        });

        return to_route('super_admin.products.show', $product)->with('success', __('Product updated.'));
    }

    public function destroy(Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);

        $paths = $product->images()->pluck('path')->push($product->image);

        // Order lines keep their name/price snapshot (FK nullOnDelete); carts drop the line.
        $product->delete();
        $paths->each(fn (?string $path) => $this->uploads->delete($path));

        return to_route('super_admin.products.index')->with('success', __('Product deleted.'));
    }

    public function reorder(ReorderRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);

        $request->movesUp() ? $product->moveUp() : $product->moveDown();

        return back();
    }

    public function reorderImage(ReorderRequest $request, ProductImage $image): RedirectResponse
    {
        Gate::authorize('update', $image->product);

        $request->movesUp() ? $image->moveUp() : $image->moveDown();

        return back();
    }

    public function destroyImage(ProductImage $image): RedirectResponse
    {
        Gate::authorize('update', $image->product);

        $image->delete();
        $this->uploads->delete($image->path);

        return back()->with('success', __('Image removed.'));
    }

    /**
     * @param  array<int, UploadedFile>  $files
     */
    private function addGallery(Product $product, array $files): void
    {
        foreach ($files as $file) {
            $product->images()->create(['path' => $this->uploads->store($file, self::FOLDER)]);
        }
    }
}
