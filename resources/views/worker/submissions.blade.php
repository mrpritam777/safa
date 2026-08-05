@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-white flex items-center">
                <i class="fa-solid fa-clock-rotate-left text-indigo-400 mr-3"></i> My Submissions History
            </h1>
            <p class="text-slate-400 text-xs mt-1">Track approval status of your completed tasks</p>
        </div>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Task</th>
                        <th class="px-6 py-4">Employer</th>
                        <th class="px-6 py-4">Reward</th>
                        <th class="px-6 py-4">Submitted Proof</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Submitted At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($submissions as $sub)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-6 py-4 font-bold text-white">
                            <a href="{{ route('worker.jobs.show', $sub->job_id) }}" class="hover:text-indigo-400">
                                {{ Str::limit($sub->job->title ?? 'Task #'.$sub->job_id, 40) }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-slate-400">{{ $sub->job->employer->name ?? 'N/A' }}</td>
                        <td class="px-6 py-4 font-extrabold text-emerald-400">${{ number_format($sub->job->rate_per_worker ?? 0, 2) }}</td>
                        <td class="px-6 py-4 max-w-xs">
                            <div class="truncate text-slate-300">{{ $sub->proof_text }}</div>
                            @if($sub->screenshot_url)
                            <a href="{{ $sub->screenshot_url }}" target="_blank" class="text-indigo-400 hover:underline text-[11px] block mt-0.5">
                                <i class="fa-solid fa-up-right-from-square mr-1"></i> View Screenshot
                            </a>
                            @endif
                            @if($sub->employer_feedback)
                            <div class="mt-1 text-[11px] text-amber-300 bg-amber-950/60 p-1.5 rounded border border-amber-800/50">
                                Feedback: {{ $sub->employer_feedback }}
                            </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($sub->status === 'approved')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-950 text-emerald-400 border border-emerald-800/60 uppercase">Approved</span>
                            @elseif($sub->status === 'rejected')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-950 text-rose-400 border border-rose-800/60 uppercase">Rejected</span>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-950 text-amber-400 border border-amber-800/60 uppercase">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-500">{{ $sub->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-slate-500">
                            You haven't submitted any task proofs yet.
                        </td>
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