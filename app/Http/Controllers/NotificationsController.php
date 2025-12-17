<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationsController extends Controller
{
    /**
     * Get unread count for current user.
     */
    public function unreadCount()
    {
        try {
            $count = auth()->user()->notifications()
                ->whereNull('read_at')
                ->count();

            return response()->json(['unread_count' => $count]);
        } catch (\Exception $e) {
            \Log::error('Error fetching unread count: ' . $e->getMessage());
            return response()->json(['unread_count' => 0]);
        }
    }

    /**
     * Get recent notifications for current user (limited to 10).
     */
    public function recent()
    {
        try {
            $notifications = auth()->user()->notifications()
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get()
                ->map(function ($notif) {
                    return [
                        'id' => $notif->id,
                        'type' => $notif->type,
                        'title' => $notif->title,
                        'message' => $notif->message,
                        'data' => $notif->data,
                        'read_at' => $notif->read_at,
                        'is_read' => $notif->isRead(),
                        'created_at' => $notif->created_at ? $notif->created_at->diffForHumans() : null,
                    ];
                });

            return response()->json($notifications);
        } catch (\Exception $e) {
            \Log::error('Error fetching notifications: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load notifications'], 500);
        }
    }

    /**
     * Mark a notification as read.
     */
    public function markRead(Request $request, $id)
    {
        $notification = Notification::findOrFail($id);

        // Ensure user owns this notification
        if ($notification->user_id !== auth()->id()) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'Unauthorized'], 403);
            }
            return back()->with('error', 'Unauthorized');
        }

        $notification->update(['read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'is_read' => true]);
        }

        return back()->with('success', 'Notification marked as read');
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllRead(Request $request)
    {
        auth()->user()->notifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'All notifications marked as read');
    }

    /**
     * Display all notifications page.
     */
    public function index()
    {
        $notifications = auth()->user()->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('notifications.index', compact('notifications'));
    }
}
