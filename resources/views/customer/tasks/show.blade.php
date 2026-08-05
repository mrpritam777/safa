@extends('layouts.customer')

@section('title', $task->title)
@section('page-title', 'Task Details')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-800 mb-1">{{ $task->title }}</h4>
        <p class="text-muted mb-0">
            <span class="badge bg-soft-{{ $task->statusColor() }}">{{ ucfirst($task->status) }}</span>
            <span class="badge bg-soft ms-1">{{ task_type_label($task->task_type) }}</span>
            @if ($task->rejection_reason)
                <span class="badge bg-soft-danger ms-1" title="{{ $task->rejection_reason }}">Rejected</span>
            @endif
        </p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('customer.tasks.invoice', $task) }}" class="btn btn-soft"><i class="fa-solid fa-file-invoice me-1"></i> Invoice</a>
        <a href="{{ route('customer.tasks.edit', $task) }}" class="btn btn-outline"><i class="fa-solid fa-pen me-1"></i> Edit</a>
        @if (in_array($task->status, ['active', 'pending']))
            <form method="POST" action="{{ route('customer.tasks.pause', $task) }}">
                @csrf
                <button class="btn btn-warning-soft"><i class="fa-solid fa-pause me-1"></i> Pause</button>
            </form>
        @endif
        @if ($task->status === 'paused')
            <form method="POST" action="{{ route('customer.tasks.resume', $task) }}">
                @csrf
                <button class="btn btn-success-soft"><i class="fa-solid fa-play me-1"></i> Resume</button>
            </form>
        @endif
        <form method="POST" action="{{ route('customer.tasks.duplicate', $task) }}" data-confirm="Duplicate this task? The new copy will be charged to your wallet.">
            @csrf
            <button class="btn btn-outline"><i class="fa-solid fa-copy me-1"></i></button>
        </form>
        <form method="POST" action="{{ route('customer.tasks.destroy', $task) }}" data-confirm="Delete this task? Remaining budget will be refunded.">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger-soft"><i class="fa-solid fa-trash me-1"></i></button>
        </form>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card stat-card p-3"><div class="small text-muted">Budget</div><div class="fw-800 fs-5">{{ money($task->budget) }}</div></div></div>
    <div class="col-md-3"><div class="card stat-card p-3"><div class="small text-muted">Spent</div><div class="fw-800 fs-5">{{ money($task->budget_spent) }}</div></div></div>
    <div class="col-md-3"><div class="card stat-card p-3"><div class="small text-muted">Remaining</div><div class="fw-800 fs-5 text-success">{{ money($task->remainingBudget()) }}</div></div></div>
    <div class="col-md-3"><div class="card stat-card p-3"><div class="small text-muted">Service Fee ({{ $task->service_fee_percent }}%)</div><div class="fw-800 fs-5">{{ money($task->service_fee) }}</div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-700 mb-3">Task Info</h6>
            <div class="d-grid gap-2 small">
                <div class="d-flex justify-content-between"><span class="text-muted">Reward per worker</span><strong>{{ money($task->reward) }}</strong></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Slots</span><strong>{{ $task->total_slots }}</strong></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Completed</span><strong>{{ $task->completed_slots }}</strong></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Approval mode</span><strong>{{ ucfirst($task->approval_mode) }}</strong></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Screenshot</span><strong>{{ $task->screenshot_required ? 'Required' : 'Optional' }}</strong></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Start date</span><strong>{{ $task->start_date?->format('d M Y') ?? '—' }}</strong></div>
                <div class="d-flex justify-content-between"><span class="text-muted">End date</span><strong>{{ $task->end_date?->format('d M Y') ?? '—' }}</strong></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Country</span><strong>{{ $task->target_country ?? 'All' }}</strong></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Device</span><strong>{{ ucfirst($task->target_device ?? 'All') }}</strong></div>
            </div>
            <div class="mt-4">
                <a href="{{ $task->url }}" target="_blank" rel="noopener" class="btn btn-primary w-100"><i class="fa-solid fa-up-right-from-square me-1"></i> Visit URL</a>
            </div>
            @if ($task->status !== 'completed')
                <button class="btn btn-success-soft w-100 mt-2" data-bs-toggle="modal" data-bs-target="#budgetModal"><i class="fa-solid fa-circle-plus me-1"></i> Increase Budget</button>
                <button class="btn btn-outline w-100 mt-2" data-bs-toggle="modal" data-bs-target="#workersModal"><i class="fa-solid fa-users me-1"></i> Add Workers</button>
            @endif
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card p-4">
            <h6 class="fw-700 mb-3">Description</h6>
            <p class="text-muted mb-3">{{ $task->description ?: 'No description provided.' }}</p>
            <h6 class="fw-700 mb-2">Instructions</h6>
            <div class="alert alert-soft bg-soft small" style="white-space: pre-line;">{{ $task->instructions }}</div>
            @if ($task->rejection_reason)
                <div class="alert alert-danger small mb-0"><strong>Rejection reason:</strong> {{ $task->rejection_reason }}</div>
            @endif
        </div>
    </div>
</div>

