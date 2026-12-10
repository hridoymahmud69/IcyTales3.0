<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\ListsResources;
use App\Http\Requests\SuperAdmin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Notifications\OrderStatusChanged;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Orders come from the storefront checkout: the admin lists them, opens one
 * and moves it through its statuses. There is no create/edit form.
 */
class OrderController extends Controller
{
    use ListsResources;

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', Order::class);

        $filters = [
            ...$this->listFilters($request, ['number', 'total', 'created_at']),
            'status' => array_key_exists((string) $request->query('status'), Order::STATUSES) ? $request->query('status') : '',
            'from' => $this->date($request->query('from')),
            'to' => $this->date($request->query('to')),
        ];

        $query = Order::query()
            ->when($filters['search'], fn (Builder $q, string $term) => $q->where(fn (Builder $inner) => $inner
                ->where('number', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%")
                ->orWhereRaw("concat(first_name, ' ', last_name) like ?", ["%{$term}%"])))
            ->when($filters['status'], fn (Builder $q, string $status) => $q->where('status', $status))
            ->when($filters['from'], fn (Builder $q, string $from) => $q->where('created_at', '>=', Carbon::parse($from)->startOfDay()))
            ->when($filters['to'], fn (Builder $q, string $to) => $q->where('created_at', '<=', Carbon::parse($to)->endOfDay()));

        // Totals of everything the filters match (not just this page); cancelled orders earn nothing.
        $summary = [
            'count' => (clone $query)->count(),
            'revenue' => (float) (clone $query)->countsTowardsRevenue()->sum('total'),
        ];

        $orders = $this->applySort($query, $filters, fn (Builder $q) => $q->latest('id'))
            ->withCount('items')
            ->paginate($filters['per_page'], ['id', 'number', 'status', 'payment_status', 'first_name', 'last_name', 'email', 'total', 'created_at'])
            ->withQueryString()
            ->through(fn (Order $order) => [
                ...$order->only(['id', 'number', 'status', 'payment_status', 'email', 'total', 'items_count']),
                'customer' => $order->customerName(),
                'placed_at' => $order->created_at?->format('M j, Y H:i'),
            ]);

        return Inertia::render('SuperAdmin/Order/Index', [
            'orders' => $orders,
            'filters' => $filters,
            'summary' => $summary,
            'statuses' => Order::STATUSES,
            'paymentStatuses' => Order::PAYMENT_STATUSES,
        ]);
    }

    public function show(Order $order): Response
    {
        Gate::authorize('view', $order);

        $order->load('items');

        return Inertia::render('SuperAdmin/Order/Show', [
            'order' => [
                ...$order->only([
                    'id', 'number', 'status', 'payment_method', 'payment_status', 'transaction_id', 'payment_details', 'first_name', 'last_name', 'email', 'phone',
                    'address', 'city', 'state', 'postcode', 'country', 'notes', 'coupon_code',
                    'subtotal', 'discount', 'shipping', 'total',
                ]),
                'customer' => $order->customerName(),
                'placed_at' => $order->created_at?->format('M j, Y H:i'),
                'paid_at' => $order->paid_at?->format('M j, Y H:i'),
                'updated_at' => $order->updated_at?->format('M j, Y H:i'),
                // Earlier orders from the same email, for context.
                'previous_orders' => Order::where('email', $order->email)->whereKeyNot($order->id)->count(),
                'items' => $order->items->map(fn (OrderItem $item) => $item->only([
                    'id', 'product_id', 'product_name', 'product_image', 'color', 'size',
                    'unit_price', 'quantity', 'line_total',
                ])),
            ],
            'statuses' => Order::STATUSES,
            'paymentMethods' => Order::PAYMENT_METHODS,
            'paymentStatuses' => Order::PAYMENT_STATUSES,
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        Gate::authorize('update', $order);

        $order->update(['status' => $request->validated('status')]);

        // The customer hears about every real change (choosing the same status sends nothing).
        $emailed = $order->wasChanged('status');
        if ($emailed) {
            Notification::route('mail', $order->email)->notify(new OrderStatusChanged($order));
        }

        return back()->with('success', __($emailed ? 'Order :number is now :status. The customer has been emailed.' : 'Order :number is now :status.', [
            'number' => $order->number,
            'status' => strtolower(Order::STATUSES[$order->status]),
        ]));
    }

    /**
     * A valid Y-m-d date from the query string, or ''.
     */
    private function date(mixed $value): string
    {
        return is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) && strtotime($value) !== false
            ? $value
            : '';
    }
}
