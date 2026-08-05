@extends('layouts.app')

@section('title', 'Browse Tasks - ' . setting('site_name', 'SAFA'))

@section('content')
<section class="py-4">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="fw-800 mb-1">Explore Tasks</h1>
                <p class="text-muted mb-0">{{ $tasks->total() }} available earning opportunities</p>
            </div>
            @auth
                <a href="{{ route('tasks.my') }}" class="btn btn-soft"><i class="fa-solid fa-layer-group me-1"></i> My Submissions</a>
            @else
                <a href="{{ route('register') }}" class="btn btn-primary"><i class="fa-solid fa-rocket me-1"></i> Sign up to start earning</a>
            @endauth
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('tasks.index') }}" class="card card-glass p-3 mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search tasks...">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Category</label>
                    <select class="form-select" name="category">
                        <option value="">All categories</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Difficulty</label>
                    <select class="form-select" name="difficulty">
                        <option value="">Any</option>
                        <option value="easy" {{ request('difficulty') == 'easy' ? 'selected' : '' }}>Easy</option>
                        <option value="medium" {{ request('difficulty') == 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="hard" {{ request('difficulty') == 'hard' ? 'selected' : '' }}>Hard</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sort</label>
                    <select class="form-select" name="sort">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Newest</option>
                        <option value="reward" {{ $sort === 'reward' ? 'selected' : '' }}>Highest reward</option>
                        <option value="reward_asc" {{ $sort === 'reward_asc' ? 'selected' : '' }}>Lowest reward</option>
                        <option value="time" {{ $sort === 'time' ? 'selected' : '' }}>Shortest time</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button class="btn btn-primary" type="submit">Filter</button>
                </div>
            </div>
        </form>

        {{-- Tasks grid --}}
        <div class="row g-3">
            @forelse ($tasks as $task)
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="card task-card card-glass card-glass-hover p-3 h-100 d-flex flex-column reveal visible">
                        <div class="d-flex align-items-start justify-content-between mb-2">
                            <span class="task-icon" style="background: linear-gradient(135deg, {{ $task->category->color ?? '#6366f1' }}, #8b5cf6);">
                                <i class="{{ $task->category->icon ?? 'fa-solid fa-circle' }}"></i>
                            </span>
                            <span class="badge bg-soft-{{ $task->difficulty_color }}"><i class="fa-solid fa-signal me-1"></i>{{ ucfirst($task->difficulty) }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-1 mb-1">
                            <span class="badge" style="background: {{ $task->category->color ?? '#6366f1' }}22; color: {{ $task->category->color ?? '#6366f1' }};">{{ $task->category->name }}</span>
                            @if ($task->featured)
                                <span class="badge bg-soft-warning"><i class="fa-solid fa-star me-1"></i>Featured</span>
                            @endif
                        </div>
                        <h6 class="fw-700 mb-1">{{ \Illuminate\Support\Str::limit($task->title, 44) }}</h6>
                        <p class="small text-muted mb-2 flex-grow-1">{{ \Illuminate\Support\Str::limit($task->description ?? 'Complete this task and get rewarded.', 58) }}</p>
                        <div class="d-flex align-items-center gap-2 small text-muted mb-2">
                            <span><i class="fa-solid fa-clock me-1"></i>{{ $task->estimated_time }} min</span>
                            <span><i class="fa-solid fa-users me-1"></i>{{ $task->total_slots ? $task->completed_slots . '/' . $task->total_slots : 'Unlimited' }}</span>
                        </div>
                        @if ($task->total_slots > 0)
                            <div class="progress progress-soft mb-2">
                                <div class="progress-bar" style="width: {{ min(100, ($task->completed_slots / $task->total_slots) * 100) }}%"></div>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="task-reward">{{ money($task->reward) }}</div>
                                <div class="small text-muted">reward</div>
                            </div>
                            @auth
                                @if (in_array($task->id, $submittedIds))
                                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-success-soft btn-sm">Submitted</a>
                                @else
                                    <a href="{{ route('tasks.show', $task) }}" class="btn btn-primary btn-sm">Start Task</a>
                                @endif
                            @else
                                <a href="{{ route('tasks.show', $task) }}" class="btn btn-primary btn-sm">View</a>
                            @endauth
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-icon"><i class="fa-solid fa-box-open"></i></div>
                        <h5>No tasks match your filters</h5>
                        <p class="text-muted">Try clearing the filters or check back later.</p>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $tasks->links() }}
        </div>
    </div>
</section>
@endsection
