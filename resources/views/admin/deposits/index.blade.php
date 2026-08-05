@extends('layouts.admin')

@section('title', 'Deposits')
@section('page-title', 'Deposit Approval')

@section('content')
<div class="card p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-700 mb-0"><i class="fa-solid fa-arrow-down-to-bracket text-gradient me-1"></i> Deposit Requests</h6>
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
                    <th>ID</th>
                    <th>User</th>
                    <th>Method</th>
                    <th class="text-end">Amount</th>
                    <th>Reference</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($deposits as $d)
                    <tr>
                        <td class="small text-muted">{{ $d->deposit_id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $d->user->avatar_url }}" class="avatar avatar-sm" alt="">
                                <span class="fw-600 small">{{ $d->user->name }}</span>
                            </div>
                        </td>
                        <td><span class="badge bg-soft-primary">{{ $d->method_label }}</span></td>
                        <td class="text-end fw-700">{{ money($d->amount) }}</td>
                        <td>
                            @if ($d->screenshot_path)
                                <a href="{{ asset('storage/' . $d->screenshot_path) }}" target="_blank" class="btn btn-icon btn-outline btn-sm" title="View screenshot"><i class="fa-solid fa-image"></i></a>
                            @endif
                            <span class="small text-muted">{{ \Illuminate\Support\Str::limit($d->transaction_reference ?? '-', 12) }}</span>
                        </td>
                        <td class="small text-muted">{{ $d->created_at->format('d M, h:i A') }}</td>
                        <td><span class="badge bg-soft-{{ $d->status_color }}">{{ ucfirst($d->status) }}</span></td>
                        <td class="text-end">
                            @if ($d->status === 'pending')
                                <form method="POST" action="{{ route('admin.deposits.approve', $d) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-success-soft btn-sm" onclick="return confirm('Approve deposit and credit the user?')"><i class="fa-solid fa-check me-1"></i>Approve</button>
                                </form>
                                <button class="btn btn-danger-soft btn-sm" data-bs-toggle="modal" data-bs-target="#rejectDep{{ $d->id }}"><i class="fa-solid fa-xmark me-1"></i></button>
                            @endif
                        </td>
                    </tr>

                    @if ($d->status === 'pending')
                        <div class="modal fade" id="rejectDep{{ $d->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content p-2">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title fw-800">Reject Deposit</h5>
                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" action="{{ route('admin.deposits.reject', $d) }}">
                                            @csrf
                                            <label class="form-label">Reason</label>
                                            <textarea class="form-control" name="note" rows="3" placeholder="Reason for rejection" required></textarea>
                                            <button class="btn btn-danger-soft w-100 mt-3">Reject</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No deposits found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $deposits->links() }}</div>
</div>
@endsection
