<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\Task;
use App\Models\TaskSubmission;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::where('role', 'user')->count(),
            'active_users' => User::where('role', 'user')->where('status', 'active')->count(),
            'total_tasks' => Task::count(),
            'active_tasks' => Task::where('status', 'active')->count(),
            'pending_submissions' => TaskSubmission::where('status', 'pending')->count(),
            'pending_deposits' => Deposit::where('status', 'pending')->count(),
            'pending_withdrawals' => Withdrawal::where('status', 'pending')->count(),
            'pending_kyc' => \App\Models\Kyc::where('status', 'pending')->count(),
        ];

        $revenue = Transaction::where('type', 'deposit')->where('direction', 'credit')->where('status', 'completed')->sum('amount');
        $paidOut = Transaction::whereIn('type', ['withdrawal'])->where('direction', 'debit')->where('status', 'completed')->sum('amount');

        $recentUsers = User::latest()->take(6)->get();
        $recentDeposits = Deposit::with('user')->latest()->take(6)->get();
        $recentWithdrawals = Withdrawal::with('user')->latest()->take(6)->get();

        $last14 = collect();
        for ($i = 13; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $last14->push([
                'date' => $date,
                'deposits' => (float) Transaction::where('type', 'deposit')->where('direction', 'credit')->whereDate('created_at', $date)->sum('amount'),
                'payouts' => (float) Withdrawal::where('status', 'approved')->whereDate('processed_at', $date)->sum('net_amount'),
                'tasks' => TaskSubmission::where('status', 'approved')->whereDate('reviewed_at', $date)->count(),
            ]);
        }

        return view('admin.dashboard', compact('stats', 'revenue', 'paidOut', 'recentUsers', 'recentDeposits', 'recentWithdrawals', 'last14'));
    }
}
