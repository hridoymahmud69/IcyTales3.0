<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\SavesSiteContent;
use App\Http\Requests\SuperAdmin\SettingsRequest;
use App\Models\Coupon;
use App\Models\Setting;
use App\Services\ImageUploadService;
use App\Services\SiteContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Site settings: one tab per group of config/site_content.php (except groups
 * edited elsewhere), each saved on its own.
 */
class SettingController extends Controller
{
    use SavesSiteContent;

    public const GROUPS = ['general', 'contact', 'social', 'seo', 'store'];

    public function __construct(
        private readonly SiteContentService $content,
        private readonly ImageUploadService $images,
    ) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Setting::class);

        $groups = collect(self::GROUPS)->mapWithKeys(fn (string $group) => [$group => $this->formGroup($this->content, $group)]);

        return Inertia::render('SuperAdmin/Setting/Index', [
            'groups' => $groups,
            'tab' => in_array($request->query('tab'), self::GROUPS, true) ? $request->query('tab') : 'general',
            'coupons' => Coupon::orderBy('code')->get(['code', 'type', 'value', 'is_active'])
                ->map(fn (Coupon $coupon) => [
                    'code' => $coupon->code,
                    'label' => $coupon->code.' ('.$coupon->label().($coupon->is_active ? '' : ', inactive').')',
                ]),
        ]);
    }

    public function update(SettingsRequest $request, string $group): RedirectResponse
    {
        Gate::authorize('update', Setting::class);

        $this->saveGroup($request, $group, $this->content, $this->images, 'settings');

        return to_route('super_admin.settings.index', ['tab' => $group])
            ->with('success', __(':group settings saved.', ['group' => $this->content->groups()[$group]['label']]));
    }
}
