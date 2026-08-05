@extends('layouts.customer')

@section('title', 'Advertiser Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-800 mb-1">Welcome back, {{ $user->name }}! 👋</h4>
        <p class="text-muted mb-0"><i class="fa-solid fa-calendar-day me-1"></i>{{ now()->format('l, d F Y') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('customer.tasks.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i> Create Task</a>
        <a href="{{ route('customer.wallet') }}" class="btn btn-outline"><i class="fa-solid fa-wallet me-1"></i> Wallet</a>
    </div>
</div>

{{-- Balance card + key stats --}}
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="balance-card h-100">
            <div class="position-relative">
                <div class="label mb-1"><i class="fa-solid fa-wallet me-1"></i> Wallet Balance</div>
                <div class="amount"><span data-count="{{ $stats['balance'] }}" data-prefix="{{ setting('currency_symbol', '$') }}" data-decimals="2">0</span></div>
                <div class="d-flex flex-wrap gap-3 mt-3 small">
                    <span><i class="fa-solid fa-bullhorn me-1"></i>Total Spent: <strong>{{ money($stats['total_spent']) }}</strong></span>
                    <span><i class="fa-solid fa-circle-dollar-to-slot me-1"></i>Remaining Budget: <strong>{{ money($stats['remaining_budget']) }}</strong></span>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('customer.wallet') }}" class="btn btn-light btn-sm px-4">Deposit</a>
                    <a href="{{ route('customer.tasks.create') }}" class="btn btn-outline-light btn-sm px-4">Advertise</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="row g-3">
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon violet"><i class="fa-solid fa-layer-group"></i></span>
                        <div>
                            <div class="fw-800 fs-5" data-count="{{ $stats['total_tasks'] }}">0</div>
                            <div class="small text-muted">Total Tasks</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon green"><i class="fa-solid fa-bullhorn"></i></span>
                        <div>
                            <div class="fw-800 fs-5" data-count="{{ $stats['active_tasks'] }}">0</div>
                            <div class="small text-muted">Active</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon gold"><i class="fa-solid fa-hourglass-half"></i></span>
                        <div>
                            <div class="fw-800 fs-5" data-count="{{ $stats['pending_tasks'] }}">0</div>
                            <div class="small text-muted">Pending Approval</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon cyan"><i class="fa-solid fa-circle-check"></i></span>
                        <div>
                            <div class="fw-800 fs-5" data-count="{{ $stats['completed_tasks'] }}">0</div>
                            <div class="small text-muted">Completed</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon red"><i class="fa-solid fa-money-bill-wave"></i></span>
                        <div>
                            <div class="fw-800 fs-5"><span data-count="{{ $stats['total_spent'] }}" data-prefix="{{ setting('currency_symbol', '$') }}" data-decimals="2">0</span></div>
                            <div class="small text-muted">Total Spent</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon violet"><i class="fa-solid fa-user-check"></i></span>
                        <div>
                            <div class="fw-800 fs-5" data-count="{{ $stats['participants'] }}">0</div>
                            <div class="small text-muted">Participants</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Charts --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0"><i class="fa-solid fa-chart-line text-gradient me-1"></i> Participants & Spend (14 days)</h6>
                <a href="{{ route('customer.analytics') }}" class="btn btn-soft btn-sm">Full Analytics</a>
            </div>
            <canvas id="spendChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-4 h-100">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-bell text-gradient me-1"></i> Recent Activity</h6>
            <div class="d-grid gap-2" style="max-height: 300px; overflow-y: auto;">
                @forelse ($recentSubmissions as $sub)
                    <div class="d-flex align-items-center gap-2 p-2 rounded-3 bg-soft">
                        <img src="{{ $sub->user->avatar_url }}" class="avatar avatar-sm" alt="">
                        <div class="lh-sm small">
                            <div class="fw-600">{{ $sub->user->name }}</div>
                            <div class="text-muted">{{ $sub->task->title }} · {{ $sub->status }}</div>
                        </div>
                        <span class="ms-auto small text-muted">{{ $sub->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">No activity yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Recent tasks + transactions --}}
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0"><i class="fa-solid fa-bullhorn text-gradient me-1"></i> Recent Tasks</h6>
                <a href="{{ route('customer.tasks.index') }}" class="btn btn-soft btn-sm">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr><th>Task</th><th>Status</th><th class="text-end">Budget</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentTasks as $task)
                            <tr>
                                <td>
                                    <div class="fw-600 small">{{ \Illuminate\Support\Str::limit($task->title, 34) }}</div>
                                    <div class="small text-muted">{{ task_type_label($task->task_type) }}</div>
                                </td>
                                <td><span class="badge bg-soft-{{ $task->statusColor() }}">{{ ucfirst($task->status) }}</span></td>
                                <td class="text-end small">{{ money($task->budget_spent) }} / {{ money($task->budget) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No tasks yet. <a href="{{ route('customer.tasks.create') }}">Create your first task</a>.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0"><i class="fa-solid fa-arrow-right-arrow-left text-gradient me-1"></i> Transactions</h6>
                <a href="{{ route('customer.wallet') }}" class="btn btn-soft btn-sm">Wallet</a>
            </div>
            <div class="d-grid gap-2" style="max-height: 320px; overflow-y: auto;">
                @forelse ($transactions as $txn)
                    <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-soft">
                        <div class="lh-sm small">
                            <div class="fw-600">{{ ucwords(str_replace('_', ' ', $txn->type)) }}</div>
                            <div class="text-muted">{{ $txn->created_at->diffForHumans() }}</div>
                        </div>
                        <span class="fw-700 {{ $txn->direction === 'credit' ? 'text-success' : 'text-danger' }}">
                            {{ $txn->direction === 'credit' ? '+' : '-' }}{{ money($txn->amount) }}
                        </span>
                    </div>
                @empty
                    <div class="text-center text-muted py-4">No transactions yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const daily = @json($last14);
new Chart(document.getElementById('spendChart'), {
    data: {
        labels: daily.map(d => d.date),
        datasets: [
            {
                label: 'Budget Spent',
                data: daily.map(d => d.spent),
                borderColor: '#6366f1',
                backgroundColor: 'rgba(99,102,241,.15)',
                fill: true,
                tension: .4,
                yAxisID: 'y'
            },
            {
                label: 'Participants',
                data: daily.map(d => d.participants),
                borderColor: '#22d3ee',
                backgroundColor: 'rgba(34,211,238,.15)',
                fill: true,
                tension: .4,
                yAxisID: 'y1'
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: { legend: { position: 'top' } },
        scales: {
            y: { beginAtZero: true, position: 'left' },
            y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false } }
        }
    }
});
</script>
@endpush
