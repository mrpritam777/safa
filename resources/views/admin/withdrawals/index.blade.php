@extends('layouts.admin')

@section('title', 'Withdrawals')
@section('page-title', 'Withdrawal Payouts')

@section('content')
<div class="card p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-700 mb-0"><i class="fa-solid fa-arrow-up-from-bracket text-gradient me-1"></i> Withdrawal Requests</h6>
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
                    <th class="text-end">Net</th>
                    <th>Account</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($withdrawals as $w)
                    <tr>
                        <td class="small text-muted">{{ $w->withdrawal_id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $w->user->avatar_url }}" class="avatar avatar-sm" alt="">
                                <div>
                                    <div class="fw-600 small">{{ $w->user->name }}</div>
                                    <div class="small text-muted">{{ $w->user->mobile }}</div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge bg-soft-primary">{{ $w->method_label }}</span></td>
                        <td class="text-end fw-700">{{ money($w->amount) }}</td>
                        <td class="text-end text-success">{{ money($w->net_amount) }}</td>
                        <td>
                            @php
                                $acc = is_array($w->account_details) ? $w->account_details : [];
                            @endphp
                            <span class="small text-muted">{{ $acc['upi'] ?? $acc['wallet_address'] ?? $acc['account_name'] ?? $acc['paypal_email'] ?? $acc['bank_name'] ?? '-' }}</span>
                            @if ($w->admin_note)
                                <div class="small text-muted">Note: {{ $w->admin_note }}</div>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $w->created_at->format('d M, h:i A') }}</td>
                        <td><span class="badge bg-soft-{{ $w->status_color }}">{{ ucfirst($w->status) }}</span></td>
                        <td class="text-end">
                            @if ($w->status === 'pending')
                                <form method="POST" action="{{ route('admin.withdrawals.approve', $w) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-success-soft btn-sm" onclick="return confirm('Mark this payout as sent?')"><i class="fa-solid fa-check me-1"></i>Paid</button>
                                </form>
                                <button class="btn btn-danger-soft btn-sm" data-bs-toggle="modal" data-bs-target="#rejectWd{{ $w->id }}"><i class="fa-solid fa-xmark me-1"></i></button>
                            @endif
                        </td>
                    </tr>

                    @if ($w->status === 'pending')
                        <div class="modal fade" id="rejectWd{{ $w->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content p-2">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title fw-800">Reject Withdrawal</h5>
                                        <button class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" action="{{ route('admin.withdrawals.reject', $w) }}">
                                            @csrf
                                            <label class="form-label">Reason</label>
                                            <textarea class="form-control" name="note" rows="3" placeholder="Reason for rejection" required></textarea>
                                            <button class="btn btn-danger-soft w-100 mt-3">Reject & Refund</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">No withdrawals found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $withdrawals->links() }}</div>
</div>
@endsection
