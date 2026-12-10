<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SuperAdmin\SettingsRequest;
use App\Models\Coupon;
use App\Models\Setting;
use App\Services\ImageUploadService;
use App\Services\SiteContentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Site settings: one tab per group of config/site_content.php (except groups
 * edited elsewhere), each saved on its own.
 */
class SettingController extends Controller
{
    public const GROUPS = ['general', 'contact', 'social', 'seo', 'store'];

    public function __construct(
        private readonly SiteContentService $content,
        private readonly ImageUploadService $images,
    ) {}

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Setting::class);

        $groups = collect(self::GROUPS)->mapWithKeys(fn (string $group) => [$group => [
            'label' => $this->content->groups()[$group]['label'],
            'description' => $this->content->groups()[$group]['description'] ?? null,
            // Definitions for the form only: no validation rules or defaults.
            'fields' => collect($this->content->fields($group))
                ->map(fn (array $field) => Arr::only($field, ['type', 'label', 'help', 'placeholder', 'fields', 'max']))
                ->all(),
            'values' => $this->content->group($group),
        ]]);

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

        $current = $this->content->group($group);
        $values = [];

        foreach ($request->fields() as $key => $field) {
            $values[$key] = match ($field['type']) {
                'image' => $request->boolean($key.'_remove')
                    ? $this->removeImage($current[$key] ?? null)
                    : $this->images->replace($current[$key] ?? null, $request->file($key), 'settings'),
                'number' => (int) $request->validated($key),
                'money' => round((float) $request->validated($key), 2),
                default => $request->validated($key),
            };
        }

        $this->content->save($group, $values);

        return to_route('super_admin.settings.index', ['tab' => $group])
            ->with('success', __(':group settings saved.', ['group' => $this->content->groups()[$group]['label']]));
    }

    private function removeImage(?string $path): null
    {
        $this->images->delete($path);

        return null;
    }
}
