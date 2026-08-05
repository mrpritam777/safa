@extends('layouts.user')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-800 mb-1">Welcome back, {{ $user->name }}! 👋</h4>
        <p class="text-muted mb-0"><i class="fa-solid fa-calendar-day me-1"></i>{{ now()->format('l, d F Y') }}</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('tasks.index') }}" class="btn btn-primary"><i class="fa-solid fa-bolt me-1"></i> Earn Now</a>
        <a href="{{ route('user.wallet') }}" class="btn btn-outline"><i class="fa-solid fa-wallet me-1"></i> Wallet</a>
    </div>
</div>

{{-- Balance card + quick stats --}}
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="balance-card h-100">
            <div class="position-relative">
                <div class="label mb-1"><i class="fa-solid fa-wallet me-1"></i> Available Balance</div>
                <div class="amount"><span data-count="{{ $user->availableBalance() }}" data-prefix="{{ setting('currency_symbol', '$') }}" data-decimals="2">0</span></div>
                <div class="d-flex flex-wrap gap-3 mt-3 small">
                    <span><i class="fa-solid fa-bolt me-1"></i>Pending: <strong>{{ money($pendingReward) }}</strong></span>
                    <span><i class="fa-solid fa-gift me-1"></i>Bonus: <strong>{{ money($user->bonus_balance) }}</strong></span>
                    <span><i class="fa-solid fa-user-group me-1"></i>Referral: <strong>{{ money($user->referral_balance) }}</strong></span>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <a href="{{ route('user.wallet') }}" class="btn btn-light btn-sm px-4">Deposit</a>
                    <a href="{{ route('user.wallet') }}" class="btn btn-outline-light btn-sm px-4">Withdraw</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="row g-3">
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon violet"><i class="fa-solid fa-sack-dollar"></i></span>
                        <div>
                            <div class="fw-800 fs-5"><span data-count="{{ $user->total_earned }}" data-prefix="{{ setting('currency_symbol', '$') }}" data-decimals="2">0</span></div>
                            <div class="small text-muted">Total Earnings</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon cyan"><i class="fa-solid fa-arrow-up-from-bracket"></i></span>
                        <div>
                            <div class="fw-800 fs-5"><span data-count="{{ $user->total_withdrawn }}" data-prefix="{{ setting('currency_symbol', '$') }}" data-decimals="2">0</span></div>
                            <div class="small text-muted">Total Withdrawn</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon green"><i class="fa-solid fa-circle-check"></i></span>
                        <div>
                            <div class="fw-800 fs-5" data-count="{{ $user->tasks_completed }}">0</div>
                            <div class="small text-muted">Tasks Done</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon gold"><i class="fa-solid fa-clock"></i></span>
                        <div>
                            <div class="fw-800 fs-5" data-count="{{ \App\Models\Task::where('status', 'active')->count() }}">0</div>
                            <div class="small text-muted">Active Tasks</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon indigo"><i class="fa-solid fa-user-group"></i></span>
                        <div>
                            <div class="fw-800 fs-5"><span data-count="{{ $user->referral_balance }}" data-prefix="{{ setting('currency_symbol', '$') }}" data-decimals="2">0</span></div>
                            <div class="small text-muted">Referral Earnings</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon rose"><i class="fa-solid fa-gift"></i></span>
                        <div>
                            <div class="fw-800 fs-5">{{ $user->checkin_streak }}<span class="fs-6">🔥</span></div>
                            <div class="small text-muted">Daily Streak</div>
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
        <div class="card p-3 p-md-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0"><i class="fa-solid fa-chart-line text-gradient me-1"></i> Earnings vs Spending (last 7 days)</h6>
            </div>
            <div class="chart-box">
                <canvas id="earningChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-3 p-md-4 h-100">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-chart-pie text-gradient me-1"></i> Earnings by Category</h6>
            <div class="chart-box" style="height: 260px;">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>
</div>

