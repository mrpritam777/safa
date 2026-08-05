@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @php
        $cards = [
            ['label' => 'Total Users', 'value' => $stats['total_users'], 'icon' => 'fa-users', 'cls' => 'violet'],
            ['label' => 'Active Users', 'value' => $stats['active_users'], 'icon' => 'fa-user-check', 'cls' => 'green'],
            ['label' => 'Active Tasks', 'value' => $stats['active_tasks'], 'icon' => 'fa-list-check', 'cls' => 'cyan'],
            ['label' => 'Total Revenue', 'value' => money($revenue), 'icon' => 'fa-sack-dollar', 'cls' => 'gold'],
            ['label' => 'Paid Out', 'value' => money($paidOut), 'icon' => 'fa-arrow-up-from-bracket', 'cls' => 'rose'],
            ['label' => 'Pending Submissions', 'value' => $stats['pending_submissions'], 'icon' => 'fa-paper-plane', 'cls' => 'indigo'],
        ];
    @endphp
    @foreach ($cards as $card)
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card stat-card p-3 h-100">
                <div class="d-flex align-items-center gap-2">
                    <span class="stat-icon {{ $card['cls'] }}" style="width: 42px; height: 42px; font-size: 1rem;"><i class="fa-solid {{ $card['icon'] }}"></i></span>
                    <div class="small text-muted">{{ $card['label'] }}</div>
                </div>
                <div class="fw-800 fs-5 mt-2">{{ $card['value'] }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="card p-3 p-md-4 h-100">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-bell text-gradient me-1"></i> Pending Actions</h6>
            <div class="d-grid gap-2">
                <a href="{{ route('admin.submissions.index', ['status' => 'pending']) }}" class="notif-item {{ $stats['pending_submissions'] ? 'notif-unread' : '' }}">
                    <span class="notif-dot" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);"><i class="fa-solid fa-paper-plane"></i></span>
                    <span><span class="fw-700 d-block">{{ $stats['pending_submissions'] }} task submission(s)</span><span class="small text-muted">awaiting review</span></span>
                </a>
                <a href="{{ route('admin.deposits.index', ['status' => 'pending']) }}" class="notif-item {{ $stats['pending_deposits'] ? 'notif-unread' : '' }}">
                    <span class="notif-dot" style="background: linear-gradient(135deg, #10b981, #34d399);"><i class="fa-solid fa-arrow-down-to-bracket"></i></span>
                    <span><span class="fw-700 d-block">{{ $stats['pending_deposits'] }} deposit(s)</span><span class="small text-muted">awaiting approval</span></span>
                </a>
                <a href="{{ route('admin.withdrawals.index', ['status' => 'pending']) }}" class="notif-item {{ $stats['pending_withdrawals'] ? 'notif-unread' : '' }}">
                    <span class="notif-dot" style="background: linear-gradient(135deg, #f59e0b, #f97316);"><i class="fa-solid fa-arrow-up-from-bracket"></i></span>
                    <span><span class="fw-700 d-block">{{ $stats['pending_withdrawals'] }} withdrawal(s)</span><span class="small text-muted">awaiting processing</span></span>
                </a>
                <a href="{{ route('admin.kyc.index', ['status' => 'pending']) }}" class="notif-item {{ $stats['pending_kyc'] ? 'notif-unread' : '' }}">
                    <span class="notif-dot" style="background: linear-gradient(135deg, #22d3ee, #0ea5e9);"><i class="fa-solid fa-id-card"></i></span>
                    <span><span class="fw-700 d-block">{{ $stats['pending_kyc'] }} KYC request(s)</span><span class="small text-muted">awaiting verification</span></span>
                </a>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card p-3 p-md-4 h-100">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-chart-line text-gradient me-1"></i> Platform Activity (14 days)</h6>
            <div class="chart-box">
                <canvas id="adminChart"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-3 p-md-4 h-100">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-users text-gradient me-1"></i> Recent Users</h6>
            <div class="d-grid gap-2">
                @foreach ($recentUsers as $u)
                    <a href="{{ route('admin.users.show', $u) }}" class="d-flex align-items-center gap-2 p-2 rounded-3" style="background: var(--sf-bg-soft); text-decoration: none; color: inherit;">
                        <img src="{{ $u->avatar_url }}" class="avatar avatar-sm" alt="">
                        <div class="flex-grow-1">
                            <div class="fw-600 small">{{ $u->name }}</div>
                            <div class="small text-muted">{{ $u->email ?? $u->mobile }}</div>
                        </div>
                        <span class="badge bg-soft-{{ $u->status === 'active' ? 'success' : ($u->status === 'banned' ? 'danger' : 'warning') }}">{{ ucfirst($u->status) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-3 p-md-4 h-100">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-arrow-down-to-bracket text-gradient me-1"></i> Recent Deposits</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>User</th><th>Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($recentDeposits as $d)
                            <tr>
                                <td class="small fw-600">{{ \Illuminate\Support\Str::limit($d->user->name ?? '-', 14) }}</td>
                                <td class="fw-700">{{ money($d->amount) }}</td>
                                <td><span class="badge bg-soft-{{ $d->status_color }}">{{ ucfirst($d->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-3 p-md-4 h-100">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-arrow-up-from-bracket text-gradient me-1"></i> Recent Withdrawals</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>User</th><th>Net</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($recentWithdrawals as $w)
                            <tr>
                                <td class="small fw-600">{{ \Illuminate\Support\Str::limit($w->user->name ?? '-', 14) }}</td>
                                <td class="fw-700">{{ money($w->net_amount) }}</td>
                                <td><span class="badge bg-soft-{{ $w->status_color }}">{{ ucfirst($w->status) }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const data = @json($last14);
new Chart(document.getElementById("adminChart"), {
    type: "bar",
    data: {
        labels: data.map(d => new Date(d.date).toLocaleDateString("en-US", { day: "numeric", month: "short" })),
        datasets: [
            {
                label: "Deposits",
                data: data.map(d => d.deposits),
                backgroundColor: "rgba(16,185,129,.7)",
                borderRadius: 6,
            },
            {
                label: "Payouts",
                data: data.map(d => d.payouts),
                backgroundColor: "rgba(244,63,94,.7)",
                borderRadius: 6,
            },
            {
                label: "Tasks completed",
                data: data.map(d => d.tasks),
                backgroundColor: "rgba(99,102,241,.7)",
                borderRadius: 6,
            },
        ],
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { labels: { usePointStyle: true, padding: 16 } } },
        scales: {
            y: { grid: { color: "rgba(148,163,184,.12)" } },
            x: { grid: { display: false } },
        },
    },
});
</script>
@endpush
