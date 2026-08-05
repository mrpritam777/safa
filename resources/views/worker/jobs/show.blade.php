@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Back Button -->
    <a href="{{ route('worker.jobs') }}" class="inline-flex items-center text-xs font-semibold text-slate-400 hover:text-white transition">
        <i class="fa-solid fa-arrow-left mr-2"></i> Back to All Tasks
    </a>

    <!-- Task Header Card -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl space-y-6">
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-slate-800/80 pb-6">
            <div class="space-y-2">
                <span class="px-3 py-1 rounded-lg text-xs font-bold bg-indigo-950 text-indigo-300 border border-indigo-800/50">
                    {{ $job->category->name ?? 'Micro-Task' }}
                </span>
                <h1 class="text-2xl font-extrabold text-white">{{ $job->title }}</h1>
                <div class="flex items-center space-x-4 text-xs text-slate-400">
                    <span>Employer: <strong class="text-slate-200">{{ $job->employer->name ?? 'Anonymous' }}</strong></span>
                    <span>•</span>
                    <span>Posted {{ $job->created_at->diffForHumans() }}</span>
                </div>
            </div>

            <div class="text-right sm:text-right w-full sm:w-auto flex sm:flex-col justify-between items-center sm:items-end">
                <div class="text-slate-400 text-xs">Payment per Worker</div>
                <div class="text-3xl font-extrabold text-emerald-400">${{ number_format($job->rate_per_worker, 2) }}</div>
                <div class="text-slate-500 text-[11px]">{{ $job->workers_completed }} of {{ $job->workers_needed }} completed</div>
            </div>
        </div>

        <!-- Instructions -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-white uppercase tracking-wider text-indigo-400"><i class="fa-solid fa-clipboard-list mr-2"></i> What is expected from workers?</h3>
            <div class="bg-slate-950/80 border border-slate-800/80 rounded-2xl p-5 text-sm text-slate-300 space-y-2 leading-relaxed whitespace-pre-line">
                {{ $job->description }}
            </div>
        </div>

        <!-- Required Proof Guidelines -->
        <div class="space-y-3">
            <h3 class="text-sm font-bold text-white uppercase tracking-wider text-emerald-400"><i class="fa-solid fa-shield-check mr-2"></i> Required Proof Instructions</h3>
            <div class="bg-emerald-950/20 border border-emerald-500/30 rounded-2xl p-5 text-sm text-emerald-200 space-y-2 leading-relaxed whitespace-pre-line">
                {{ $job->required_proof }}
            </div>
        </div>
    </div>

    <!-- Proof Submission Form or Already Submitted Status -->
    @if($existingSubmission)
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl space-y-4 text-center">
        <div class="w-12 h-12 rounded-2xl bg-amber-950 border border-amber-800 flex items-center justify-center text-amber-400 text-xl mx-auto">
            <i class="fa-solid fa-clock-rotate-left"></i>
        </div>
        <h3 class="text-lg font-bold text-white">Proof Already Submitted</h3>
        <p class="text-slate-400 text-xs max-w-md mx-auto">
            You submitted proof for this task on {{ $existingSubmission->created_at->format('M d, Y H:i') }}. Current Status:
            <span class="font-bold uppercase text-amber-400">{{ $existingSubmission->status }}</span>.
        </p>
        <a href="{{ route('worker.submissions') }}" class="inline-block bg-slate-800 hover:bg-slate-700 text-slate-200 font-semibold px-6 py-2.5 rounded-xl text-xs transition">
            View My Submissions
        </a>
    </div>
    @else
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-xl space-y-6">
        <h2 class="text-lg font-extrabold text-white flex items-center">
            <i class="fa-solid fa-paper-plane text-indigo-400 mr-2"></i> Submit Task Proof
        </h2>

        <form method="POST" action="{{ route('worker.jobs.submit', $job->id) }}" class="space-y-5">
            @csrf

            <div>
                <label for="proof_text" class="block text-xs font-semibold text-slate-300 mb-2">Detailed Proof Text (Username, Transaction ID, Answers, Handle)</label>
                <textarea id="proof_text" name="proof_text" rows="4" required placeholder="Enter the exact details requested by employer..."
                    class="w-full bg-slate-950 border border-slate-800 rounded-2xl p-4 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition">{{ old('proof_text') }}</textarea>
            </div>

            <div>
                <label for="screenshot_url" class="block text-xs font-semibold text-slate-300 mb-2">Screenshot Image URL (Optional e.g. Imgur, PostImage link)</label>
                <div class="relative">
                    <i class="fa-solid fa-image absolute left-3.5 top-3.5 text-slate-500 text-xs"></i>
                    <input type="url" id="screenshot_url" name="screenshot_url" value="{{ old('screenshot_url') }}" placeholder="https://i.imgur.com/example.png"
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl pl-10 pr-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition">
                </div>
            </div>

            <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-emerald-600 hover:from-indigo-500 hover:to-emerald-500 text-white font-bold py-3.5 rounded-xl shadow-glow text-sm transition">
                Submit Proof for Review
            </button>
        </form>
    </div>
    @endif

</div>
@endsection