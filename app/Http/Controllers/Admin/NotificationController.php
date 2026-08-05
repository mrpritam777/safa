<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $query = Notification::with('user');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $notifications = $query->latest()->paginate(20)->withQueryString();
        return view('admin.notifications.index', compact('notifications'));
    }

    public function send(Request $request)
    {
        $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'type' => ['required', 'in:info,task,withdrawal,deposit,bonus,system'],
            'link' => ['nullable', 'string', 'max:500'],
            'audience' => ['required', 'in:all,active,all_users'],
        ]);

        $query = User::where('role', 'user');
        if ($request->audience === 'active') {
            $query->where('status', 'active');
        }

        $users = $query->get();
        $count = 0;

        foreach ($users->chunk(500) as $chunk) {
            $rows = $chunk->map(fn ($user) => [
                'user_id' => $user->id,
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
                'link' => $request->link,
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ])->toArray();

            Notification::insert($rows);
            $count += count($rows);
        }

        return back()->with('success', "Notification sent to {$count} user(s).");
    }

    public function destroy(Notification $notification)
    {
        $notification->delete();
        return back()->with('success', 'Notification deleted.');
    }
}
