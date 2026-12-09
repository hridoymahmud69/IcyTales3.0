<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SuperAdmin\Concerns\ListsResources;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Inbox for the storefront Contact form. Opening a message marks it read.
 */
class ContactMessageController extends Controller
{
    use ListsResources;

    public function index(Request $request): Response
    {
        Gate::authorize('viewAny', ContactMessage::class);

        $filters = [
            ...$this->listFilters($request, ['created_at', 'email']),
            'state' => in_array($request->query('state'), ['unread', 'read'], true) ? $request->query('state') : '',
        ];

        $query = ContactMessage::query()
            ->when($filters['search'], fn (Builder $q, string $term) => $q->where(fn (Builder $inner) => $inner
                ->where('email', 'like', "%{$term}%")
                ->orWhere('message', 'like', "%{$term}%")
                ->orWhereRaw("concat(first_name, ' ', last_name) like ?", ["%{$term}%"])))
            ->when($filters['state'] === 'unread', fn (Builder $q) => $q->unread())
            ->when($filters['state'] === 'read', fn (Builder $q) => $q->whereNotNull('read_at'));

        $messages = $this->applySort($query, $filters, fn (Builder $q) => $q->latest('id'))
            ->paginate($filters['per_page'])
            ->withQueryString()
            ->through(fn (ContactMessage $message) => [
                ...$message->only(['id', 'email']),
                'sender' => $message->senderName(),
                'excerpt' => Str::limit(preg_replace('/\s+/', ' ', $message->message), 90),
                'unread' => $message->read_at === null,
                'received_at' => $message->created_at?->format('M j, Y H:i'),
            ]);

        return Inertia::render('SuperAdmin/Message/Index', [
            'messages' => $messages,
            'filters' => $filters,
            'unreadCount' => ContactMessage::unread()->count(),
        ]);
    }

    public function show(ContactMessage $message): Response
    {
        Gate::authorize('view', $message);

        $message->markAsRead();

        return Inertia::render('SuperAdmin/Message/Show', [
            'message' => [
                ...$message->only(['id', 'first_name', 'last_name', 'email', 'phone', 'message']),
                'sender' => $message->senderName(),
                'received_at' => $message->created_at?->format('M j, Y H:i'),
                'read_at' => $message->read_at?->format('M j, Y H:i'),
            ],
        ]);
    }

    public function markUnread(ContactMessage $message): RedirectResponse
    {
        Gate::authorize('update', $message);

        $message->markAsUnread();

        return to_route('super_admin.messages.index')->with('success', __('Message marked as unread.'));
    }

    public function destroy(ContactMessage $message): RedirectResponse
    {
        Gate::authorize('delete', $message);

        $message->delete();

        return to_route('super_admin.messages.index')->with('success', __('Message deleted.'));
    }
}
