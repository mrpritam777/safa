<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = Notification::where(function ($q) {
            $q->where('user_id', Auth::id())->orWhereNull('user_id');
        })->latest()->paginate(20);

        return view('customer.notifications', compact('notifications'));
    }

    public function unreadCount()
    {
        $count = Notification::where(function ($q) {
            $q->where('user_id', Auth::id())->orWhereNull('user_id');
        })->where('is_read', false)->count();

        return response()->json(['count' => $count]);
    }

    public function markRead($id)
    {
        Notification::where('id', $id)->where(function ($q) {
            $q->where('user_id', Auth::id())->orWhereNull('user_id');
        })->update(['is_read' => true]);

        return back();
    }

    public function markAllRead()
    {
        Notification::where(function ($q) {
            $q->where('user_id', Auth::id())->orWhereNull('user_id');
        })->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
