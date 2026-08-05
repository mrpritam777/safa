@extends('layouts.customer')

@section('title', 'Submissions')
@section('page-title', 'Submissions')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-800 mb-1">Submission Inbox</h4>
        <p class="text-muted mb-0">Review and act on submissions from workers.</p>
    </div>
</div>

<div class="card p-3 mb-4">
    <form method="GET" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small text-muted mb-1">Task</label>
            <select name="task" class="form-select">
                <option value="">All Tasks</option>
                @foreach ($tasks as $t)
                    <option value="{{ $t->id }}" {{ request('task') == $t->id ? 'selected' : '' }}>{{ $t->title }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small text-muted mb-1">Status</label>
            <select name="status" class="form-select">
                <option value="">All</option>
                @foreach (['pending', 'approved', 'rejected', 'resubmit'] as $s)
                    <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-soft w-100"><i class="fa-solid fa-filter me-1"></i> Filter</button>
        </div>
    </form>
</div>

<div class="card p-4">
    @if ($submissions->isEmpty())
        <div class="text-center text-muted py-5">No submissions match your filters.</div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Worker</th><th>Task</th><th>Proof</th><th>Status</th><th>Submitted</th><th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($submissions as $sub)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $sub->user->avatar_url }}" class="avatar avatar-sm" alt="">
                                    <div>
                                        <div class="fw-600 small">{{ $sub->user->name }}</div>
                                        <div class="small text-muted">{{ $sub->user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-600 small">{{ \Illuminate\Support\Str::limit($sub->task->title, 28) }}</div>
                                <div class="small text-muted">{{ money($sub->task->reward) }} reward</div>
                            </td>
                            <td>
                                @if ($sub->screenshot_path)
                                    <a href="{{ asset('storage/' . $sub->screenshot_path) }}" target="_blank" class="btn btn-soft btn-sm"><i class="fa-solid fa-image me-1"></i> View</a>
                                @else
                                    <span class="small text-muted">{{ \Illuminate\Support\Str::limit($sub->proof_text ?? '—', 30) }}</span>
                                @endif
                            </td>
                            <td><span class="badge bg-soft-{{ $sub->statusColor }}">{{ ucfirst($sub->status) }}</span></td>
                            <td class="small text-muted">{{ $sub->created_at->diffForHumans() }}</td>
                            <td class="text-end">
                                @if ($sub->status === 'pending')
                                    <div class="d-flex gap-1 justify-content-end">
                                        <button class="btn btn-success-soft btn-sm" data-bs-toggle="modal" data-bs-target="#approve{{ $sub->id }}">Approve</button>
                                        <button class="btn btn-danger-soft btn-sm" data-bs-toggle="modal" data-bs-target="#reject{{ $sub->id }}">Reject</button>
                                        <button class="btn btn-info-soft btn-sm" data-bs-toggle="modal" data-bs-target="#resubmit{{ $sub->id }}">Resubmit</button>
                                    </div>
                                @else
                                    <button class="btn btn-soft btn-sm" data-bs-toggle="modal" data-bs-target="#detail{{ $sub->id }}">Detail</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $submissions->links() }}</div>
    @endif
</div>

@foreach ($submissions as $sub)
    <div class="modal fade" id="approve{{ $sub->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content p-2 p-md-3">
            <div class="modal-header border-0"><h5 class="modal-title fw-800">Approve Submission</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <p class="small text-muted">Approve {{ $sub->user->name }}'s submission for "{{ $sub->task->title }}"? {{ money($sub->task->reward) }} will be paid.</p>
                <form method="POST" action="{{ route('customer.submissions.approve', $sub) }}">
                    @csrf
                    <label class="form-label">Optional note</label>
                    <textarea name="note" class="form-control" rows="2"></textarea>
                    <button class="btn btn-success w-100 mt-3"><i class="fa-solid fa-check me-1"></i> Approve & Pay</button>
                </form>
            </div>
        </div></div>
    </div>

    <div class="modal fade" id="reject{{ $sub->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content p-2 p-md-3">
            <div class="modal-header border-0"><h5 class="modal-title fw-800">Reject Submission</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <form method="POST" action="{{ route('customer.submissions.reject', $sub) }}">
                    @csrf
                    <label class="form-label">Reason <span class="text-danger">*</span></label>
                    <textarea name="note" class="form-control" rows="3" required></textarea>
                    <button class="btn btn-danger w-100 mt-3"><i class="fa-solid fa-xmark me-1"></i> Reject</button>
                </form>
            </div>
        </div></div>
    </div>

    <div class="modal fade" id="resubmit{{ $sub->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><div class="modal-content p-2 p-md-3">
            <div class="modal-header border-0"><h5 class="modal-title fw-800">Request Resubmission</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <form method="POST" action="{{ route('customer.submissions.resubmit', $sub) }}">
                    @csrf
                    <label class="form-label">Feedback <span class="text-danger">*</span></label>
                    <textarea name="note" class="form-control" rows="3" required></textarea>
                    <button class="btn btn-info w-100 mt-3"><i class="fa-solid fa-rotate me-1"></i> Request Resubmit</button>
                </form>
            </div>
        </div></div>
    </div>

    <div class="modal fade" id="detail{{ $sub->id }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content p-2 p-md-3">
            <div class="modal-header border-0"><h5 class="modal-title fw-800">Submission Detail</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="small text-muted mb-1">Proof / Note</div>
                        <div class="bg-soft rounded-3 p-3 small">{{ $sub->proof_text ?? '—' }}</div>
                    </div>
                    <div class="col-md-6">
                        <div class="small text-muted mb-1">Username Provided</div>
                        <div class="bg-soft rounded-3 p-3 small">{{ $sub->username ?? '—' }}</div>
                    </div>
                    @if ($sub->screenshot_path)
                        <div class="col-12">
                            <div class="small text-muted mb-1">Screenshot</div>
                            <a href="{{ asset('storage/' . $sub->screenshot_path) }}" target="_blank">
                                <img src="{{ asset('storage/' . $sub->screenshot_path) }}" class="img-fluid rounded-3" style="max-height: 240px;">
                            </a>
                        </div>
                    @endif
                    @if ($sub->worker_note)
                        <div class="col-12">
                            <div class="small text-muted mb-1">Reviewer Note</div>
                            <div class="bg-soft rounded-3 p-3 small">{{ $sub->worker_note }}</div>
                        </div>
                    @endif
                </div>
            </div>
        </div></div>
    </div>
@endforeach
@endsection
