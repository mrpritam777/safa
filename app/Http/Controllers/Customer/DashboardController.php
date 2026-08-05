<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Task;
use App\Models\TaskSubmission;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $taskQuery = Task::where('user_id', $user->id);

        $stats = [
            'balance' => $user->availableBalance(),
            'total_tasks' => (clone $taskQuery)->count(),
            'active_tasks' => (clone $taskQuery)->where('status', 'active')->count(),
            'pending_tasks' => (clone $taskQuery)->where('status', 'pending')->count(),
            'completed_tasks' => (clone $taskQuery)->where('status', 'completed')->count(),
            'total_spent' => (clone $taskQuery)->sum('budget_spent'),
            'remaining_budget' => (clone $taskQuery)->get()->sum(fn ($t) => $t->remainingBudget()),
            'participants' => TaskSubmission::whereIn('task_id', $taskQuery->pluck('id'))->count(),
        ];

        $taskIds = $taskQuery->pluck('id');

        $last14 = collect();
        for ($i = 13; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $last14->push([
                'date' => now()->subDays($i)->format('d M'),
                'participants' => TaskSubmission::whereIn('task_id', $taskIds)
                    ->where('task_submissions.status', 'approved')
                    ->whereDate('task_submissions.reviewed_at', $date)
                    ->count(),
                'spent' => (float) TaskSubmission::whereIn('task_id', $taskIds)
                    ->where('task_submissions.status', 'approved')
                    ->join('tasks', 'task_submissions.task_id', '=', 'tasks.id')
                    ->whereDate('task_submissions.reviewed_at', $date)
                    ->sum('tasks.reward'),
            ]);
        }

        $recentTasks = Task::with('category')->where('user_id', $user->id)->latest()->take(5)->get();
        $recentSubmissions = TaskSubmission::with(['task', 'user'])
            ->whereIn('task_id', $taskIds)->latest()->take(6)->get();
        $transactions = Transaction::where('user_id', $user->id)->latest()->take(8)->get();
        $notifications = Notification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)->orWhereNull('user_id');
        })->latest()->take(5)->get();

        return view('customer.dashboard', compact('user', 'stats', 'last14', 'recentTasks', 'recentSubmissions', 'transactions', 'notifications'));
    }

    public function pending()
    {
        return view('customer.pending');
    }
}
