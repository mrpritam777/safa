@extends('layouts.admin')

@section('title', 'User Detail')
@section('page-title', 'User: ' . $user->name)

@section('content')
<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card card-glass p-4 text-center">
            <img src="{{ $user->avatar_url }}" class="avatar mx-auto mb-3" style="width: 88px; height: 88px; font-size: 1.8rem;" alt="">
            <h5 class="fw-800 mb-1">{{ $user->name }}</h5>
            <p class="text-muted small">{{ $user->email ?? $user->mobile }}</p>
            <div class="d-flex justify-content-center gap-2 flex-wrap mb-3">
                <span class="badge bg-soft-primary">{{ $user->referral_code }}</span>
                <span class="badge bg-soft-{{ $user->kyc_status === 'approved' ? 'success' : ($user->kyc_status === 'pending' ? 'warning' : 'secondary') }}">{{ ucfirst($user->kyc_status) }} KYC</span>
                <span class="badge bg-soft-{{ $user->status === 'active' ? 'success' : ($user->status === 'banned' ? 'danger' : 'warning') }}">{{ ucfirst($user->status) }}</span>
            </div>
            <div class="small text-muted mb-3">
                Joined: {{ $user->created_at->format('d M Y') }}<br>
                Last login: {{ $user->last_login_at?->diffForHumans() ?? 'Never' }}
            </div>
            <div class="row g-2 text-center">
                <div class="col-3"><div class="fw-800">{{ $user->tasks_completed }}</div><div class="small text-muted">Tasks</div></div>
                <div class="col-3"><div class="fw-800">{{ $user->task_submissions_count }}</div><div class="small text-muted">Submits</div></div>
                <div class="col-3"><div class="fw-800">{{ $user->referred_users_count }}</div><div class="small text-muted">Invites</div></div>
                <div class="col-3"><div class="fw-800">{{ money($user->total_earned) }}</div><div class="small text-muted">Earned</div></div>
            </div>
        </div>

        <div class="card p-4 mt-3">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-wallet text-gradient me-1"></i> Balances</h6>
            <div class="row g-2 text-center">
                <div class="col-6"><div class="card-neumorphic p-2"><div class="fw-800">{{ money($user->balance) }}</div><div class="small text-muted">Main</div></div></div>
                <div class="col-6"><div class="card-neumorphic p-2"><div class="fw-800">{{ money($user->pending_balance) }}</div><div class="small text-muted">Pending</div></div></div>
                <div class="col-6"><div class="card-neumorphic p-2"><div class="fw-800">{{ money($user->bonus_balance) }}</div><div class="small text-muted">Bonus</div></div></div>
                <div class="col-6"><div class="card-neumorphic p-2"><div class="fw-800">{{ money($user->referral_balance) }}</div><div class="small text-muted">Referral</div></div></div>
            </div>
        </div>

        <div class="card p-4 mt-3">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-wand-magic-sparkles text-gradient me-1"></i> Adjust Balance</h6>
            <form method="POST" action="{{ route('admin.users.balance', $user) }}" class="d-grid gap-2">
                @csrf
                <div class="input-group">
                    <select class="form-select" name="type" style="max-width: 120px;">
                        <option value="credit">Credit</option>
                        <option value="debit">Debit</option>
                    </select>
                    <input type="number" class="form-control" name="amount" step="0.01" min="0.01" placeholder="Amount" required>
                </div>
                <input type="text" class="form-control" name="description" placeholder="Reason (optional)">
                <button class="btn btn-primary">Apply</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card p-4 mb-3">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-user-shield text-gradient me-1"></i> Account Status</h6>
            <form method="POST" action="{{ route('admin.users.status', $user) }}" class="d-flex gap-2 flex-wrap">
                @csrf
                <select class="form-select" name="status" style="width: auto;">
                    <option value="active" {{ $user->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="suspended" {{ $user->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="banned" {{ $user->status === 'banned' ? 'selected' : '' }}>Banned</option>
                </select>
                <button class="btn btn-outline">Change Status</button>
            </form>
            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="mt-2" onsubmit="return confirm('Delete this user permanently?');">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger-soft"><i class="fa-solid fa-trash me-1"></i> Delete User</button>
            </form>
        </div>

        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-right-left text-gradient me-1"></i> Recent Transactions</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Type</th><th>Description</th><th>Date</th><th>Status</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse ($transactions as $txn)
                            <tr>
                                <td><span class="badge bg-soft-{{ $txn->direction === 'credit' ? 'success' : 'danger' }}">{{ $txn->type_label }}</span></td>
                                <td class="small text-muted">{{ \Illuminate\Support\Str::limit($txn->description ?? '-', 40) }}</td>
                                <td class="small">{{ $txn->created_at->format('d M Y') }}</td>
                                <td><span class="badge bg-soft-{{ $txn->status_color }}">{{ ucfirst($txn->status) }}</span></td>
                                <td class="text-end fw-700 {{ $txn->direction === 'credit' ? 'text-success' : 'text-danger' }}">{{ $txn->direction === 'credit' ? '+' : '-' }}{{ money($txn->amount) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No transactions.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
