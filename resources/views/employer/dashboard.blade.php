@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Header Banner -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white flex items-center">
                <i class="fa-solid fa-briefcase text-indigo-400 mr-3"></i> Employer Dashboard
            </h1>
            <p class="text-slate-400 text-xs mt-1">Manage your micro-jobs, review worker proofs, and top up escrow balance.</p>
        </div>

        <div class="flex items-center space-x-3 w-full sm:w-auto">
            <a href="{{ route('employer.jobs.create') }}" class="bg-gradient-to-r from-indigo-600 to-indigo-500 hover:from-indigo-500 hover:to-indigo-400 text-white font-bold px-5 py-2.5 rounded-xl shadow-glow text-xs transition flex-1 sm:flex-none text-center">
                <i class="fa-solid fa-plus-circle mr-1.5"></i> Post New Micro-Task
            </a>
            <a href="{{ route('employer.deposit') }}" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-5 py-2.5 rounded-xl shadow-emeraldGlow text-xs transition flex-1 sm:flex-none text-center">
                <i class="fa-solid fa-wallet mr-1.5"></i> Deposit Funds
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2">
            <div class="text-slate-400 text-xs font-semibold uppercase">Deposit Balance</div>
            <div class="text-3xl font-extrabold text-emerald-400">${{ number_format($stats['deposit_balance'], 2) }}</div>
            <div class="text-slate-500 text-[11px]">Ready for job escrow</div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2">
            <div class="text-slate-400 text-xs font-semibold uppercase">Total Jobs Posted</div>
            <div class="text-3xl font-extrabold text-white">{{ $stats['total_jobs'] }}</div>
            <div class="text-slate-500 text-[11px]">Lifetime creation</div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2">
            <div class="text-slate-400 text-xs font-semibold uppercase">Active Jobs</div>
            <div class="text-3xl font-extrabold text-indigo-400">{{ $stats['active_jobs'] }}</div>
            <div class="text-slate-500 text-[11px]">Currently accepting work</div>
        </div>

        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-2">
            <div class="text-slate-400 text-xs font-semibold uppercase">Pending Proof Reviews</div>
            <div class="text-3xl font-extrabold text-amber-400">{{ $stats['pending_proofs'] }}</div>
            <div class="text-slate-500 text-[11px]">Worker proofs waiting</div>
        </div>
    </div>

    <!-- Recent Posted Jobs -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-white flex items-center">
                <i class="fa-solid fa-list-check text-indigo-400 mr-2"></i> Recent Posted Jobs
            </h2>
            <a href="{{ route('employer.jobs') }}" class="text-indigo-400 hover:text-indigo-300 text-xs font-semibold">View All Jobs <i class="fa-solid fa-chevron-right ml-1"></i></a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-4 py-3">Task Title</th>
                        <th class="px-4 py-3">Workers Needed</th>
                        <th class="px-4 py-3">Rate / Worker</th>
                        <th class="px-4 py-3">Total Budget</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($recentJobs as $job)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-4 py-3 font-bold text-white max-w-xs truncate">{{ $job->title }}</td>
                        <td class="px-4 py-3 text-slate-300">{{ $job->workers_completed }} / {{ $job->workers_needed }}</td>
                        <td class="px-4 py-3 font-bold text-emerald-400">${{ number_format($job->rate_per_worker, 2) }}</td>
                        <td class="px-4 py-3 font-bold text-white">${{ number_format($job->total_budget, 2) }}</td>
                        <td class="px-4 py-3">
                            @if($job->status === 'active')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-950 text-emerald-400 border border-emerald-800/60 uppercase">Active</span>
                            @elseif($job->status === 'completed')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-cyan-950 text-cyan-400 border border-cyan-800/60 uppercase">Completed</span>
                            @elseif($job->status === 'pending_admin')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-950 text-amber-400 border border-amber-800/60 uppercase">Pending Admin</span>
                            @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-950 text-rose-400 border border-rose-800/60 uppercase">Rejected</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('employer.jobs.show', $job->id) }}" class="text-indigo-400 hover:text-indigo-300 font-semibold text-xs">
                                Review Proofs <i class="fa-solid fa-arrow-right ml-1"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">No jobs posted yet. Create your first micro-task!</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection