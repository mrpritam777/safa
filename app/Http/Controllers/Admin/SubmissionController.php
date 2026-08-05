<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TaskSubmission;
use App\Services\WalletService;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        $query = TaskSubmission::with(['user', 'task.category']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $submissions = $query->latest()->paginate(15)->withQueryString();
        return view('admin.submissions.index', compact('submissions'));
    }

    public function approve(Request $request, TaskSubmission $submission)
    {
        try {
            app(WalletService::class)->approveTaskSubmission($submission, $request->note);
            return back()->with('success', 'Submission approved and reward credited.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, TaskSubmission $submission)
    {
        $request->validate(['note' => ['required', 'string', 'max:1000']]);
        try {
            app(WalletService::class)->rejectTaskSubmission($submission, $request->note);
            return back()->with('success', 'Submission rejected.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
