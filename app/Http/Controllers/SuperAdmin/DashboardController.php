<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Shop at a glance. Each block is only sent to admins allowed to open its screen.
     */
    public function index(Request $request): Response
    {
        /** @var User $admin */
        $admin = $request->user('admin');
        $can = fn (string $permission) => $admin->checkPermissionTo($permission, 'admin');

        return Inertia::render('SuperAdmin/Dashboard', [
            'sales' => $can('manage orders') ? $this->sales() : null,
            'customers' => $can('manage customers') ? $this->customers() : null,
            'statuses' => Order::STATUSES,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function sales(): array
    {
        $month = now()->startOfMonth();

        return [
            'orders_today' => Order::where('created_at', '>=', today())->count(),
            'orders_month' => Order::where('created_at', '>=', $month)->count(),
            'revenue_month' => (float) Order::countsTowardsRevenue()->where('created_at', '>=', $month)->sum('total'),
            'pending' => Order::where('status', Order::STATUS_PENDING)->count(),
            'latest' => Order::latest('id')->limit(5)
                ->get(['id', 'number', 'status', 'first_name', 'last_name', 'total', 'created_at'])
                ->map(fn (Order $order) => [
                    ...$order->only(['id', 'number', 'status', 'total']),
                    'customer' => $order->customerName(),
                    'placed_at' => $order->created_at?->format('M j, H:i'),
                ]),
        ];
    }

    /**
     * @return array<string, int>
     */
    private function customers(): array
    {
        return [
            'unread_messages' => ContactMessage::unread()->count(),
            'subscribers' => NewsletterSubscriber::count(),
            'subscribers_month' => NewsletterSubscriber::where('created_at', '>=', now()->startOfMonth())->count(),
        ];
    }
}
