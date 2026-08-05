<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use App\Models\Task;
use App\Models\TaskSubmission;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $pendingReward = TaskSubmission::where('task_submissions.user_id', $user->id)->where('task_submissions.status', 'pending')
            ->join('tasks', 'tasks.id', '=', 'task_submissions.task_id')
            ->sum('tasks.reward');

        $transactions = Transaction::where('user_id', $user->id)->latest()->take(8)->get();
        $notifications = \App\Models\Notification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhereNull('user_id');
        })->latest()->take(5)->get();

        $recentSubmissions = TaskSubmission::with('task.category')
            ->where('user_id', $user->id)->latest()->take(5)->get();

        $last7 = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $last7->push([
                'date' => $date,
                'earned' => Transaction::where('user_id', $user->id)
                    ->where('direction', 'credit')
                    ->whereDate('created_at', $date)
                    ->sum('amount'),
                'spent' => Transaction::where('user_id', $user->id)
                    ->where('direction', 'debit')
                    ->whereDate('created_at', $date)
                    ->sum('amount'),
            ]);
        }

        $taskTypeBreakdown = TaskSubmission::with('task.category')
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->get()
            ->groupBy('task.category.name')
            ->map(fn ($items) => $items->sum(fn ($i) => $i->task->reward))
            ->sortDesc()
            ->take(6);

        return view('dashboard.index', compact('user', 'pendingReward', 'transactions', 'notifications', 'recentSubmissions', 'last7', 'taskTypeBreakdown'));
    }
}
