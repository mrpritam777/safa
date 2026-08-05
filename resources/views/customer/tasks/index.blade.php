@extends('layouts.customer')

@section('title', 'My Tasks')
@section('page-title', 'My Tasks')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-800 mb-1">My Campaigns</h4>
        <p class="text-muted mb-0">Create, manage and track your advertising tasks.</p>
    </div>
    <a href="{{ route('customer.tasks.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Create Task</a>
</div>

<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small text-muted mb-1">Search</label>
            <input type="text" name="search" class="form-control" placeholder="Search tasks..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Status</label>
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                @foreach (['pending', 'active', 'paused', 'inactive', 'completed', 'rejected'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-soft w-100"><i class="fa-solid fa-filter me-1"></i> Filter</button>
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse ($tasks as $task)
        <div class="col-md-6 col-xl-4">
            <div class="card p-3 h-100">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="stat-icon {{ $task->statusColor() }}"><i class="fa-solid fa-bullhorn"></i></span>
                        <div>
                            <div class="fw-700">{{ \Illuminate\Support\Str::limit($task->title, 30) }}</div>
                            <div class="small text-muted">{{ task_type_label($task->task_type) }}</div>
                        </div>
                    </div>
                    <span class="badge bg-soft-{{ $task->statusColor() }}">{{ ucfirst($task->status) }}</span>
                </div>

                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">Budget used</span>
                    <span class="fw-600">{{ money($task->budget_spent) }} / {{ money($task->budget) }}</span>
                </div>
                <div class="progress mb-3" style="height: 6px;">
                    <div class="progress-bar" style="width: {{ $task->budget > 0 ? min(100, $task->budget_spent / $task->budget * 100) : 0 }}%"></div>
                </div>

                <div class="d-flex flex-wrap gap-1 small text-muted mb-3">
                    <span class="badge bg-soft">{{ $task->submissions()->where('status', 'pending')->count() }} pending</span>
                    <span class="badge bg-soft">{{ $task->submissions()->where('status', 'approved')->count() }} approved</span>
                    <span class="badge bg-soft">{{ $task->total_slots }} slots</span>
                </div>

                <div class="d-flex gap-2 mt-auto">
                    <a href="{{ route('customer.tasks.show', $task) }}" class="btn btn-soft btn-sm flex-fill"><i class="fa-solid fa-eye me-1"></i> View</a>
                    <a href="{{ route('customer.tasks.edit', $task) }}" class="btn btn-outline btn-sm flex-fill"><i class="fa-solid fa-pen me-1"></i> Edit</a>
                    <a href="{{ route('customer.tasks.invoice', $task) }}" class="btn btn-outline btn-sm flex-fill"><i class="fa-solid fa-file-invoice me-1"></i> Invoice</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card p-5 text-center">
                <i class="fa-solid fa-bullhorn fs-1 text-gradient mb-3 d-block"></i>
                <h5 class="fw-800 mb-2">No tasks found</h5>
                <p class="text-muted mb-4">Create your first advertising task to start reaching workers.</p>
                <div>
                    <a href="{{ route('customer.tasks.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Create Task</a>
                </div>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $tasks->links() }}</div>
@endsection
