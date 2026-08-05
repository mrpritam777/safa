<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskCategory;
use App\Models\TaskSubmission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with('category')->where('status', 'active');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        $sort = $request->get('sort', 'latest');
        $query = match ($sort) {
            'reward' => $query->orderByDesc('reward'),
            'reward_asc' => $query->orderBy('reward'),
            'time' => $query->orderBy('estimated_time'),
            default => $query->latest(),
        };

        $tasks = $query->paginate(12)->withQueryString();
        $categories = TaskCategory::where('status', true)->orderBy('sort_order')->get();

        $submittedIds = Auth::check()
            ? TaskSubmission::where('user_id', Auth::id())->pluck('task_id')->toArray()
            : [];

        $user = Auth::user();

        return view('tasks.index', compact('tasks', 'categories', 'submittedIds', 'user', 'sort'));
    }

    public function show(Task $task)
    {
        if ($task->status !== 'active') {
            return redirect()->route('tasks.index')->with('error', 'This task is no longer active.');
        }

        $submission = Auth::check()
            ? TaskSubmission::where('task_id', $task->id)->where('user_id', Auth::id())->first()
            : null;

        $relatedTasks = Task::where('category_id', $task->category_id)
            ->where('id', '!=', $task->id)
            ->where('status', 'active')
            ->latest()
            ->take(4)
            ->get();

        return view('tasks.show', compact('task', 'submission', 'relatedTasks'));
    }

    public function submit(Request $request, Task $task)
    {
        if ($task->status !== 'active') {
            return back()->with('error', 'This task is no longer active.');
        }

        $existing = TaskSubmission::where('task_id', $task->id)->where('user_id', Auth::id())->first();

        if ($existing && !in_array($existing->status, ['resubmit', 'rejected'])) {
            return back()->with('error', 'You have already submitted this task.');
        }

        // Enforce maximum daily participants for customer tasks.
        if ($task->isCustomerTask() && $task->max_daily_participants) {
            $todayCount = TaskSubmission::where('task_id', $task->id)
                ->whereDate('created_at', today())
                ->count();
            if ($todayCount >= $task->max_daily_participants) {
                return back()->with('error', 'This task has reached its daily participant limit. Try again tomorrow.');
            }
        }

        $rules = ['proof_text' => ['nullable', 'string', 'max:2000']];

        if ($task->verification_method === 'username') {
            $rules['username'] = ['required', 'string', 'max:255'];
        }

        if ($task->screenshot_required && in_array($task->verification_method, ['screenshot', 'manual'])) {
            $rules['screenshot'] = ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'];
        }

        $validated = $request->validate($rules, [
            'screenshot.required' => 'Please upload a screenshot as proof.',
            'screenshot.image' => 'The proof must be a valid image.',
            'username.required' => 'Please provide your username for verification.',
        ]);

        $screenshotPath = null;
        if ($request->hasFile('screenshot')) {
            $screenshotPath = $request->file('screenshot')->store('proofs', 'public');
        }

        if ($existing) {
            $existing->update([
                'proof_text' => $validated['proof_text'] ?? null,
                'username' => $validated['username'] ?? null,
                'screenshot_path' => $screenshotPath,
                'worker_note' => $request->worker_note,
                'admin_note' => null,
                'status' => 'pending',
                'reviewed_at' => null,
                'resubmission_count' => ($existing->resubmission_count ?? 0) + 1,
            ]);
            $submission = $existing;
        } else {
            $submission = TaskSubmission::create([
                'task_id' => $task->id,
                'user_id' => Auth::id(),
                'proof_text' => $validated['proof_text'] ?? null,
                'username' => $validated['username'] ?? null,
                'screenshot_path' => $screenshotPath,
                'status' => 'pending',
            ]);
        }

        // Move reward into pending balance
        $user = Auth::user();
        $user->pending_balance += $task->reward;
        $user->save();

        // Notify the customer that a worker submitted proof.
        if ($task->isCustomerTask() && $task->owner) {
            \App\Models\Notification::create([
                'user_id' => $task->owner->id,
                'title' => 'New Submission',
                'message' => "A worker submitted proof for \"{$task->title}\". Review it now.",
                'type' => 'task',
                'link' => route('customer.tasks.show', $task),
            ]);
        }

        // Auto-approve submissions when the customer enabled auto approval.
        if ($task->isCustomerTask() && $task->approval_mode === 'auto') {
            try {
                app(\App\Services\WalletService::class)->approveTaskSubmission($submission);
                return redirect()->route('tasks.my')->with('success', 'Task submitted and automatically approved! Reward credited.');
            } catch (\Exception $e) {
                return redirect()->route('tasks.my')->with('error', 'Task submitted but auto-approval failed: ' . $e->getMessage());
            }
        }

        return redirect()->route('tasks.my')->with('success', 'Task submitted successfully! Reward will be added after verification.');
    }

    public function mySubmissions(Request $request)
    {
        $query = TaskSubmission::with(['task.category'])
            ->where('user_id', Auth::id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $submissions = $query->latest()->paginate(12)->withQueryString();

        return view('tasks.my', compact('submissions'));
    }
}
