@extends('layouts.admin')

@section('title', 'Task Submissions')
@section('page-title', 'Submission Review')

@section('content')
<div class="card p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-700 mb-0"><i class="fa-solid fa-paper-plane text-gradient me-1"></i> Submissions</h6>
        <div class="d-flex gap-2">
            <a href="{{ request()->fullUrlWithQuery(['status' => '']) }}" class="btn btn-soft btn-sm {{ !request('status') ? 'active' : '' }}">All</a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}" class="btn btn-soft btn-sm {{ request('status') == 'pending' ? 'active' : '' }}">Pending</a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'approved']) }}" class="btn btn-soft btn-sm {{ request('status') == 'approved' ? 'active' : '' }}">Approved</a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'rejected']) }}" class="btn btn-soft btn-sm {{ request('status') == 'rejected' ? 'active' : '' }}">Rejected</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>User</th>
                    <th>Reward</th>
                    <th>Proof</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($submissions as $sub)
                    <tr>
                        <td>
                            <div class="fw-600">{{ \Illuminate\Support\Str::limit($sub->task->title ?? '-', 30) }}</div>
                            <div class="small text-muted">{{ $sub->task->category->name ?? '' }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $sub->user->avatar_url }}" class="avatar avatar-sm" alt="">
                                <div>
                                    <div class="fw-600 small">{{ $sub->user->name }}</div>
                                    <div class="small text-muted">{{ $sub->username ? '@' . $sub->username : '' }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="fw-700 text-success">{{ money($sub->task->reward ?? 0) }}</td>
                        <td>
                            @if ($sub->screenshot_path)
                                <a href="{{ asset('storage/' . $sub->screenshot_path) }}" target="_blank" class="btn btn-icon btn-outline btn-sm" title="View proof"><i class="fa-solid fa-image"></i></a>
                            @endif
                            @if ($sub->proof_text)
                                <button class="btn btn-icon btn-outline btn-sm" data-bs-toggle="popover" data-bs-content="{{ $sub->proof_text }}" title="Proof text"><i class="fa-solid fa-comment"></i></button>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $sub->created_at->diffForHumans() }}</td>
                        <td><span class="badge bg-soft-{{ $sub->status_color }}">{{ ucfirst($sub->status) }}</span></td>
                        <td class="text-end">
                            @if ($sub->status === 'pending')
                                <form method="POST" action="{{ route('admin.submissions.approve', $sub) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-success-soft btn-sm" onclick="return confirm('Approve and pay this user?')"><i class="fa-solid fa-check me-1"></i>Approve</button>
                                </form>
                                <button class="btn btn-danger-soft btn-sm" data-bs-toggle="modal" data-bs-target="#rejectSub{{ $sub->id }}"><i class="fa-solid fa-xmark me-1"></i>Reject</button>
                            @else
                                <span class="small text-muted">{{ $sub->reviewed_at?->diffForHumans() }}</span>
                            @endif
                        </td>
                    </tr>

                    @if ($sub->status === 'pending')
                        <div class="modal fade" id="rejectSub{{ $sub->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content p-2">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title fw-800">Reject Submission</h5>
                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" action="{{ route('admin.submissions.reject', $sub) }}">
                                            @csrf
                                            <label class="form-label">Reason</label>
                                            <textarea class="form-control" name="note" rows="3" placeholder="Why was this rejected?" required></textarea>
                                            <button class="btn btn-danger-soft w-100 mt-3">Reject & Release</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No submissions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $submissions->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-bs-toggle="popover"]').forEach(el => {
    new bootstrap.Popover(el, { html: true, container: 'body' });
});
</script>
@endpush
