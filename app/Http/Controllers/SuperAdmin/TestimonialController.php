<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\ListsResources;
use App\Http\Requests\SuperAdmin\ReorderRequest;
use App\Http\Requests\SuperAdmin\TestimonialRequest;
use App\Models\Testimonial;
use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class TestimonialController extends Controller
{
    use ListsResources;

    private const FOLDER = 'testimonials';

    private const FIELDS = ['name', 'role', 'quote', 'rating', 'show_on_home', 'show_on_reviews', 'is_active'];

    public function __construct(private readonly ImageUploadService $uploads) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Testimonial::class);

        $filters = $this->listFilters($request, ['name', 'rating']);

        $query = Testimonial::query()
            ->when($filters['search'], fn (Builder $q, string $term) => $q
                ->where(fn (Builder $inner) => $inner
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('quote', 'like', "%{$term}%")));

        return Inertia::render('SuperAdmin/Testimonial/Index', [
            'testimonials' => $this->applySort($query, $filters, fn (Builder $q) => $q->ordered())
                ->paginate($filters['per_page'], ['id', 'name', 'role', 'quote', 'avatar', 'rating', 'show_on_home', 'show_on_reviews', 'is_active', 'sort_order'])
                ->withQueryString(),
            'filters' => $filters,
            // Up/down buttons only make sense in the manual order, unfiltered.
            'reorderable' => ! $filters['sort_by'] && $filters['search'] === '',
            'lastPosition' => (int) Testimonial::max('sort_order'),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Testimonial::class);

        return Inertia::render('SuperAdmin/Testimonial/Create');
    }

    public function store(TestimonialRequest $request): RedirectResponse
    {
        Gate::authorize('create', Testimonial::class);

        $testimonial = Testimonial::create([
            ...$this->values($request),
            'avatar' => $request->hasFile('avatar') ? $this->uploads->store($request->file('avatar'), self::FOLDER) : null,
        ]);

        return to_route('super_admin.testimonials.show', $testimonial)->with('success', __('Testimonial created.'));
    }

    public function show(Testimonial $testimonial): Response
    {
        Gate::authorize('view', $testimonial);

        return Inertia::render('SuperAdmin/Testimonial/Show', [
            'testimonial' => [
                ...$testimonial->only(['id', ...self::FIELDS, 'avatar', 'sort_order']),
                'created_at' => $testimonial->created_at?->format('M j, Y H:i'),
                'updated_at' => $testimonial->updated_at?->format('M j, Y H:i'),
            ],
        ]);
    }

    public function edit(Testimonial $testimonial): Response
    {
        Gate::authorize('update', $testimonial);

        return Inertia::render('SuperAdmin/Testimonial/Edit', [
            'testimonial' => $testimonial->only(['id', ...self::FIELDS, 'avatar']),
        ]);
    }

    public function update(TestimonialRequest $request, Testimonial $testimonial): RedirectResponse
    {
        Gate::authorize('update', $testimonial);

        $avatar = $testimonial->avatar;
        if ($request->boolean('remove_avatar') && ! $request->hasFile('avatar')) {
            $this->uploads->delete($avatar);
            $avatar = null;
        }

        $testimonial->update([
            ...$this->values($request),
            'avatar' => $this->uploads->replace($avatar, $request->file('avatar'), self::FOLDER),
        ]);

        return to_route('super_admin.testimonials.show', $testimonial)->with('success', __('Testimonial updated.'));
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        Gate::authorize('delete', $testimonial);

        $testimonial->delete();
        $this->uploads->delete($testimonial->avatar);

        return to_route('super_admin.testimonials.index')->with('success', __('Testimonial deleted.'));
    }

    public function reorder(ReorderRequest $request, Testimonial $testimonial): RedirectResponse
    {
        Gate::authorize('update', $testimonial);

        $request->movesUp() ? $testimonial->moveUp() : $testimonial->moveDown();

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function values(TestimonialRequest $request): array
    {
        return [
            ...$request->safe()->only(['name', 'role', 'quote', 'rating']),
            'show_on_home' => $request->boolean('show_on_home'),
            'show_on_reviews' => $request->boolean('show_on_reviews'),
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