{{-- Submissions --}}
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-700 mb-0"><i class="fa-solid fa-paper-plane text-gradient me-1"></i> Submissions ({{ $submissions->count() }})</h6>
        <a href="{{ route('customer.submissions.index') }}?task={{ $task->id }}" class="btn btn-soft btn-sm">Manage All</a>
    </div>
    @if ($submissions->isEmpty())
        <div class="text-center text-muted py-4">No submissions yet.</div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>Worker</th><th>Proof</th><th>Status</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    @foreach ($submissions as $sub)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $sub->user->avatar_url }}" class="avatar avatar-sm" alt="">
                                    <div>
                                        <div class="fw-600 small">{{ $sub->user->name }}</div>
                                        <div class="small text-muted">{{ $sub->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if ($sub->screenshot_path)
                                    <a href="{{ asset('storage/' . $sub->screenshot_path) }}" target="_blank" class="btn btn-soft btn-sm"><i class="fa-solid fa-image me-1"></i> Screenshot</a>
                                @else
                                    <span class="small text-muted">{{ \Illuminate\Support\Str::limit($sub->proof_text ?? $sub->username ?? '—', 40) }}</span>
                                @endif
                            </td>
                            <td><span class="badge bg-soft-{{ $sub->statusColor }}">{{ ucfirst($sub->status) }}</span></td>
                            <td class="text-end">
                                @if ($sub->status === 'pending')
                                    <div class="d-flex gap-1 justify-content-end">
                                        <button class="btn btn-success-soft btn-sm" data-bs-toggle="modal" data-bs-target="#approveModal{{ $sub->id }}">Approve</button>
                                        <button class="btn btn-danger-soft btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $sub->id }}">Reject</button>
                                        <button class="btn btn-info-soft btn-sm" data-bs-toggle="modal" data-bs-target="#resubmitModal{{ $sub->id }}">Ask Resubmit</button>
                                    </div>
                                @else
                                    <span class="small text-muted">{{ $sub->worker_note ?? '—' }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

{{-- Budget Modal --}}
<div class="modal fade" id="budgetModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content p-2 p-md-3">
        <div class="modal-header border-0"><h5 class="modal-title fw-800">Increase Budget</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <form method="POST" action="{{ route('customer.tasks.budget', $task) }}">
                @csrf
                <label class="form-label">Additional Budget Amount</label>
                <div class="input-group">
                    <span class="input-group-text">{{ setting('currency_symbol', '$') }}</span>
                    <input type="number" name="additional_budget" class="form-control" step="0.01" min="1" required>
                </div>
                <div class="form-text mt-2">A {{ $task->service_fee_percent }}% service fee is added on top.</div>
                <button class="btn btn-primary w-100 mt-3"><i class="fa-solid fa-check me-1"></i> Add Funds</button>
            </form>
        </div>
    </div></div>
</div>

{{-- Workers Modal --}}
<div class="modal fade" id="workersModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"><div class="modal-content p-2 p-md-3">
        <div class="modal-header border-0"><h5 class="modal-title fw-800">Add More Workers</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body">
            <form method="POST" action="{{ route('customer.tasks.workers', $task) }}">
                @csrf
                <label class="form-label">Number of Additional Workers</label>
                <input type="number" name="additional_workers" class="form-control" min="1" required>
                <div class="form-text mt-2">Each extra slot costs {{ money($task->reward) }} + {{ $task->service_fee_percent }}% fee.</div>
                <button class="btn btn-primary w-100 mt-3"><i class="fa-solid fa-check me-1"></i> Add Workers</button>
            </form>
        </div>
    </div></div>
</div>

@foreach ($submissions->where('status', 'pending') as $sub)
    <div class="modal fade" id="approveModal{{ $sub->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content p-2 p-md-3">
            <div class="modal-header border-0"><h5 class="modal-title fw-800">Approve Submission</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="small text-muted">Approve {{ $sub->user->name }}'s submission and pay {{ money($task->reward) }}?</p>
                <form method="POST" action="{{ route('customer.submissions.approve', $sub) }}">
                    @csrf
                    <label class="form-label">Optional note</label>
                    <textarea name="note" class="form-control" rows="2"></textarea>
                    <button class="btn btn-success w-100 mt-3"><i class="fa-solid fa-check me-1"></i> Approve & Pay</button>
                </form>
            </div>
        </div></div>
    </div>

    <div class="modal fade" id="rejectModal{{ $sub->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content p-2 p-md-3">
            <div class="modal-header border-0"><h5 class="modal-title fw-800">Reject Submission</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <form method="POST" action="{{ route('customer.submissions.reject', $sub) }}">
                    @csrf
                    <label class="form-label">Reason <span class="text-danger">*</span></label>
                    <textarea name="note" class="form-control" rows="3" required placeholder="Tell the worker why this was rejected"></textarea>
                    <button class="btn btn-danger w-100 mt-3"><i class="fa-solid fa-xmark me-1"></i> Reject</button>
                </form>
            </div>
        </div></div>
    </div>

    <div class="modal fade" id="resubmitModal{{ $sub->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content p-2 p-md-3">
            <div class="modal-header border-0"><h5 class="modal-title fw-800">Request Resubmission</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <form method="POST" action="{{ route('customer.submissions.resubmit', $sub) }}">
                    @csrf
                    <label class="form-label">Feedback <span class="text-danger">*</span></label>
                    <textarea name="note" class="form-control" rows="3" required placeholder="What should the worker fix or redo?"></textarea>
                    <button class="btn btn-info w-100 mt-3"><i class="fa-solid fa-rotate me-1"></i> Request Resubmit</button>
                </form>
            </div>
        </div></div>
    </div>
@endforeach
@endsection
