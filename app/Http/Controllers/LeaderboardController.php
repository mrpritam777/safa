<?php

namespace App\Http\Controllers;

use App\Models\TaskSubmission;
use App\Models\User;

class LeaderboardController extends Controller
{
    public function index()
    {
        $period = request()->get('period', 'all');

        $earners = User::where('role', 'user')
            ->where('total_earned', '>', 0)
            ->orderByDesc('total_earned')
            ->limit(20)
            ->get()
            ->map(function ($user, $i) {
                $user->rank = $i + 1;
                return $user;
            });

        $topTasks = User::where('role', 'user')
            ->where('tasks_completed', '>', 0)
            ->orderByDesc('tasks_completed')
            ->limit(20)
            ->get()
            ->map(function ($user, $i) {
                $user->rank = $i + 1;
                return $user;
            });

        $topReferrers = User::where('role', 'user')
            ->withCount('referredUsers')
            ->having('referred_users_count', '>', 0)
            ->orderByDesc('referred_users_count')
            ->limit(20)
            ->get()
            ->map(function ($user, $i) {
                $user->rank = $i + 1;
                return $user;
            });

        $weekStart = now()->startOfWeek();
        $weeklyEarners = TaskSubmission::where('status', 'approved')
            ->where('reviewed_at', '>=', $weekStart)
            ->with('user')
            ->get()
            ->groupBy('user_id')
            ->map(function ($group) {
                return [
                    'user' => $group->first()->user,
                    'total' => $group->sum(fn ($s) => $s->task->reward),
                ];
            })
            ->sortByDesc('total')
            ->take(10)
            ->values()
            ->map(function ($item, $i) {
                $item['rank'] = $i + 1;
                return $item;
            });

        $monthStart = now()->startOfMonth();
        $monthlyEarners = TaskSubmission::where('status', 'approved')
            ->where('reviewed_at', '>=', $monthStart)
            ->with('user')
            ->get()
            ->groupBy('user_id')
            ->map(function ($group) {
                return [
                    'user' => $group->first()->user,
                    'total' => $group->sum(fn ($s) => $s->task->reward),
                ];
            })
            ->sortByDesc('total')
            ->take(10)
            ->values()
            ->map(function ($item, $i) {
                $item['rank'] = $i + 1;
                return $item;
            });

        return view('leaderboard.index', compact('earners', 'topTasks', 'topReferrers', 'weeklyEarners', 'monthlyEarners'));
    }
}
