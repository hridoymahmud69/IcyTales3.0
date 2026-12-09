<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\ListsResources;
use App\Http\Requests\SuperAdmin\CouponRequest;
use App\Models\Coupon;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class CouponController extends Controller
{
    use ListsResources;

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Coupon::class);

        $filters = $this->listFilters($request, ['code', 'value', 'expires_at', 'uses']);

        $query = Coupon::query()
            ->select('coupons.*')
            // Orders keep the code as a snapshot, so usage survives edits to the coupon.
            ->addSelect(['uses' => Order::selectRaw('count(*)')->whereColumn('orders.coupon_code', 'coupons.code')->countsTowardsRevenue()])
            ->when($filters['search'], fn (Builder $q, string $term) => $q->where('code', 'like', '%'.strtoupper($term).'%'));

        $coupons = $this->applySort($query, $filters, fn (Builder $q) => $q->latest('id'))
            ->paginate($filters['per_page'])
            ->withQueryString()
            ->through(fn (Coupon $coupon) => [
                ...$coupon->only(['id', 'code', 'type', 'value', 'min_subtotal', 'max_uses', 'once_per_customer', 'is_active', 'uses']),
                'label' => $coupon->label(),
                'status' => $this->status($coupon),
                'starts_at' => $coupon->starts_at?->format('M j, Y H:i'),
                'expires_at' => $coupon->expires_at?->format('M j, Y H:i'),
            ]);

        return Inertia::render('SuperAdmin/Coupon/Index', [
            'coupons' => $coupons,
            'filters' => $filters,
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Coupon::class);

        return Inertia::render('SuperAdmin/Coupon/Create');
    }

    public function store(CouponRequest $request): RedirectResponse
    {
        Gate::authorize('create', Coupon::class);

        Coupon::create($request->validated());

        return to_route('super_admin.coupons.index')->with('success', __('Coupon created.'));
    }

    public function show(Coupon $coupon): Response
    {
        Gate::authorize('view', $coupon);

        $orders = Order::where('coupon_code', $coupon->code);

        return Inertia::render('SuperAdmin/Coupon/Show', [
            'coupon' => [
                ...$coupon->only(['id', 'code', 'type', 'value', 'min_subtotal', 'max_uses', 'once_per_customer', 'is_active']),
                'label' => $coupon->label(),
                'status' => $this->status($coupon),
                'starts_at' => $coupon->starts_at?->format('M j, Y H:i'),
                'expires_at' => $coupon->expires_at?->format('M j, Y H:i'),
                'created_at' => $coupon->created_at?->format('M j, Y H:i'),
                'uses' => $coupon->usesCount(),
                'total_discount' => (float) (clone $orders)->sum('discount'),
            ],
            'recentOrders' => $orders->latest('id')->limit(10)
                ->get(['id', 'number', 'first_name', 'last_name', 'discount', 'total', 'created_at'])
                ->map(fn (Order $order) => [
                    ...$order->only(['id', 'number', 'discount', 'total']),
                    'customer' => trim($order->first_name.' '.$order->last_name),
                    'placed_at' => $order->created_at?->format('M j, Y H:i'),
                ]),
        ]);
    }

    public function edit(Coupon $coupon): Response
    {
        Gate::authorize('update', $coupon);

        return Inertia::render('SuperAdmin/Coupon/Edit', [
            'coupon' => [
                ...$coupon->only(['id', 'code', 'type', 'value', 'min_subtotal', 'max_uses', 'once_per_customer', 'is_active']),
                // Shaped for <input type="datetime-local">.
                'starts_at' => $coupon->starts_at?->format('Y-m-d\TH:i'),
                'expires_at' => $coupon->expires_at?->format('Y-m-d\TH:i'),
                'uses' => Order::where('coupon_code', $coupon->code)->count(),
            ],
        ]);
    }

    public function update(CouponRequest $request, Coupon $coupon): RedirectResponse
    {
        Gate::authorize('update', $coupon);

        $coupon->update($request->validated());

        return to_route('super_admin.coupons.show', $coupon)->with('success', __('Coupon updated.'));
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        Gate::authorize('delete', $coupon);

        // Past orders keep their coupon_code and discount amounts.
        $coupon->delete();

        return to_route('super_admin.coupons.index')->with('success', __('Coupon deleted.'));
    }

    /**
     * active | scheduled | expired | used_up | inactive
     */
    private function status(Coupon $coupon): string
    {
        return match (true) {
            ! $coupon->is_active => 'inactive',
            $coupon->starts_at?->isFuture() ?? false => 'scheduled',
            $coupon->expires_at?->isPast() ?? false => 'expired',
            $coupon->isUsedUp(isset($coupon->uses) ? (int) $coupon->uses : null) => 'used_up',
            default => 'active',
        };
    }
}
