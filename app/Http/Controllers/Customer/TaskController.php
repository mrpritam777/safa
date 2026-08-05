<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Task;
use App\Models\TaskCategory;
use App\Models\TaskSubmission;
use App\Services\WalletService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = Task::with('category')->where('user_id', Auth::id());

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $tasks = $query->latest()->paginate(12)->withQueryString();

        return view('customer.tasks.index', compact('tasks'));
    }

    public function create()
    {
        $categories = TaskCategory::where('status', true)->orderBy('sort_order')->get();
        return view('customer.tasks.form', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $this->validateTask($request);

        $budget = round($data['reward'] * $data['total_slots'], 2);
        $feePercent = (float) setting('task_service_fee_percent', 10);
        $serviceFee = round($budget * $feePercent / 100, 2);
        $totalCost = round($budget + $serviceFee, 2);

        $user = Auth::user();
        if ($user->availableBalance() < $totalCost) {
            return back()->withInput($request->except('_token'))
                ->with('error', 'Insufficient wallet balance. Total cost is ' . money($totalCost) . ' but your balance is ' . money($user->availableBalance()) . '.');
        }

        $task = Task::create([
            'category_id' => $data['category_id'],
            'user_id' => $user->id,
            'title' => $data['title'],
            'slug' => Str::slug($data['title']) . '-' . Str::lower(Str::random(5)),
            'task_type' => $data['task_type'],
            'url' => $data['url'],
            'description' => $data['description'],
            'instructions' => $data['instructions'],
            'reward' => $data['reward'],
            'estimated_time' => $data['estimated_time'] ?? 5,
            'difficulty' => 'easy',
            'total_slots' => $data['total_slots'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'target_country' => $data['target_country'],
            'target_device' => $data['target_device'],
            'approval_mode' => $data['approval_mode'],
            'screenshot_required' => $request->boolean('screenshot_required'),
            'verification_method' => $request->boolean('screenshot_required') ? 'screenshot' : 'manual',
            'max_daily_participants' => $data['max_daily_participants'],
            'budget' => $budget,
            'budget_spent' => 0,
            'service_fee_percent' => $feePercent,
            'service_fee' => $serviceFee,
            'total_cost' => $totalCost,
            'featured' => false,
            'status' => 'pending',
        ]);

        try {
            app(WalletService::class)->payForTask($user, $task);
        } catch (Exception $e) {
            $task->delete();
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('customer.tasks.index')->with('success', 'Task created and submitted for admin approval.');
    }

    public function show(Task $task)
    {
        $this->authorizeTask($task);

        $submissions = TaskSubmission::with('user')->where('task_id', $task->id)->latest()->get();

        return view('customer.tasks.show', compact('task', 'submissions'));
    }

    public function edit(Task $task)
    {
        $this->authorizeTask($task);
        $categories = TaskCategory::where('status', true)->orderBy('sort_order')->get();
        return view('customer.tasks.form', compact('task', 'categories'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);
        $data = $this->validateTask($request, $editable = in_array($task->status, ['pending', 'rejected']));

        $fields = [
            'title' => $data['title'],
            'task_type' => $data['task_type'],
            'url' => $data['url'],
            'description' => $data['description'],
            'instructions' => $data['instructions'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'target_country' => $data['target_country'],
            'target_device' => $data['target_device'],
            'approval_mode' => $data['approval_mode'],
            'screenshot_required' => $request->boolean('screenshot_required'),
            'verification_method' => $request->boolean('screenshot_required') ? 'screenshot' : 'manual',
            'max_daily_participants' => $data['max_daily_participants'],
        ];

        if ($editable) {
            $budget = round($data['reward'] * $data['total_slots'], 2);
            $feePercent = (float) setting('task_service_fee_percent', 10);
            $serviceFee = round($budget * $feePercent / 100, 2);
            $totalCost = round($budget + $serviceFee, 2);
            $oldCost = (float) $task->total_cost;
            $diff = round($totalCost - $oldCost, 2);
            $user = Auth::user();

            if ($diff > 0 && $user->availableBalance() < $diff) {
                return back()->withInput($request->except('_token'))->with('error', 'Insufficient balance to cover the additional cost of ' . money($diff) . '.');
            }

            $fields = array_merge($fields, [
                'reward' => $data['reward'],
                'total_slots' => $data['total_slots'],
                'budget' => $budget,
                'budget_spent' => min((float) $task->budget_spent, $budget),
                'service_fee_percent' => $feePercent,
                'service_fee' => $serviceFee,
                'total_cost' => $totalCost,
            ]);

            if ($diff != 0) {
                if ($diff > 0) {
                    app(WalletService::class)->debit($user, $diff, [
                        'type' => 'task_cost',
                        'balance_type' => 'balance',
                        'description' => "Additional payment for updating \"{$task->title}\"",
                        'record' => true,
                        'reference_type' => 'task',
                        'reference_id' => $task->id,
                    ]);
                } else {
                    app(WalletService::class)->credit($user, abs($diff), [
                        'type' => 'task_refund',
                        'balance_type' => 'balance',
                        'description' => "Refund from updating \"{$task->title}\"",
                        'record' => true,
                        'reference_type' => 'task',
                        'reference_id' => $task->id,
                    ]);
                }
            }
        }

        $task->update($fields);

        return redirect()->route('customer.tasks.index')->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $this->authorizeTask($task);

        if ($task->status === 'completed') {
            return back()->with('error', 'Completed tasks cannot be deleted.');
        }

        $refund = $task->remainingBudget();

        // Refund remaining budget plus full cost for pending/rejected tasks.
        if (in_array($task->status, ['pending', 'rejected'])) {
            $refund = (float) $task->total_cost;
        }

        if ($refund > 0) {
            app(WalletService::class)->refundTask(Auth::user(), $refund, $task, 'Task deleted.');
        }

        $task->delete();

        return redirect()->route('customer.tasks.index')->with('success', 'Task deleted' . ($refund > 0 ? ' and ' . money($refund) . ' refunded to your wallet.' : '.'));
    }

    public function pause(Task $task)
    {
        $this->authorizeTask($task);
        if (!in_array($task->status, ['active', 'pending'])) {
            return back()->with('error', 'This task cannot be paused.');
        }
        $task->update(['status' => 'paused']);
        return back()->with('success', 'Task paused. It will no longer accept participants.');
    }

    public function resume(Task $task)
    {
        $this->authorizeTask($task);
        if ($task->status !== 'paused') {
            return back()->with('error', 'This task is not paused.');
        }
        if ($task->end_date && $task->end_date->isPast()) {
            return back()->with('error', 'This task has passed its end date.');
        }
        $task->update(['status' => 'active']);
        return back()->with('success', 'Task resumed and is now accepting participants.');
    }

    public function duplicate(Task $task)
    {
        $this->authorizeTask($task);

        $user = Auth::user();
        $feePercent = (float) setting('task_service_fee_percent', 10);
        $serviceFee = round((float) $task->budget * $feePercent / 100, 2);
        $totalCost = round((float) $task->budget + $serviceFee, 2);

        if ($user->availableBalance() < $totalCost) {
            return back()->with('error', 'Insufficient balance to duplicate this task. Cost: ' . money($totalCost));
        }

        $clone = $task->replicate();
        $clone->slug = Str::slug($task->title) . '-' . Str::lower(Str::random(5));
        $clone->status = 'pending';
        $clone->budget_spent = 0;
        $clone->completed_slots = 0;
        $clone->rejection_reason = null;
        $clone->service_fee = $serviceFee;
        $clone->total_cost = $totalCost;
        $clone->save();

        app(WalletService::class)->payForTask($user, $clone);

        return redirect()->route('customer.tasks.edit', $clone)->with('success', 'Task duplicated. Review and submit for approval.');
    }

    public function increaseBudget(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $request->validate([
            'additional_budget' => ['required', 'numeric', 'min:1'],
        ]);

        $additional = round((float) $request->additional_budget, 2);
        $feePercent = (float) setting('task_service_fee_percent', 10);
        $fee = round($additional * $feePercent / 100, 2);
        $cost = round($additional + $fee, 2);

        $user = Auth::user();
        if ($user->availableBalance() < $cost) {
            return back()->with('error', 'Insufficient balance. Cost: ' . money($cost));
        }

        $task->budget = round((float) $task->budget + $additional, 2);
        $task->service_fee = round((float) $task->service_fee + $fee, 2);
        $task->total_cost = round((float) $task->total_cost + $cost, 2);
        $task->save();

        app(WalletService::class)->debit($user, $cost, [
            'type' => 'task_cost',
            'balance_type' => 'balance',
            'description' => "Additional budget for \"{$task->title}\" (+" . money($additional) . " + fee " . money($fee) . ")",
            'record' => true,
            'reference_type' => 'task',
            'reference_id' => $task->id,
        ]);

        return back()->with('success', 'Budget increased by ' . money($additional) . '. New remaining budget: ' . money($task->remainingBudget()));
    }

    public function increaseWorkers(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $request->validate([
            'additional_workers' => ['required', 'integer', 'min:1'],
        ]);

        $extra = (int) $request->additional_workers;
        $reward = (float) $task->reward;
        $additional = round($reward * $extra, 2);
        $feePercent = (float) setting('task_service_fee_percent', 10);
        $fee = round($additional * $feePercent / 100, 2);
        $cost = round($additional + $fee, 2);

        $user = Auth::user();
        if ($user->availableBalance() < $cost) {
            return back()->with('error', 'Insufficient balance. Cost: ' . money($cost));
        }

        $task->total_slots = (int) $task->total_slots + $extra;
        $task->budget = round((float) $task->budget + $additional, 2);
        $task->service_fee = round((float) $task->service_fee + $fee, 2);
        $task->total_cost = round((float) $task->total_cost + $cost, 2);
        $task->save();

        app(WalletService::class)->debit($user, $cost, [
            'type' => 'task_cost',
            'balance_type' => 'balance',
            'description' => "Increased worker limit for \"{$task->title}\" by {$extra} (+" . money($additional) . " + fee " . money($fee) . ")",
            'record' => true,
            'reference_type' => 'task',
            'reference_id' => $task->id,
        ]);

        return back()->with('success', "Worker limit increased by {$extra}. New limit: {$task->total_slots}.");
    }

    public function invoice(Task $task)
    {
        $this->authorizeTask($task);
        return view('customer.invoice', compact('task'));
    }

    private function authorizeTask(Task $task): void
    {
        abort_if($task->user_id !== Auth::id(), 403, 'You do not own this task.');
    }

    private function validateTask(Request $request, bool $monetary = true): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:task_categories,id'],
            'task_type' => ['required', 'string', 'max:100'],
            'url' => ['required', 'url'],
            'description' => ['nullable', 'string'],
            'instructions' => ['required', 'string'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'target_country' => ['nullable', 'string', 'max:100'],
            'target_device' => ['nullable', 'string', 'in:all,android,ios,desktop'],
            'approval_mode' => ['required', 'in:auto,manual'],
            'max_daily_participants' => ['nullable', 'integer', 'min:1'],
        ];

        if ($monetary) {
            $rules['reward'] = ['required', 'numeric', 'min:' . (float) setting('min_reward', 0.1)];
            $rules['total_slots'] = ['required', 'integer', 'min:1'];
        }

        return $request->validate($rules);
    }
}
