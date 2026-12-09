<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\ListsResources;
use App\Http\Requests\SuperAdmin\CategoryRequest;
use App\Http\Requests\SuperAdmin\ReorderRequest;
use App\Models\Category;
use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class CategoryController extends Controller
{
    use ListsResources;

    private const FOLDER = 'categories';

    public function __construct(private readonly ImageUploadService $uploads) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Category::class);

        $filters = $this->listFilters($request, ['name', 'products_count']);

        $query = Category::query()
            ->withCount('products')
            ->when($filters['search'], fn (Builder $q, string $term) => $q
                ->where(fn (Builder $inner) => $inner
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('slug', 'like', "%{$term}%")));

        return Inertia::render('SuperAdmin/Category/Index', [
            'categories' => $this->applySort($query, $filters, fn (Builder $q) => $q->ordered())
                ->paginate($filters['per_page'], ['id', 'name', 'slug', 'image', 'sort_order'])
                ->withQueryString(),
            'filters' => $filters,
            // Up/down buttons only make sense in the manual order, unfiltered.
            'reorderable' => ! $filters['sort_by'] && $filters['search'] === '',
            'lastPosition' => (int) Category::max('sort_order'),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Category::class);

        return Inertia::render('SuperAdmin/Category/Create');
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Gate::authorize('create', Category::class);

        Category::create([
            ...$request->safe()->only(['name', 'slug']),
            'image' => $request->hasFile('image') ? $this->uploads->store($request->file('image'), self::FOLDER) : null,
        ]);

        return to_route('super_admin.categories.index')->with('success', __('Category created.'));
    }

    public function show(Category $category): Response
    {
        Gate::authorize('view', $category);

        return Inertia::render('SuperAdmin/Category/Show', [
            'category' => [
                ...$category->only(['id', 'name', 'slug', 'image', 'sort_order']),
                'created_at' => $category->created_at?->format('M j, Y H:i'),
                'updated_at' => $category->updated_at?->format('M j, Y H:i'),
            ],
            'products' => $category->products()->ordered()
                ->get(['id', 'name', 'price', 'image', 'card_color', 'is_active']),
        ]);
    }

    public function edit(Category $category): Response
    {
        Gate::authorize('update', $category);

        return Inertia::render('SuperAdmin/Category/Edit', [
            'category' => $category->only(['id', 'name', 'slug', 'image']),
        ]);
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        Gate::authorize('update', $category);

        $image = $category->image;
        if ($request->boolean('remove_image') && ! $request->hasFile('image')) {
            $this->uploads->delete($image);
            $image = null;
        }

        $category->update([
            ...$request->safe()->only(['name', 'slug']),
            'image' => $this->uploads->replace($image, $request->file('image'), self::FOLDER),
        ]);

        return to_route('super_admin.categories.show', $category)->with('success', __('Category updated.'));
    }

    public function destroy(Category $category): RedirectResponse
    {
        Gate::authorize('delete', $category);

        // Its products stay, uncategorised (categories FK is nullOnDelete).
        $category->delete();
        $this->uploads->delete($category->image);

        return to_route('super_admin.categories.index')->with('success', __('Category deleted.'));
    }

    public function reorder(ReorderRequest $request, Category $category): RedirectResponse
    {
        Gate::authorize('update', $category);

        $request->movesUp() ? $category->moveUp() : $category->moveDown();

        return back();
    }
}
