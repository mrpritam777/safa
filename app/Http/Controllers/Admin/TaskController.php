<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\TaskCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with('category');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $tasks = $query->latest()->paginate(15)->withQueryString();
        $categories = TaskCategory::all();

        return view('admin.tasks.index', compact('tasks', 'categories'));
    }

    public function create()
    {
        $categories = TaskCategory::all();
        return view('admin.tasks.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateTask($request);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::lower(Str::random(5));
        $validated['featured'] = $request->boolean('featured');
        $validated['status'] = $request->boolean('is_active') ? 'active' : 'inactive';

        Task::create($validated);

        return redirect()->route('admin.tasks.index')->with('success', 'Task created successfully.');
    }

    public function edit(Task $task)
    {
        $categories = TaskCategory::all();
        return view('admin.tasks.form', compact('task', 'categories'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $this->validateTask($request);
        $validated['featured'] = $request->boolean('featured');
        $validated['status'] = $request->boolean('is_active') ? 'active' : 'inactive';

        $task->update($validated);

        return redirect()->route('admin.tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return back()->with('success', 'Task deleted.');
    }

    public function approve(Task $task)
    {
        abort_if($task->user_id === null, 403, 'Only customer tasks require approval.');

        if ($task->status !== 'pending') {
            return back()->with('error', 'This task is not awaiting approval.');
        }

        $task->update(['status' => 'active', 'rejection_reason' => null]);

        \App\Models\Notification::create([
            'user_id' => $task->user_id,
            'title' => 'Task Approved',
            'message' => "Your task \"{$task->title}\" has been approved and is now live.",
            'type' => 'task',
            'link' => route('customer.tasks.show', $task),
        ]);

        return back()->with('success', 'Task approved and published.');
    }

    public function reject(Request $request, Task $task)
    {
        abort_if($task->user_id === null, 403, 'Only customer tasks require approval.');

        $request->validate(['reason' => ['required', 'string', 'max:1000']]);

        if ($task->status !== 'pending') {
            return back()->with('error', 'This task is not awaiting approval.');
        }

        $owner = \App\Models\User::find($task->user_id);
        if ($owner) {
            app(\App\Services\WalletService::class)->refundTask($owner, (float) $task->total_cost, $task, 'Task rejected by admin.');
        }

        $task->update(['status' => 'rejected', 'rejection_reason' => $request->reason]);

        \App\Models\Notification::create([
            'user_id' => $task->user_id,
            'title' => 'Task Rejected',
            'message' => "Your task \"{$task->title}\" was rejected. Reason: {$request->reason}. Your payment was refunded.",
            'type' => 'task',
            'link' => route('customer.tasks.index'),
        ]);

        return back()->with('success', 'Task rejected and payment refunded.');
    }

    private function validateTask(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:task_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'reward' => ['required', 'numeric', 'min:0.01'],
            'estimated_time' => ['required', 'integer', 'min:1', 'max:1440'],
            'difficulty' => ['required', 'in:easy,medium,hard'],
            'expiry_date' => ['nullable', 'date'],
            'instructions' => ['required', 'string'],
            'verification_method' => ['required', 'in:screenshot,username,auto,manual'],
            'external_link' => ['nullable', 'url'],
            'total_slots' => ['nullable', 'integer', 'min:0'],
        ], [
            'verification_method.required' => 'Please select a verification method.',
        ]);
    }
}
