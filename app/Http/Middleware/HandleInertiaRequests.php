<?php

namespace App\Http\Middleware;

use App\Models\ContactMessage;
use App\Models\Coupon;
use App\Models\ProductReview;
use App\Services\CartService;
use App\Services\SiteContentService;
use App\Services\WishlistService;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $isAdminRequest = $request->is('admin*') || $request->routeIs('admin.*');

        $webUser = auth()->guard('web')->user();
        $adminUser = auth()->guard('admin')->user();

        $user = $isAdminRequest ? $adminUser : $webUser;
        $guard = $isAdminRequest ? 'admin' : 'web';

        $data = [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user(),
                'guard' => $user ? $guard : null,
                'is_admin_login' => $adminUser ? true : false,
                'profile' => $user ? ($user->specialist ? $user->specialist : $user->practice) : null,
                'role' => $user?->getRoleNames()?->first(),
                'can' => $user
                    ? $user->getAllPermissions()
                        ->mapWithKeys(fn ($p) => [$p->name => true])
                        ->all()
                    : [],
            ],
            'ziggy' => fn () => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
            'cart_count' => fn () => app(CartService::class)->count(),
            // Product ids on the session wishlist: hearts show their state, the header its count.
            'wishlist_ids' => fn () => app(WishlistService::class)->ids(),
            // Admin-editable global content (config/site_content.php groups marked 'shared').
            'site' => fn () => [
                ...app(SiteContentService::class)->shared(),
                // Amount in the newsletter sign-ups ("Get 10% off"); null hides the offer.
                'newsletter_offer' => Coupon::fromSetting('newsletter_coupon')?->badge(),
            ],
            // Sidebar badge counts, only for admins who may open those screens.
            'admin_counts' => fn () => $isAdminRequest && $adminUser?->checkPermissionTo('manage customers', 'admin')
                ? [
                    'unread_messages' => ContactMessage::unread()->count(),
                    'pending_reviews' => ProductReview::pending()->count(),
                ]
                : null,
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];

        return $data;
    }
}
