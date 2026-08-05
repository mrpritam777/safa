@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-white flex items-center">
                <i class="fa-solid fa-list-check text-indigo-400 mr-3"></i> My Posted Micro-Jobs
            </h1>
            <p class="text-slate-400 text-xs mt-1">Review worker submissions and monitor task progress.</p>
        </div>

        <a href="{{ route('employer.jobs.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-5 py-2.5 rounded-xl shadow-glow text-xs transition">
            <i class="fa-solid fa-plus-circle mr-1.5"></i> Post New Job
        </a>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Title</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Progress</th>
                        <th class="px-6 py-4">Rate / Worker</th>
                        <th class="px-6 py-4">Total Escrow</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($jobs as $job)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-6 py-4 font-bold text-white max-w-xs">
                            <div class="truncate">{{ $job->title }}</div>
                            <span class="text-[10px] text-slate-500 font-normal">ID: #{{ $job->id }} • {{ $job->created_at->format('M d, Y') }}</span>
                        </td>
                        <td class="px-6 py-4 text-slate-400">{{ $job->category->name ?? 'General' }}</td>
                        <td class="px-6 py-4 min-w-[140px]">
                            <div class="flex items-center justify-between text-[11px] mb-1">
                                <span class="text-slate-400 font-semibold">{{ $job->workers_completed }}/{{ $job->workers_needed }}</span>
                                <span class="text-indigo-400 font-bold">{{ round(($job->workers_completed / max(1, $job->workers_needed)) * 100) }}%</span>
                            </div>
                            <div class="w-full bg-slate-950 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-gradient-to-r from-indigo-500 to-emerald-400 h-1.5 rounded-full" style="width: {{ min(100, round(($job->workers_completed / max(1, $job->workers_needed)) * 100)) }}%"></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-extrabold text-emerald-400">${{ number_format($job->rate_per_worker, 2) }}</td>
                        <td class="px-6 py-4 font-bold text-white">${{ number_format($job->total_budget, 2) }}</td>
                        <td class="px-6 py-4">
                            @if($job->status === 'active')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-950 text-emerald-400 border border-emerald-800/60 uppercase">Active</span>
                            @elseif($job->status === 'completed')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-cyan-950 text-cyan-400 border border-cyan-800/60 uppercase">Completed</span>
                            @elseif($job->status === 'pending_admin')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-950 text-amber-400 border border-amber-800/60 uppercase">Pending Admin</span>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-950 text-rose-400 border border-rose-800/60 uppercase">Rejected</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('employer.jobs.show', $job->id) }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-3 py-1.5 rounded-lg text-[11px] transition inline-block">
                                Review Proofs
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">You have not created any micro-tasks yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-800">
            {{ $jobs->links() }}
        </div>
    </div>

</div>
@endsection