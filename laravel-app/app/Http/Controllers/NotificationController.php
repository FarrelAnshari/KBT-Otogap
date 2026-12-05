<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = AppNotification::where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(15);

        $unreadCount = AppNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->count();

        return view('dashboard.notifications', compact('notifications', 'unreadCount'));
    }

    public function markRead($id)
    {
        $notification = AppNotification::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if (!$notification->read_at) {
            $notification->update(['read_at' => now()]);
        }

        if ($notification->link) {
            return redirect($notification->link);
        }

        return redirect()->route('notifications.index');
    }

    public function markAllRead(Request $request)
    {
        AppNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json(['unread_count' => 0]);
        }

        return back()->with('success', 'Semua notifikasi ditandai telah dibaca.');
    }

    public function poll(): JsonResponse
    {
        $userId = auth()->id();

        $unreadCount = AppNotification::where('user_id', $userId)
            ->whereNull('read_at')
            ->count();

        $items = AppNotification::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->take(8)
            ->get()
            ->map(fn (AppNotification $n) => [
                'id' => $n->id,
                'type' => $n->type,
                'title' => $n->title,
                'message' => Str::limit($n->message, 90),
                'link' => $n->link,
                'is_unread' => $n->read_at === null,
                'time_ago' => $n->created_at?->diffForHumans() ?? 'Baru saja',
                'read_url' => route('notifications.read', $n->id),
            ])
            ->values();

        return response()->json([
            'unread_count' => $unreadCount,
            'items' => $items,
        ]);
    }
}