{{-- Transactions + Notifications --}}
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0"><i class="fa-solid fa-right-left text-gradient me-1"></i> Recent Transactions</h6>
                <a href="{{ route('user.wallet') }}" class="btn btn-soft btn-sm">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Description</th>
                            <th>Date</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $txn)
                            <tr>
                                <td>
                                    <span class="badge {{ $txn->direction === 'credit' ? 'bg-soft-success' : 'bg-soft-danger' }}">
                                        <i class="fa-solid {{ $txn->direction === 'credit' ? 'fa-arrow-down' : 'fa-arrow-up' }} me-1"></i>{{ $txn->type_label }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ \Illuminate\Support\Str::limit($txn->description ?? '-', 34) }}</td>
                                <td class="small">{{ $txn->created_at->diffForHumans() }}</td>
                                <td class="text-end fw-700 {{ $txn->direction === 'credit' ? 'text-success' : 'text-danger' }}">
                                    {{ $txn->direction === 'credit' ? '+' : '-' }}{{ money($txn->amount) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No transactions yet. Start earning!</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card p-3 p-md-4 mt-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0"><i class="fa-solid fa-paper-plane text-gradient me-1"></i> Recent Submissions</h6>
                <a href="{{ route('tasks.my') }}" class="btn btn-soft btn-sm">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Category</th>
                            <th>Reward</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentSubmissions as $sub)
                            <tr>
                                <td class="small fw-600">{{ \Illuminate\Support\Str::limit($sub->task->title ?? '-', 30) }}</td>
                                <td><span class="badge" style="background: {{ $sub->task->category->color ?? '#6366f1' }}33; color: {{ $sub->task->category->color ?? '#6366f1' }};">{{ $sub->task->category->name ?? '-' }}</span></td>
                                <td class="fw-700">{{ money($sub->task->reward) }}</td>
                                <td>
                                    <span class="badge bg-soft-{{ $sub->status_color }}">
                                        <i class="fa-solid {{ $sub->status === 'approved' ? 'fa-circle-check' : ($sub->status === 'rejected' ? 'fa-circle-xmark' : 'fa-hourglass-half') }} me-1"></i>{{ ucfirst($sub->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No submissions yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-3 p-md-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-700 mb-0"><i class="fa-solid fa-bell text-gradient me-1"></i> Notifications</h6>
                <a href="{{ route('user.notifications') }}" class="btn btn-soft btn-sm">View all</a>
            </div>
            <div class="d-grid gap-2">
                @forelse ($notifications as $notif)
                    <a href="{{ $notif->link ?: route('user.notifications') }}" class="notif-item {{ $notif->is_read ? '' : 'notif-unread' }}" style="text-decoration: none; color: inherit;">
                        <span class="notif-dot" style="background: linear-gradient(135deg, {{ $notif->type === 'bonus' ? '#f59e0b' : ($notif->type === 'task' ? '#6366f1' : '#22d3ee') }}, #8b5cf6);">
                            <i class="fa-solid {{ $notif->type === 'bonus' ? 'fa-gift' : ($notif->type === 'task' ? 'fa-list-check' : 'fa-bell') }}"></i>
                        </span>
                        <span>
                            <span class="fw-700 d-block small">{{ $notif->title }}</span>
                            <span class="small text-muted d-block text-truncate" style="max-width: 220px;">{{ $notif->message }}</span>
                            <span class="small text-muted">{{ $notif->created_at->diffForHumans() }}</span>
                        </span>
                    </a>
                @empty
                    <div class="empty-state py-4">
                        <div class="empty-icon" style="width: 60px; height: 60px; font-size: 1.4rem;"><i class="fa-solid fa-bell-slash"></i></div>
                        <p class="text-muted small mb-0">No notifications yet</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const last7 = @json($last7);

const ctx1 = document.getElementById("earningChart");
if (ctx1) {
    new Chart(ctx1, {
        type: "line",
        data: {
            labels: last7.map(d => new Date(d.date).toLocaleDateString("en-US", { weekday: "short" })),
            datasets: [
                {
                    label: "Earned",
                    data: last7.map(d => d.earned),
                    borderColor: "#10b981",
                    backgroundColor: "rgba(16,185,129,.12)",
                    fill: true,
                    tension: .45,
                    borderWidth: 3,
                    pointBackgroundColor: "#10b981",
                    pointRadius: 4,
                },
                {
                    label: "Spent",
                    data: last7.map(d => d.spent),
                    borderColor: "#f43f5e",
                    backgroundColor: "rgba(244,63,94,.08)",
                    fill: true,
                    tension: .45,
                    borderWidth: 3,
                    pointBackgroundColor: "#f43f5e",
                    pointRadius: 4,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { labels: { usePointStyle: true, padding: 18 } } },
            scales: {
                y: { grid: { color: "rgba(148,163,184,.12)" }, ticks: { callback: v => "{{ setting('currency_symbol', '$') }}" + v } },
                x: { grid: { display: false } },
            },
        },
    });
}

const breakdown = @json($taskTypeBreakdown);
const ctx2 = document.getElementById("categoryChart");
if (ctx2) {
    new Chart(ctx2, {
        type: "doughnut",
        data: {
            labels: Object.keys(breakdown),
            datasets: [{
                data: Object.values(breakdown),
                backgroundColor: ["#6366f1", "#22d3ee", "#f59e0b", "#10b981", "#f43f5e", "#8b5cf6"],
                borderWidth: 0,
                hoverOffset: 8,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: "62%",
            plugins: { legend: { position: "bottom", labels: { usePointStyle: true, padding: 12, boxWidth: 8 } } },
        },
    });
}
</script>
@endpush
