<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Job;
use App\Models\Submission;
use App\Models\User;
use App\Models\Withdrawal;
use App\Services\WalletService;
use Exception;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_workers' => User::where('role', 'worker')->count(),
            'total_employers' => User::where('role', 'employer')->count(),
            'pending_jobs' => Job::where('status', 'pending_admin')->count(),
            'pending_deposits' => Deposit::where('status', 'pending')->count(),
            'pending_withdrawals' => Withdrawal::where('status', 'pending')->count(),
            'total_volume' => Deposit::where('status', 'approved')->sum('amount_usd'),
        ];

        $pendingJobs = Job::with(['employer', 'category'])
            ->where('status', 'pending_admin')
            ->latest()
            ->take(5)
            ->get();

        $pendingDeposits = Deposit::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $pendingWithdrawals = Withdrawal::with('user')
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingJobs', 'pendingDeposits', 'pendingWithdrawals'));
    }

    public function pendingJobs()
    {
        $jobs = Job::with(['employer', 'category'])
            ->where('status', 'pending_admin')
            ->latest()
            ->paginate(15);

        return view('admin.jobs', compact('jobs'));
    }

    public function approveJob(Job $job)
    {
        if ($job->status !== 'pending_admin') {
            return back()->with('error', 'Job is not pending approval.');
        }

        $job->status = 'active';
        $job->save();

        return back()->with('success', "Job #{$job->id} '{$job->title}' has been approved and is now live!");
    }

    public function rejectJob(Request $request, Job $job, WalletService $walletService)
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:500'],
        ]);

        try {
            $walletService->rejectJob($job, $request->reason);
            return back()->with('success', "Job #{$job->id} rejected and total budget refunded to employer deposit balance.");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function pendingDeposits()
    {
        $deposits = Deposit::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.deposits', compact('deposits'));
    }

    public function approveDeposit(Request $request, Deposit $deposit, WalletService $walletService)
    {
        $request->validate([
            'admin_note' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $walletService->approveDeposit($deposit, $request->admin_note ?? 'Deposit verified and credited.');
            return back()->with('success', "Deposit #{$deposit->id} of \${$deposit->amount_usd} approved and credited to Employer!");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function rejectDeposit(Request $request, Deposit $deposit, WalletService $walletService)
    {
        $request->validate([
            'admin_note' => ['required', 'string', 'max:255'],
        ]);

        try {
            $walletService->rejectDeposit($deposit, $request->admin_note);
            return back()->with('success', "Deposit #{$deposit->id} rejected.");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function pendingWithdrawals()
    {
        $withdrawals = Withdrawal::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.withdrawals', compact('withdrawals'));
    }

    public function approveWithdrawal(Request $request, Withdrawal $withdrawal, WalletService $walletService)
    {
        $request->validate([
            'tx_hash' => ['required', 'string', 'min:10', 'max:191'],
            'admin_note' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $walletService->approveWithdrawal($withdrawal, $request->tx_hash, $request->admin_note);
            return back()->with('success', "Withdrawal #{$withdrawal->id} marked completed with TxHash!");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function rejectWithdrawal(Request $request, Withdrawal $withdrawal, WalletService $walletService)
    {
        $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        try {
            $walletService->rejectWithdrawal($withdrawal, $request->reason);
            return back()->with('success', "Withdrawal #{$withdrawal->id} rejected and funds refunded to worker earnings balance.");
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function usersIndex()
    {
        $users = User::latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function updateUserStatus(Request $request, User $user)
    {
        $request->validate([
            'status' => ['required', 'in:active,suspended,banned'],
        ]);

        if ($user->isAdmin()) {
            return back()->with('error', 'Cannot modify status of Admin user.');
        }

        $user->status = $request->status;
        $user->save();

        return back()->with('success', "User {$user->name} status updated to {$user->status}.");
    }
}
