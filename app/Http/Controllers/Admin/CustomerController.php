<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\Task;
use App\Models\Transaction;
use App\Models\User;
use App\Services\WalletService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'customer')->withCount('referredUsers');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('company', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('mobile', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $customers = $query->withCount(['referredUsers', 'deposits'])->latest()->paginate(15)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        abort_if($customer->role !== 'customer', 404);

        $tasks = Task::where('user_id', $customer->id)->withCount('submissions')->latest()->get();
        $transactions = Transaction::where('user_id', $customer->id)->latest()->take(15)->get();

        return view('admin.customers.show', compact('customer', 'tasks', 'transactions'));
    }

    public function approve(User $customer)
    {
        abort_if($customer->role !== 'customer', 404);

        $customer->update(['status' => 'active']);

        Notification::create([
            'user_id' => $customer->id,
            'title' => 'Account Approved',
            'message' => 'Congratulations! Your advertiser account has been approved. You can now create tasks.',
            'type' => 'system',
            'link' => route('customer.dashboard'),
        ]);

        return back()->with('success', 'Customer account approved.');
    }

    public function suspend(User $customer)
    {
        abort_if($customer->role !== 'customer', 404);

        $customer->update(['status' => 'suspended']);

        Notification::create([
            'user_id' => $customer->id,
            'title' => 'Account Suspended',
            'message' => 'Your advertiser account has been suspended. Please contact support.',
            'type' => 'system',
        ]);

        return back()->with('success', 'Customer account suspended.');
    }

    public function activate(User $customer)
    {
        abort_if($customer->role !== 'customer', 404);

        $customer->update(['status' => 'active']);

        return back()->with('success', 'Customer account re-activated.');
    }

    public function refundTask(Request $request, Task $task)
    {
        abort_if($task->user_id === null, 404);

        $owner = User::find($task->user_id);
        $refund = $task->remainingBudget();

        if ($refund > 0 && $owner) {
            app(WalletService::class)->refundTask($owner, $refund, $task, 'Refunded by administrator.');
        }

        $task->update([
            'budget' => $task->budget_spent,
            'budget_spent' => $task->budget_spent,
            'status' => 'completed',
        ]);

        return back()->with('success', 'Remaining budget of ' . money($refund) . ' refunded to the customer.');
    }
}
