<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\ListsResources;
use App\Models\ContactMessage;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Newsletter subscribers (from the storefront signup forms): list, details,
 * delete and CSV export. Subscribers are never created from the admin.
 */
class NewsletterSubscriberController extends Controller
{
    use ListsResources;

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', NewsletterSubscriber::class);

        $filters = $this->listFilters($request, ['email', 'created_at']);

        return Inertia::render('SuperAdmin/Subscriber/Index', [
            'subscribers' => $this->applySort($this->search($filters['search']), $filters, fn (Builder $q) => $q->latest('id'))
                ->paginate($filters['per_page'])
                ->withQueryString()
                ->through(fn (NewsletterSubscriber $subscriber) => [
                    'id' => $subscriber->id,
                    'email' => $subscriber->email,
                    'subscribed_at' => $subscriber->created_at?->format('M j, Y H:i'),
                ]),
            'filters' => $filters,
            'total' => NewsletterSubscriber::count(),
        ]);
    }

    public function show(NewsletterSubscriber $subscriber): Response
    {
        Gate::authorize('view', $subscriber);

        return Inertia::render('SuperAdmin/Subscriber/Show', [
            'subscriber' => [
                'id' => $subscriber->id,
                'email' => $subscriber->email,
                'subscribed_at' => $subscriber->created_at?->format('M j, Y H:i'),
            ],
            // What else this email has done in the shop.
            'orders' => Order::where('email', $subscriber->email)->latest('id')->limit(10)
                ->get(['id', 'number', 'status', 'total', 'created_at'])
                ->map(fn (Order $order) => [
                    ...$order->only(['id', 'number', 'status', 'total']),
                    'placed_at' => $order->created_at?->format('M j, Y H:i'),
                ]),
            'messages' => ContactMessage::where('email', $subscriber->email)->latest('id')->limit(10)
                ->get(['id', 'message', 'read_at', 'created_at'])
                ->map(fn (ContactMessage $message) => [
                    'id' => $message->id,
                    'excerpt' => str($message->message)->squish()->limit(80)->toString(),
                    'unread' => $message->read_at === null,
                    'received_at' => $message->created_at?->format('M j, Y H:i'),
                ]),
            'statuses' => Order::STATUSES,
        ]);
    }

    public function destroy(NewsletterSubscriber $subscriber): RedirectResponse
    {
        Gate::authorize('delete', $subscriber);

        $subscriber->delete();

        return to_route('super_admin.subscribers.index')->with('success', __('Subscriber removed.'));
    }

    /**
     * Download the (searched) list as CSV, streamed so large lists don't load into memory.
     */
    public function export(Request $request): StreamedResponse
    {
        Gate::authorize('viewAny', NewsletterSubscriber::class);

        $query = $this->search(trim((string) $request->query('search', '')))->orderBy('id');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['email', 'subscribed_at']);

            $query->lazyById(500)->each(fn (NewsletterSubscriber $subscriber) => fputcsv($out, [
                self::csvSafe($subscriber->email),
                $subscriber->created_at?->toDateTimeString(),
            ]));

            fclose($out);
        }, 'subscribers-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Stop spreadsheet apps from running a cell as a formula (CSV injection).
     */
    public static function csvSafe(string $value): string
    {
        return in_array($value[0] ?? '', ['=', '+', '-', '@', "\t", "\r"], true) ? "'".$value : $value;
    }

    private function search(string $term): Builder
    {
        return NewsletterSubscriber::query()
            ->when($term, fn (Builder $q) => $q->where('email', 'like', "%{$term}%"));
    }
}
