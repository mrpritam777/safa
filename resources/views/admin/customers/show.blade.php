@extends('layouts.admin')

@section('title', $customer->name)
@section('page-title', 'Advertiser Details')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div class="d-flex align-items-center gap-3">
        <img src="{{ $customer->avatar_url }}" class="avatar avatar-lg" alt="">
        <div>
            <h4 class="fw-800 mb-0">{{ $customer->name }}</h4>
            <div class="text-muted small">{{ $customer->company ?? 'Independent advertiser' }} · {{ $customer->email ?? $customer->mobile }}</div>
        </div>
    </div>
    <div class="d-flex gap-2">
        <span class="badge bg-soft-{{ $customer->status === 'active' ? 'success' : ($customer->status === 'pending' ? 'warning' : 'danger') }} align-self-center">{{ ucfirst($customer->status) }}</span>
        @if ($customer->status === 'pending')
            <form method="POST" action="{{ route('admin.customers.approve', $customer) }}">
                @csrf
                <button class="btn btn-success"><i class="fa-solid fa-circle-check me-1"></i> Approve</button>
            </form>
        @elseif ($customer->status === 'active')
            <form method="POST" action="{{ route('admin.customers.suspend', $customer) }}" data-confirm="Suspend this advertiser account?">
                @csrf
                <button class="btn btn-warning"><i class="fa-solid fa-pause me-1"></i> Suspend</button>
            </form>
        @else
            <form method="POST" action="{{ route('admin.customers.activate', $customer) }}">
                @csrf
                <button class="btn btn-success-soft"><i class="fa-solid fa-play me-1"></i> Reactivate</button>
            </form>
        @endif
        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left me-1"></i> Back</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card stat-card p-3"><div class="small text-muted">Wallet Balance</div><div class="fw-800 fs-5">{{ money($customer->availableBalance()) }}</div></div></div>
    <div class="col-md-3"><div class="card stat-card p-3"><div class="small text-muted">Total Deposited</div><div class="fw-800 fs-5">{{ money($customer->total_deposited) }}</div></div></div>
    <div class="col-md-3"><div class="card stat-card p-3"><div class="small text-muted">Tasks Created</div><div class="fw-800 fs-5" data-count="{{ $tasks->count() }}">0</div></div></div>
    <div class="col-md-3"><div class="card stat-card p-3"><div class="small text-muted">Member Since</div><div class="fw-800 fs-6">{{ $customer->created_at->format('d M Y') }}</div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0"><i class="fa-solid fa-bullhorn text-gradient me-1"></i> Advertiser Tasks</h6>
            </div>
            @if ($tasks->isEmpty())
                <div class="text-center text-muted py-4">No tasks created yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Task</th><th>Status</th><th>Budget</th><th>Submissions</th></tr></thead>
                        <tbody>
                            @foreach ($tasks as $task)
                                <tr>
                                    <td>
                                        <div class="fw-600 small">{{ \Illuminate\Support\Str::limit($task->title, 30) }}</div>
                                        <div class="small text-muted">{{ task_type_label($task->task_type) }}</div>
                                    </td>
                                    <td><span class="badge bg-soft-{{ $task->statusColor() }}">{{ ucfirst($task->status) }}</span></td>
                                    <td class="small">{{ money($task->budget_spent) }} / {{ money($task->budget) }}</td>
                                    <td>{{ $task->submissions_count }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-arrow-right-arrow-left text-gradient me-1"></i> Recent Transactions</h6>
            @if ($transactions->isEmpty())
                <div class="text-center text-muted py-4">No transactions.</div>
            @else
                <div class="d-grid gap-2">
                    @foreach ($transactions as $txn)
                        <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-soft">
                            <div class="lh-sm small">
                                <div class="fw-600">{{ $txn->type_label }}</div>
                                <div class="text-muted">{{ $txn->created_at->diffForHumans() }}</div>
                            </div>
                            <span class="fw-700 {{ $txn->direction === 'credit' ? 'text-success' : 'text-danger' }}">
                                {{ $txn->direction === 'credit' ? '+' : '-' }}{{ money($txn->amount) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
