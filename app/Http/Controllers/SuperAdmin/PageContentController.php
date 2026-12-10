<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\SavesSiteContent;
use App\Http\Requests\SuperAdmin\SettingsRequest;
use App\Services\ImageUploadService;
use App\Services\SiteContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Content > Pages: the editable copy of each storefront page (page_* groups of
 * config/site_content.php) and of the sections repeated on several pages (block_*).
 * One page is edited at a time, picked from a list.
 */
class PageContentController extends Controller
{
    use SavesSiteContent;

    /** Picker order: pages, then shared sections. */
    public const GROUPS = [
        'page_home', 'page_about', 'page_team', 'page_reviews', 'page_offers', 'page_faq',
        'page_contact', 'page_privacy', 'page_terms', 'page_thank_you', 'page_not_found',
        'page_coming_soon', 'block_newsletter', 'block_instagram', 'block_promo',
    ];

    /** Storefront route of each page, for the "View page" link. */
    private const ROUTES = [
        'page_home' => 'home',
        'page_about' => 'about',
        'page_team' => 'team',
        'page_reviews' => 'reviews',
        'page_offers' => 'special-offers',
        'page_faq' => 'faq',
        'page_contact' => 'contact',
        'page_privacy' => 'privacy',
        'page_terms' => 'terms',
        'page_coming_soon' => 'coming-soon',
    ];

    public function __construct(
        private readonly SiteContentService $content,
        private readonly ImageUploadService $images,
    ) {}

    public function index(Request $request): Response
    {
        $this->authorizeContent($request);

        $group = in_array($request->query('page'), self::GROUPS, true) ? $request->query('page') : self::GROUPS[0];
        $route = self::ROUTES[$group] ?? null;

        return Inertia::render('SuperAdmin/Page/Index', [
            'pages' => collect(self::GROUPS)->map(fn (string $key) => [
                'key' => $key,
                'label' => $this->content->groups()[$key]['label'],
                'shared' => str_starts_with($key, 'block_'),
            ]),
            'current' => $group,
            'group' => $this->formGroup($this->content, $group),
            'viewUrl' => $route && app('router')->has($route) ? route($route) : null,
        ]);
    }

    public function update(SettingsRequest $request, string $group): RedirectResponse
    {
        $this->authorizeContent($request);

        $this->saveGroup($request, $group, $this->content, $this->images, 'pages');

        return to_route('super_admin.pages.index', ['page' => $group])
            ->with('success', __(':page saved.', ['page' => $this->content->groups()[$group]['label']]));
    }

    private function authorizeContent(Request $request): void
    {
        // Same permission as the content collections (TestimonialPolicy, TeamMemberPolicy, FaqPolicy).
        abort_unless($request->user()?->checkPermissionTo('manage content', 'admin'), 403);
    }
}
