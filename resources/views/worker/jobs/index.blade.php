@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Header & Search Bar -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl">
        <div>
            <h1 class="text-2xl font-extrabold text-white flex items-center">
                <i class="fa-solid fa-list-check text-indigo-400 mr-3"></i> Micro-Tasks Marketplace
            </h1>
            <p class="text-slate-400 text-xs mt-1">Select a task, complete simple instructions, and earn crypto instantly.</p>
        </div>

        <form method="GET" action="{{ route('worker.jobs') }}" class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto">
            <select name="category" class="w-full sm:w-48 bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-slate-300 focus:outline-none focus:border-indigo-500">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>

            <div class="relative w-full sm:w-64">
                <i class="fa-solid fa-search absolute left-3 top-3 text-slate-500 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tasks..."
                    class="w-full bg-slate-950 border border-slate-800 rounded-xl pl-9 pr-3 py-2 text-xs text-white focus:outline-none focus:border-indigo-500">
            </div>

            <button type="submit" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold px-4 py-2 rounded-xl transition">
                Filter
            </button>
        </form>
    </div>

    <!-- Jobs Grid -->
    <div class="grid md:grid-cols-2 gap-4">
        @forelse($jobs as $job)
        @php
        $isSubmitted = in_array($job->id, $submittedJobIds ?? []);
        @endphp
        <div class="bg-slate-900 border border-slate-800 hover:border-indigo-500/50 rounded-2xl p-6 flex flex-col justify-between transition space-y-4 relative group">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-indigo-950 text-indigo-300 border border-indigo-800/50">
                        {{ $job->category->name ?? 'Micro-Task' }}
                    </span>

                    <span class="text-emerald-400 font-extrabold text-xl bg-emerald-950/40 px-3 py-1 rounded-xl border border-emerald-500/30">
                        ${{ number_format($job->rate_per_worker, 2) }}
                    </span>
                </div>

                <h2 class="text-base font-bold text-white group-hover:text-indigo-400 transition">
                    <a href="{{ route('worker.jobs.show', $job->id) }}">{{ $job->title }}</a>
                </h2>

                <p class="text-slate-400 text-xs line-clamp-2 leading-relaxed">
                    {{ $job->description }}
                </p>
            </div>

            <div class="border-t border-slate-800/80 pt-4 flex items-center justify-between text-xs">
                <div class="flex items-center space-x-4 text-slate-400">
                    <span><i class="fa-solid fa-users text-slate-500 mr-1"></i>{{ $job->workers_completed }}/{{ $job->workers_needed }}</span>
                    <span><i class="fa-regular fa-clock text-slate-500 mr-1"></i>{{ $job->created_at->diffForHumans() }}</span>
                </div>

                @if($isSubmitted)
                <span class="px-3 py-1 rounded-xl bg-amber-950 text-amber-400 border border-amber-800/50 font-bold text-[11px]">
                    <i class="fa-solid fa-circle-check mr-1"></i> Submitted
                </span>
                @else
                <a href="{{ route('worker.jobs.show', $job->id) }}" class="bg-indigo-600 hover:bg-indigo-500 text-white font-semibold px-4 py-2 rounded-xl shadow-glow transition">
                    Start Task <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-12 text-center text-slate-400 space-y-3">
            <i class="fa-solid fa-folder-open text-4xl text-slate-600"></i>
            <div class="text-base font-semibold">No active tasks found matching your criteria.</div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $jobs->links() }}
    </div>

</div>
@endsection