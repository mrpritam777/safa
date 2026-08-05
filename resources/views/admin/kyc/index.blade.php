@extends('layouts.admin')

@section('title', 'KYC Verifications')
@section('page-title', 'KYC Review')

@section('content')
<div class="card p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-700 mb-0"><i class="fa-solid fa-id-card text-gradient me-1"></i> KYC Submissions</h6>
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
                    <th>User</th>
                    <th>Type</th>
                    <th>Docs</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kycs as $k)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $k->user->avatar_url }}" class="avatar avatar-sm" alt="">
                                <div>
                                    <div class="fw-600 small">{{ $k->user->name }}</div>
                                    <div class="small text-muted">{{ $k->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-soft-primary">{{ ucfirst($k->document_type) }}</span></td>
                        <td>
                            <a href="{{ asset('storage/' . $k->front_image) }}" target="_blank" class="btn btn-icon btn-outline btn-sm" title="Front"><i class="fa-solid fa-id-card"></i></a>
                            @if ($k->back_image)
                                <a href="{{ asset('storage/' . $k->back_image) }}" target="_blank" class="btn btn-icon btn-outline btn-sm" title="Back"><i class="fa-solid fa-id-card-clip"></i></a>
                            @endif
                            @if ($k->selfie)
                                <a href="{{ asset('storage/' . $k->selfie) }}" target="_blank" class="btn btn-icon btn-outline btn-sm" title="Selfie"><i class="fa-solid fa-user"></i></a>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $k->created_at->diffForHumans() }}</td>
                        <td>
                            <span class="badge bg-soft-{{ $k->status_color }}">{{ ucfirst($k->status) }}</span>
                            @if ($k->admin_note)
                                <div class="small text-muted">{{ $k->admin_note }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            @if ($k->status === 'pending')
                                <form method="POST" action="{{ route('admin.kyc.approve', $k) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-success-soft btn-sm" onclick="return confirm('Approve KYC?')"><i class="fa-solid fa-check me-1"></i>Approve</button>
                                </form>
                                <button class="btn btn-danger-soft btn-sm" data-bs-toggle="modal" data-bs-target="#rejectKyc{{ $k->id }}"><i class="fa-solid fa-xmark me-1"></i></button>
                            @endif
                        </td>
                    </tr>

                    @if ($k->status === 'pending')
                        <div class="modal fade" id="rejectKyc{{ $k->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content p-2">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title fw-800">Reject KYC</h5>
                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" action="{{ route('admin.kyc.reject', $k) }}">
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
                    <tr><td colspan="6" class="text-center text-muted py-4">No KYC submissions found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $kycs->links() }}</div>
</div>
@endsection
