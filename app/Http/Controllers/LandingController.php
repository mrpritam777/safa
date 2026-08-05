<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $stats = [
            'active_jobs' => Job::where('status', 'active')->count(),
            'total_workers' => User::where('role', 'worker')->count(),
            'completed_tasks' => Submission::where('status', 'approved')->count(),
            'total_paid' => Submission::where('status', 'approved')
                ->join('jobs', 'submissions.job_id', '=', 'jobs.id')
                ->sum('jobs.rate_per_worker'),
        ];

        $featuredJobs = Job::with(['category', 'employer'])
            ->where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('stats', 'featuredJobs'));
    }
}
