<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Show the user's/shelter's notifications.
     */
    public function index()
    {
        // Lazy cleanup: drop read notifications older than 30 days
        Notification::purgeOld();

        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        if (! $userId && ! $shelterId) {
            abort(403);
        }

        $notifications = Notification::forCurrentAuth()
            ->orderBy('read_at')        // unread (null) first
            ->latest()                   // then newest first
            ->take(100)
            ->get();

        return view('notifications', compact('notifications'));
    }

    /**
     * Mark ONE notification as read and redirect to its link (if any).
     */
    public function open(Notification $notification)
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        // Authorization: only the recipient can open
        $owns = ($notification->recipient_type === 'user'    && $userId    && $notification->recipient_id === $userId)
             || ($notification->recipient_type === 'shelter' && $shelterId && $notification->recipient_id === $shelterId);

        if (! $owns) {
            abort(403);
        }

        if (! $notification->read_at) {
            $notification->update(['read_at' => now()]);
        }

        if ($notification->link) {
            return redirect($notification->link);
        }

        return redirect()->route('notifications');
    }

    /**
     * Mark all unread notifications as read.
     */
    public function markAllRead()
    {
        Notification::forCurrentAuth()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }

    /**
     * Delete a single notification.
     */
    public function destroy(Notification $notification)
    {
        $userId    = Auth::guard('web')->id();
        $shelterId = Auth::guard('shelter')->id();

        $owns = ($notification->recipient_type === 'user'    && $userId    && $notification->recipient_id === $userId)
             || ($notification->recipient_type === 'shelter' && $shelterId && $notification->recipient_id === $shelterId);

        if (! $owns) {
            abort(403);
        }

        $notification->delete();
        return back()->with('success', 'Notification deleted.');
    }

    /**
     * Delete ALL of the user's/shelter's notifications.
     */
    public function clearAll()
    {
        Notification::forCurrentAuth()->delete();
        return back()->with('success', 'All notifications cleared.');
    }
}