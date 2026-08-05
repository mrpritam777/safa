@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-white flex items-center">
                <i class="fa-solid fa-tasks text-indigo-400 mr-3"></i> Admin Jobs Moderation
            </h1>
            <p class="text-slate-400 text-xs mt-1">Approve new jobs to publish them live or reject & refund employer budget.</p>
        </div>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Title & Description</th>
                        <th class="px-6 py-4">Employer</th>
                        <th class="px-6 py-4">Workers</th>
                        <th class="px-6 py-4">Rate / Worker</th>
                        <th class="px-6 py-4">Total Escrow</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Moderation Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($jobs as $job)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-6 py-4 max-w-sm">
                            <div class="font-bold text-white text-sm">{{ $job->title }}</div>
                            <div class="text-[11px] text-slate-400 truncate mt-1">{{ Str::limit($job->description, 100) }}</div>
                        </td>
                        <td class="px-6 py-4 text-slate-400 font-semibold">{{ $job->employer->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 text-slate-300 font-bold">{{ $job->workers_needed }}</td>
                        <td class="px-6 py-4 font-bold text-emerald-400">${{ number_format($job->rate_per_worker, 2) }}</td>
                        <td class="px-6 py-4 font-extrabold text-white">${{ number_format($job->total_budget, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-950 text-amber-400 border border-amber-800 uppercase">Pending Admin</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <form method="POST" action="{{ route('admin.jobs.approve', $job->id) }}">
                                    @csrf
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-3 py-1.5 rounded-lg text-[11px] transition shadow-emeraldGlow">
                                        Approve Job
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.jobs.reject', $job->id) }}" class="flex items-center space-x-1">
                                    @csrf
                                    <input type="text" name="reason" placeholder="Reason..." required class="w-28 bg-slate-950 border border-slate-800 rounded px-2 py-1 text-[10px] text-white">
                                    <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white font-bold px-2.5 py-1.5 rounded-lg text-[11px] transition">
                                        Reject & Refund
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">No jobs currently pending approval.</td>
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