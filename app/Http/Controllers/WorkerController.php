<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Job;
use App\Models\Submission;
use App\Models\Transaction;
use App\Models\Withdrawal;
use App\Services\WalletService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkerController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::with(['category', 'employer'])
            ->where('status', 'active');

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $jobs = $query->latest()->paginate(10);
        $categories = Category::all();

        // Get user's submitted job IDs
        $submittedJobIds = Submission::where('worker_id', Auth::id())
            ->pluck('job_id')
            ->toArray();

        return view('worker.jobs.index', compact('jobs', 'categories', 'submittedJobIds'));
    }

    public function show(Job $job)
    {
        if ($job->status !== 'active') {
            return redirect()->route('worker.jobs')->with('error', 'This job is no longer active.');
        }

        $existingSubmission = Submission::where('job_id', $job->id)
            ->where('worker_id', Auth::id())
            ->first();

        return view('worker.jobs.show', compact('job', 'existingSubmission'));
    }

    public function submitProof(Request $request, Job $job)
    {
        if ($job->status !== 'active' || $job->isFullyCompleted()) {
            return back()->with('error', 'This job is no longer accepting submissions.');
        }

        $existingSubmission = Submission::where('job_id', $job->id)
            ->where('worker_id', Auth::id())
            ->first();

        if ($existingSubmission) {
            return back()->with('error', 'You have already submitted proof for this task.');
        }

        $request->validate([
            'proof_text' => ['required', 'string', 'min:10', 'max:2000'],
            'screenshot_url' => ['nullable', 'url', 'max:500'],
        ]);

        Submission::create([
            'job_id' => $job->id,
            'worker_id' => Auth::id(),
            'proof_text' => $request->proof_text,
            'screenshot_url' => $request->screenshot_url,
            'status' => 'pending',
        ]);

        return redirect()->route('worker.submissions')->with('success', 'Task proof submitted successfully! Waiting for employer review.');
    }

    public function mySubmissions()
    {
        $submissions = Submission::with(['job.category', 'job.employer'])
            ->where('worker_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('worker.submissions', compact('submissions'));
    }

    public function wallet()
    {
        $user = Auth::user();
        $transactions = Transaction::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        $withdrawals = Withdrawal::where('user_id', $user->id)
            ->latest()
            ->paginate(10);

        return view('worker.withdraw', compact('user', 'transactions', 'withdrawals'));
    }

    public function requestWithdrawal(Request $request, WalletService $walletService)
    {
        $request->validate([
            'network' => ['required', 'in:TRC20,BEP20,TON'],
            'wallet_address' => ['required', 'string', 'min:15', 'max:100'],
            'amount_usd' => ['required', 'numeric', 'min:5.00'],
        ]);

        try {
            $walletService->requestWithdrawal(
                Auth::user(),
                $request->network,
                $request->wallet_address,
                (float) $request->amount_usd,
                1.00 // $1 USDT fee
            );

            return back()->with('success', 'Withdrawal request submitted successfully! Admin will process it shortly.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
