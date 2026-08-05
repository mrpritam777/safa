<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\TaskSubmission;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        $query = TaskSubmission::with(['task', 'user'])->whereHas('task', function ($q) {
            $q->where('user_id', Auth::id());
        });

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('task')) {
            $query->where('task_id', $request->task);
        }

        $submissions = $query->latest()->paginate(15)->withQueryString();
        $tasks = Task::where('user_id', Auth::id())->get();

        return view('customer.submissions', compact('submissions', 'tasks'));
    }

    public function approve(TaskSubmission $submission)
    {
        $this->authorizeSubmission($submission);
        try {
            app(WalletService::class)->approveTaskSubmission($submission, request('note'));
            return back()->with('success', 'Submission approved and reward paid to the worker.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, TaskSubmission $submission)
    {
        $this->authorizeSubmission($submission);
        $request->validate(['note' => ['required', 'string', 'max:1000']]);

        try {
            app(WalletService::class)->rejectTaskSubmission($submission, $request->note);
            return back()->with('success', 'Submission rejected.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function resubmit(Request $request, TaskSubmission $submission)
    {
        $this->authorizeSubmission($submission);
        $request->validate(['note' => ['required', 'string', 'max:1000']]);

        try {
            app(WalletService::class)->requestResubmission($submission, $request->note);
            return back()->with('success', 'Resubmission requested from the worker.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    private function authorizeSubmission(TaskSubmission $submission): void
    {
        abort_if($submission->task->user_id !== Auth::id(), 403, 'You do not own this task.');
    }
}
