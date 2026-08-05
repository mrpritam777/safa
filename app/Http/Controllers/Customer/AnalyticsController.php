<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\TaskSubmission;
use Illuminate\Support\Facades\Auth;

class AnalyticsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $tasks = Task::with('category')->where('user_id', $user->id)->get();
        $taskIds = $tasks->pluck('id');

        // Daily participants (last 14 days)
        $daily = collect();
        for ($i = 13; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $daily->push([
                'date' => now()->subDays($i)->format('d M'),
                'participants' => TaskSubmission::whereIn('task_id', $taskIds)
                    ->where('task_submissions.status', 'approved')
                    ->whereDate('task_submissions.reviewed_at', $date)
                    ->join('tasks', 'task_submissions.task_id', '=', 'tasks.id')
                    ->count(),
                'spent' => (float) TaskSubmission::whereIn('task_id', $taskIds)
                    ->where('task_submissions.status', 'approved')
                    ->join('tasks', 'task_submissions.task_id', '=', 'tasks.id')
                    ->whereDate('task_submissions.reviewed_at', $date)
                    ->sum('tasks.reward'),
            ]);
        }

        $totalBudget = $tasks->sum('budget');
        $totalSpent = $tasks->sum('budget_spent');
        $remaining = $totalBudget - $totalSpent;
        $totalApproved = TaskSubmission::whereIn('task_id', $taskIds)->where('status', 'approved')->count();
        $totalSubmissions = TaskSubmission::whereIn('task_id', $taskIds)->count();
        $completionRate = $totalSubmissions > 0 ? round($totalApproved / $totalSubmissions * 100, 1) : 0;

        // Per-task performance
        $taskPerformance = $tasks->map(function ($task) {
            $subs = TaskSubmission::where('task_id', $task->id);
            $approved = (clone $subs)->where('status', 'approved')->count();
            $total = (clone $subs)->count();
            return [
                'title' => $task->title,
                'reward' => (float) $task->reward,
                'participants' => $approved,
                'submissions' => $total,
                'completion' => $total > 0 ? round($approved / $total * 100, 1) : 0,
                'spent' => (float) $task->budget_spent,
                'budget' => (float) $task->budget,
            ];
        })->sortByDesc('spent')->values();

        // Platform (category) performance
        $platformPerformance = $tasks->groupBy(fn ($t) => $t->category?->name ?? 'Other')->map(function ($group, $name) {
            return [
                'name' => $name,
                'tasks' => $group->count(),
                'spent' => $group->sum('budget_spent'),
                'budget' => $group->sum('budget'),
            ];
        })->sortByDesc('spent')->values();

        $topTasks = $taskPerformance->take(5);

        return view('customer.analytics', compact(
            'user', 'tasks', 'daily', 'totalBudget', 'totalSpent', 'remaining',
            'totalApproved', 'totalSubmissions', 'completionRate',
            'taskPerformance', 'topTasks', 'platformPerformance'
        ));
    }
}
