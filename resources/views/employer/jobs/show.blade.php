@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <div class="flex items-center justify-between">
        <a href="{{ route('employer.jobs') }}" class="inline-flex items-center text-xs font-semibold text-slate-400 hover:text-white transition">
            <i class="fa-solid fa-arrow-left mr-2"></i> Back to My Jobs
        </a>
    </div>

    <!-- Job Header Info -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-4">
            <div>
                <span class="text-xs text-indigo-400 font-bold uppercase tracking-wider">Job #{{ $job->id }}</span>
                <h1 class="text-2xl font-extrabold text-white">{{ $job->title }}</h1>
            </div>

            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <div class="text-xs text-slate-400">Total Budget</div>
                    <div class="text-xl font-extrabold text-white">${{ number_format($job->total_budget, 2) }}</div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-slate-400">Rate / Worker</div>
                    <div class="text-xl font-extrabold text-emerald-400">${{ number_format($job->rate_per_worker, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="grid sm:grid-cols-2 gap-4 text-xs text-slate-300">
            <div>
                <span class="text-slate-500 font-semibold block mb-1">Instructions:</span>
                <p class="bg-slate-950 p-3 rounded-xl border border-slate-800 line-clamp-3">{{ $job->description }}</p>
            </div>
            <div>
                <span class="text-slate-500 font-semibold block mb-1">Required Proof Guidelines:</span>
                <p class="bg-slate-950 p-3 rounded-xl border border-slate-800 line-clamp-3">{{ $job->required_proof }}</p>
            </div>
        </div>
    </div>

    <!-- Worker Submissions Table -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-xl space-y-4">
        <div class="p-6 border-b border-slate-800 flex items-center justify-between">
            <h2 class="text-lg font-bold text-white flex items-center">
                <i class="fa-solid fa-user-check text-indigo-400 mr-2"></i> Worker Submissions
            </h2>
            <span class="text-xs text-slate-400">{{ $submissions->total() }} Total Submitted</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Worker</th>
                        <th class="px-6 py-4">Proof Text</th>
                        <th class="px-6 py-4">Screenshot</th>
                        <th class="px-6 py-4">Submitted At</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Review Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($submissions as $sub)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-6 py-4 font-bold text-white">
                            {{ $sub->worker->name ?? 'Worker #'.$sub->worker_id }}
                            <div class="text-[10px] text-slate-500 font-normal">{{ $sub->worker->email ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4 max-w-sm">
                            <div class="bg-slate-950 p-3 rounded-xl border border-slate-800 text-slate-200 text-xs leading-relaxed">
                                {{ $sub->proof_text }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @if($sub->screenshot_url)
                            <a href="{{ $sub->screenshot_url }}" target="_blank" class="inline-flex items-center text-indigo-400 hover:underline bg-indigo-950/60 px-2.5 py-1.5 rounded-lg border border-indigo-800/50 text-[11px]">
                                <i class="fa-solid fa-arrow-up-right-from-square mr-1"></i> View Image
                            </a>
                            @else
                            <span class="text-slate-600">None</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-500">{{ $sub->created_at->format('M d, H:i') }}</td>
                        <td class="px-6 py-4">
                            @if($sub->status === 'approved')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-950 text-emerald-400 border border-emerald-800/60 uppercase">Approved</span>
                            @elseif($sub->status === 'rejected')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-950 text-rose-400 border border-rose-800/60 uppercase">Rejected</span>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-950 text-amber-400 border border-amber-800/60 uppercase">Pending Review</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($sub->status === 'pending')
                            <div class="flex items-center space-x-2">
                                <!-- Approve Button Form -->
                                <form method="POST" action="{{ route('employer.submissions.review', $sub->id) }}">
                                    @csrf
                                    <input type="hidden" name="action" value="approve">
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-3 py-1.5 rounded-lg text-[11px] transition shadow-emeraldGlow">
                                        <i class="fa-solid fa-check mr-1"></i> Approve
                                    </button>
                                </form>

                                <!-- Reject Form -->
                                <form method="POST" action="{{ route('employer.submissions.review', $sub->id) }}" class="flex items-center space-x-1">
                                    @csrf
                                    <input type="hidden" name="action" value="reject">
                                    <input type="text" name="employer_feedback" placeholder="Reason (optional)..." class="w-28 bg-slate-950 border border-slate-800 rounded px-2 py-1 text-[10px] text-white">
                                    <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white font-bold px-2.5 py-1.5 rounded-lg text-[11px] transition">
                                        Reject
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="text-slate-500 text-[11px]">Reviewed</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">No submissions from workers yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-800">
            {{ $submissions->links() }}
        </div>
    </div>

</div>
@endsection