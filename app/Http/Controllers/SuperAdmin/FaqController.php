<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\ListsResources;
use App\Http\Requests\SuperAdmin\FaqRequest;
use App\Http\Requests\SuperAdmin\ReorderRequest;
use App\Models\Faq;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class FaqController extends Controller
{
    use ListsResources;

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Faq::class);

        $filters = $this->listFilters($request, ['question']);

        $query = Faq::query()
            ->when($filters['search'], fn (Builder $q, string $term) => $q
                ->where(fn (Builder $inner) => $inner
                    ->where('question', 'like', "%{$term}%")
                    ->orWhere('answer', 'like', "%{$term}%")));

        return Inertia::render('SuperAdmin/Faq/Index', [
            'faqs' => $this->applySort($query, $filters, fn (Builder $q) => $q->ordered())
                ->paginate($filters['per_page'], ['id', 'question', 'answer', 'is_active', 'sort_order'])
                ->withQueryString(),
            'filters' => $filters,
            'reorderable' => ! $filters['sort_by'] && $filters['search'] === '',
            'lastPosition' => (int) Faq::max('sort_order'),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Faq::class);

        return Inertia::render('SuperAdmin/Faq/Create');
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        Gate::authorize('create', Faq::class);

        $faq = Faq::create([
            ...$request->safe()->only(['question', 'answer']),
            'is_active' => $request->boolean('is_active'),
        ]);

        return to_route('super_admin.faqs.show', $faq)->with('success', __('Question added.'));
    }

    public function show(Faq $faq): Response
    {
        Gate::authorize('view', $faq);

        return Inertia::render('SuperAdmin/Faq/Show', [
            'faq' => [
                ...$faq->only(['id', 'question', 'answer', 'is_active', 'sort_order']),
                'created_at' => $faq->created_at?->format('M j, Y H:i'),
                'updated_at' => $faq->updated_at?->format('M j, Y H:i'),
            ],
        ]);
    }

    public function edit(Faq $faq): Response
    {
        Gate::authorize('update', $faq);

        return Inertia::render('SuperAdmin/Faq/Edit', [
            'faq' => $faq->only(['id', 'question', 'answer', 'is_active']),
        ]);
    }

    public function update(FaqRequest $request, Faq $faq): RedirectResponse
    {
        Gate::authorize('update', $faq);

        $faq->update([
            ...$request->safe()->only(['question', 'answer']),
            'is_active' => $request->boolean('is_active'),
        ]);

        return to_route('super_admin.faqs.show', $faq)->with('success', __('Question updated.'));
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        Gate::authorize('delete', $faq);

        $faq->delete();

        return to_route('super_admin.faqs.index')->with('success', __('Question deleted.'));
    }

    public function reorder(ReorderRequest $request, Faq $faq): RedirectResponse
    {
        Gate::authorize('update', $faq);

        $request->movesUp() ? $faq->moveUp() : $faq->moveDown();

        return back();
    }
}
