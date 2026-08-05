<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Deposit;
use App\Models\Job;
use App\Models\Submission;
use App\Models\Transaction;
use App\Services\WalletService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $stats = [
            'deposit_balance' => $user->deposit_balance,
            'total_jobs' => Job::where('employer_id', $user->id)->count(),
            'active_jobs' => Job::where('employer_id', $user->id)->where('status', 'active')->count(),
            'pending_proofs' => Submission::whereHas('job', function ($query) use ($user) {
                $query->where('employer_id', $user->id);
            })->where('status', 'pending')->count(),
        ];

        $recentJobs = Job::where('employer_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('employer.dashboard', compact('user', 'stats', 'recentJobs'));
    }

    public function createJob()
    {
        $categories = Category::all();
        $user = Auth::user();
        return view('employer.jobs.create', compact('categories', 'user'));
    }

    public function storeJob(Request $request, WalletService $walletService)
    {
        $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'required_proof' => ['required', 'string', 'min:10'],
            'workers_needed' => ['required', 'integer', 'min:1', 'max:10000'],
            'rate_per_worker' => ['required', 'numeric', 'min:0.05'],
        ]);

        $totalBudget = (float)$request->workers_needed * (float)$request->rate_per_worker;
        $user = Auth::user();

        if ($user->deposit_balance < $totalBudget) {
            return back()->withInput()->with('error', 'Insufficient deposit balance ($' . number_format($user->deposit_balance, 2) . '). Required budget: $' . number_format($totalBudget, 2) . '. Please deposit funds first.');
        }

        try {
            $job = new Job([
                'employer_id' => $user->id,
                'category_id' => $request->category_id,
                'title' => $request->title,
                'description' => $request->description,
                'required_proof' => $request->required_proof,
                'workers_needed' => $request->workers_needed,
                'workers_completed' => 0,
                'rate_per_worker' => $request->rate_per_worker,
                'total_budget' => $totalBudget,
                'status' => 'pending_admin',
            ]);

            // Atomic balance deduction & escrow
            $walletService->deductEmployerDepositForJob($user, $totalBudget, $job);

            $job->save();

            return redirect()->route('employer.jobs')->with('success', 'Job created successfully and submitted for Admin approval! $' . number_format($totalBudget, 2) . ' held in escrow.');
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Failed to create job: ' . $e->getMessage());
        }
    }

    public function myJobs()
    {
        $jobs = Job::with('category')
            ->where('employer_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('employer.jobs.index', compact('jobs'));
    }

    public function showJob(Job $job)
    {
        if ($job->employer_id !== Auth::id()) {
            abort(403);
        }

        $submissions = Submission::with('worker')
            ->where('job_id', $job->id)
            ->latest()
            ->paginate(15);

        return view('employer.jobs.show', compact('job', 'submissions'));
    }

    public function reviewSubmission(Request $request, Submission $submission, WalletService $walletService)
    {
        if ($submission->job->employer_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'employer_feedback' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            if ($request->action === 'approve') {
                $walletService->approveSubmission($submission, $request->employer_feedback);
                return back()->with('success', 'Worker submission approved! Funds credited to worker.');
            } else {
                $submission->status = 'rejected';
                $submission->employer_feedback = $request->employer_feedback ?? 'Submission did not meet task instructions.';
                $submission->save();
                return back()->with('success', 'Submission rejected.');
            }
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function depositForm()
    {
        $user = Auth::user();
        $deposits = Deposit::where('user_id', $user->id)->latest()->paginate(10);
        return view('employer.deposit', compact('user', 'deposits'));
    }

    public function storeDeposit(Request $request)
    {
        $request->validate([
            'network' => ['required', 'in:TRC20,BEP20,TON'],
            'amount_usd' => ['required', 'numeric', 'min:5.00'],
            'tx_hash' => ['required', 'string', 'min:10', 'max:191', 'unique:deposits,tx_hash'],
        ], [
            'tx_hash.unique' => 'This Transaction Hash (TxHash) has already been submitted or claimed.'
        ]);

        Deposit::create([
            'user_id' => Auth::id(),
            'network' => $request->network,
            'amount_usd' => $request->amount_usd,
            'tx_hash' => $request->tx_hash,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Crypto deposit request submitted! Admin will verify your TxHash link on the blockchain and credit your account.');
    }
}
