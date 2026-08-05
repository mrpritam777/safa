<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = \App\Models\Notification::where(function ($q) {
            $q->where('user_id', Auth::id())->orWhereNull('user_id');
        })->latest()->paginate(20);

        return view('notifications.index', compact('notifications'));
    }

    public function unreadCount()
    {
        $count = \App\Models\Notification::where(function ($q) {
            $q->where('user_id', Auth::id())->orWhereNull('user_id');
        })->where('is_read', false)->count();

        return response()->json(['count' => $count]);
    }

    public function markAllRead()
    {
        \App\Models\Notification::where(function ($q) {
            $q->where('user_id', Auth::id())->orWhereNull('user_id');
        })->where('is_read', false)->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }

    public function markRead(Request $request)
    {
        $notification = \App\Models\Notification::findOrFail($request->id);
        $notification->update(['is_read' => true]);

        if ($notification->link) {
            return redirect($notification->link);
        }
        return back();
    }
}
