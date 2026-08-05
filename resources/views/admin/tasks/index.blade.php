@extends('layouts.admin')

@section('title', 'Tasks')
@section('page-title', 'Task Management')

@section('content')
<div class="card p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-700 mb-0"><i class="fa-solid fa-list-check text-gradient me-1"></i> All Tasks</h6>
        <div class="d-flex gap-2 flex-wrap">
            <form method="GET" class="d-flex gap-2">
                <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search title...">
                <select class="form-select" name="category" style="width: auto;">
                    <option value="">All categories</option>
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
                <select class="form-select" name="status" style="width: auto;">
                    <option value="">All statuses</option>
                    @foreach (['pending', 'active', 'paused', 'inactive', 'completed', 'rejected'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-primary">Filter</button>
            </form>
            <a href="{{ route('admin.tasks.create') }}" class="btn btn-soft"><i class="fa-solid fa-plus me-1"></i> New Task</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Category</th>
                    <th>Reward</th>
                    <th>Difficulty</th>
                    <th>Verification</th>
                    <th>Slots</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tasks as $task)
                    <tr>
                        <td>
                            <div class="fw-600">{{ \Illuminate\Support\Str::limit($task->title, 34) }}</div>
                            <div class="small text-muted">{{ $task->slug }}</div>
                            @if ($task->featured)<span class="badge bg-soft-warning mt-1"><i class="fa-solid fa-star me-1"></i>Featured</span>@endif
                            @if ($task->isCustomerTask())
                                <span class="badge bg-soft-primary mt-1"><i class="fa-solid fa-bullhorn me-1"></i>Advertiser</span>
                            @endif
                        </td>
                        <td><span class="badge" style="background: {{ $task->category->color ?? '#6366f1' }}22; color: {{ $task->category->color ?? '#6366f1' }};">{{ $task->category->name ?? '-' }}</span></td>
                        <td class="fw-700 text-success">{{ money($task->reward) }}</td>
                        <td><span class="badge bg-soft-{{ $task->difficulty_color }}">{{ ucfirst($task->difficulty) }}</span></td>
                        <td class="small">{{ ucfirst($task->verification_method) }}</td>
                        <td class="small">{{ $task->total_slots ? $task->completed_slots . ' / ' . $task->total_slots : 'Unlimited' }}</td>
                        <td>
                            <span class="badge bg-soft-{{ $task->statusColor() }}">{{ ucfirst($task->status) }}</span>
                            @if ($task->status === 'rejected' && $task->rejection_reason)
                                <div class="small text-danger mt-1" title="{{ $task->rejection_reason }}">{{ \Illuminate\Support\Str::limit($task->rejection_reason, 24) }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-flex gap-1 justify-content-end flex-wrap">
                                @if ($task->isCustomerTask() && $task->status === 'pending')
                                    <form method="POST" action="{{ route('admin.tasks.approve', $task) }}" class="d-inline">
                                        @csrf
                                        <button class="btn btn-icon btn-outline btn-sm" title="Approve" style="color: var(--sf-green);"><i class="fa-solid fa-circle-check"></i></button>
                                    </form>
                                    <button class="btn btn-icon btn-outline btn-sm" title="Reject" style="color: var(--sf-rose);" data-bs-toggle="modal" data-bs-target="#rejectTask{{ $task->id }}"><i class="fa-solid fa-circle-xmark"></i></button>
                                @endif
                                @if ($task->isCustomerTask() && in_array($task->status, ['active', 'paused', 'inactive']) && $task->remainingBudget() > 0)
                                    <form method="POST" action="{{ route('admin.tasks.refund', $task) }}" class="d-inline" data-confirm="Refund the remaining budget ({{ money($task->remainingBudget()) }}) to the advertiser and close this task?">
                                        @csrf
                                        <button class="btn btn-icon btn-outline btn-sm" title="Refund remaining budget" style="color: var(--sf-gold, #f59e0b);"><i class="fa-solid fa-rotate-left"></i></button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.tasks.edit', $task) }}" class="btn btn-icon btn-outline btn-sm"><i class="fa-solid fa-pen"></i></a>
                                <form method="POST" action="{{ route('admin.tasks.destroy', $task) }}" class="d-inline" data-confirm="Delete this task?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-icon btn-outline btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @if ($task->isCustomerTask() && $task->status === 'pending')
                        <div class="modal fade" id="rejectTask{{ $task->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered"><div class="modal-content p-2 p-md-3">
                                <div class="modal-header border-0"><h5 class="modal-title fw-800">Reject Task</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body">
                                    <form method="POST" action="{{ route('admin.tasks.reject', $task) }}">
                                        @csrf
                                        <label class="form-label">Reason <span class="text-danger">*</span></label>
                                        <textarea name="reason" class="form-control" rows="3" required placeholder="Why is this task being rejected? The advertiser's payment will be refunded."></textarea>
                                        <button class="btn btn-danger w-100 mt-3"><i class="fa-solid fa-xmark me-1"></i> Reject & Refund</button>
                                    </form>
                                </div>
                            </div></div>
                        </div>
                    @endif
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No tasks found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $tasks->links() }}</div>
</div>
@endsection
