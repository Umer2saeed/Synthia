<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 10;

        $paginator = $user->notifications()
            ->latest()
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'has_more'     => $paginator->hasMorePages(),
            'next_page'    => $paginator->hasMorePages() ? $page + 1 : null,
            'items'        => $paginator->getCollection()->map(fn (DatabaseNotification $n) => $this->format($n))->values(),
        ]);
    }

    public function markAsRead(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()->notifications()->whereKey($id)->firstOrFail();

        if ($notification->unread()) {
            $notification->markAsRead();
        }

        return response()->json([
            'success'      => true,
            'read_at'      => $notification->read_at?->toIso8601String(),
            'unread_count' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    public function markAsUnread(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()->notifications()->whereKey($id)->firstOrFail();

        if ($notification->read()) {
            $notification->markAsUnread();
        }

        return response()->json([
            'success'      => true,
            'read_at'      => null,
            'unread_count' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->json([
            'success'      => true,
            'unread_count' => 0,
        ]);
    }

    public function destroy(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()->notifications()->whereKey($id)->firstOrFail();
        $notification->delete();

        return response()->json([
            'success'      => true,
            'unread_count' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    private function format(DatabaseNotification $n): array
    {
        $data = is_array($n->data) ? $n->data : [];

        return [
            'id'            => $n->id,
            'type'          => $data['type'] ?? 'general',
            'title'         => $data['title'] ?? '',
            'body'          => $data['body'] ?? '',
            'url'           => $data['url'] ?? '/',
            'avatar'        => $data['avatar'] ?? null,
            'actor_name'    => $data['actor_name'] ?? config('app.name', 'Synthia'),
            'pending_count' => $data['pending_count'] ?? null,
            'show_toast'    => $data['show_toast'] ?? true,
            'read_at'       => $n->read_at?->toIso8601String(),
            'created_at'    => $n->created_at?->toIso8601String(),
            'time_ago'      => $n->created_at?->diffForHumans(),
            'is_today'      => $n->created_at?->isToday() ?? true,
        ];
    }
}
