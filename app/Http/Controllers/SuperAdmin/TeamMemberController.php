<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\ListsResources;
use App\Http\Requests\SuperAdmin\ReorderRequest;
use App\Http\Requests\SuperAdmin\TeamMemberRequest;
use App\Models\TeamMember;
use App\Services\ImageUploadService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class TeamMemberController extends Controller
{
    use ListsResources;

    private const FOLDER = 'team';

    public function __construct(private readonly ImageUploadService $uploads) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', TeamMember::class);

        $filters = $this->listFilters($request, ['name', 'role']);

        $query = TeamMember::query()
            ->when($filters['search'], fn (Builder $q, string $term) => $q
                ->where(fn (Builder $inner) => $inner
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('role', 'like', "%{$term}%")));

        return Inertia::render('SuperAdmin/TeamMember/Index', [
            'members' => $this->applySort($query, $filters, fn (Builder $q) => $q->ordered())
                ->paginate($filters['per_page'], ['id', 'name', 'role', 'photo', 'is_active', 'sort_order'])
                ->withQueryString(),
            'filters' => $filters,
            'reorderable' => ! $filters['sort_by'] && $filters['search'] === '',
            'lastPosition' => (int) TeamMember::max('sort_order'),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', TeamMember::class);

        return Inertia::render('SuperAdmin/TeamMember/Create');
    }

    public function store(TeamMemberRequest $request): RedirectResponse
    {
        Gate::authorize('create', TeamMember::class);

        $member = TeamMember::create([
            ...$this->values($request),
            'photo' => $request->hasFile('photo') ? $this->uploads->store($request->file('photo'), self::FOLDER) : null,
        ]);

        return to_route('super_admin.team.show', $member)->with('success', __('Team member added.'));
    }

    public function show(TeamMember $member): Response
    {
        Gate::authorize('view', $member);

        return Inertia::render('SuperAdmin/TeamMember/Show', [
            'member' => [
                ...$member->only(['id', 'name', 'role', 'photo', 'socials', 'is_active', 'sort_order']),
                'created_at' => $member->created_at?->format('M j, Y H:i'),
                'updated_at' => $member->updated_at?->format('M j, Y H:i'),
            ],
        ]);
    }

    public function edit(TeamMember $member): Response
    {
        Gate::authorize('update', $member);

        return Inertia::render('SuperAdmin/TeamMember/Edit', [
            'member' => $member->only(['id', 'name', 'role', 'photo', 'socials', 'is_active']),
        ]);
    }

    public function update(TeamMemberRequest $request, TeamMember $member): RedirectResponse
    {
        Gate::authorize('update', $member);

        $photo = $member->photo;
        if ($request->boolean('remove_photo') && ! $request->hasFile('photo')) {
            $this->uploads->delete($photo);
            $photo = null;
        }

        $member->update([
            ...$this->values($request),
            'photo' => $this->uploads->replace($photo, $request->file('photo'), self::FOLDER),
        ]);

        return to_route('super_admin.team.show', $member)->with('success', __('Team member updated.'));
    }

    public function destroy(TeamMember $member): RedirectResponse
    {
        Gate::authorize('delete', $member);

        $member->delete();
        $this->uploads->delete($member->photo);

        return to_route('super_admin.team.index')->with('success', __('Team member removed.'));
    }

    public function reorder(ReorderRequest $request, TeamMember $member): RedirectResponse
    {
        Gate::authorize('update', $member);

        $request->movesUp() ? $member->moveUp() : $member->moveDown();

        return back();
    }

    /**
     * @return array<string, mixed>
     */
    private function values(TeamMemberRequest $request): array
    {
        $socials = [];
        foreach (TeamMember::SOCIALS as $key) {
            $socials[$key] = $request->validated("socials.{$key}") ?: null;
        }

        return [
            ...$request->safe()->only(['name', 'role']),
            'socials' => $socials,
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
