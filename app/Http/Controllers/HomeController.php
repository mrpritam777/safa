<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\CmsPage;
use App\Models\Task;
use App\Models\TaskCategory;
use App\Models\TaskSubmission;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $stats = [
            'total_tasks' => Task::where('status', 'active')->count(),
            'total_users' => User::where('role', 'user')->count(),
            'completed_tasks' => TaskSubmission::where('status', 'approved')->count(),
            'total_paid' => TaskSubmission::where('task_submissions.status', 'approved')->join('tasks', 'task_submissions.task_id', '=', 'tasks.id')->sum('tasks.reward'),
        ];

        $categories = TaskCategory::where('status', true)->orderBy('sort_order')->get();
        $latestTasks = Task::with('category')->where('status', 'active')->latest()->take(8)->get();
        $topEarners = User::where('role', 'user')->orderBy('total_earned', 'desc')->take(6)->get();
        $topReferrers = User::where('role', 'user')
            ->withCount('referredUsers')
            ->having('referred_users_count', '>', 0)
            ->orderBy('referred_users_count', 'desc')
            ->take(5)
            ->get();
        $banners = Banner::where('status', true)->orderBy('sort_order')->get();

        $referralLevels = [
            ['level' => 'Level 1', 'percent' => setting('referral_level_1', 5)],
            ['level' => 'Level 2', 'percent' => setting('referral_level_2', 2)],
            ['level' => 'Level 3', 'percent' => setting('referral_level_3', 1)],
        ];

        return view('welcome', compact('stats', 'categories', 'latestTasks', 'topEarners', 'topReferrers', 'banners', 'referralLevels'));
    }

    public function page(CmsPage $page)
    {
        return view('cms-page', compact('page'));
    }

    public function contact(Request $request)
    {
        if ($request->isMethod('POST')) {
            $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email'],
                'message' => ['required', 'string', 'max:5000'],
            ]);

            logger('Contact form submission', $request->only(['name', 'email', 'subject', 'message']));

            return back()->with('contact_sent', true);
        }

        return view('contact');
    }
}
