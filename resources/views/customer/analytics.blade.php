@extends('layouts.customer')

@section('title', 'Analytics')
@section('page-title', 'Analytics')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-800 mb-1">Campaign Analytics</h4>
        <p class="text-muted mb-0">Track the performance of your advertising campaigns.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <span class="stat-icon violet"><i class="fa-solid fa-bullhorn"></i></span>
                <div><div class="fw-800 fs-5" data-count="{{ $tasks->count() }}">0</div><div class="small text-muted">Total Tasks</div></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <span class="stat-icon green"><i class="fa-solid fa-users"></i></span>
                <div><div class="fw-800 fs-5" data-count="{{ $totalApproved }}">0</div><div class="small text-muted">Completed</div></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <span class="stat-icon gold"><i class="fa-solid fa-money-bill-wave"></i></span>
                <div><div class="fw-800 fs-5"><span data-count="{{ $totalSpent }}" data-prefix="{{ setting('currency_symbol', '$') }}" data-decimals="2">0</span></div><div class="small text-muted">Total Spent</div></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card p-3">
            <div class="d-flex align-items-center gap-3">
                <span class="stat-icon cyan"><i class="fa-solid fa-percent"></i></span>
                <div><div class="fw-800 fs-5">{{ $completionRate }}%</div><div class="small text-muted">Completion Rate</div></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-chart-line text-gradient me-1"></i> Participants & Spend (14 days)</h6>
            <canvas id="analyticsChart" height="120"></canvas>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-chart-pie text-gradient me-1"></i> Budget Distribution</h6>
            <canvas id="budgetChart" height="240"></canvas>
            <div class="d-flex justify-content-between small mt-3 border-top pt-3">
                <span class="text-muted">Total Budget</span>
                <strong>{{ money($totalBudget) }}</strong>
            </div>
            <div class="d-flex justify-content-between small mt-1">
                <span class="text-muted">Remaining</span>
                <strong class="text-success">{{ money($remaining) }}</strong>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-ranking-star text-gradient me-1"></i> Top Performing Tasks</h6>
            @if ($topTasks->isEmpty())
                <div class="text-center text-muted py-4">No data yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Task</th><th>Submissions</th><th>Completed</th><th>Rate</th><th class="text-end">Spent</th></tr></thead>
                        <tbody>
                            @foreach ($topTasks as $t)
                                <tr>
                                    <td class="fw-600 small">{{ \Illuminate\Support\Str::limit($t['title'], 30) }}</td>
                                    <td>{{ $t['submissions'] }}</td>
                                    <td>{{ $t['participants'] }}</td>
                                    <td>{{ $t['completion'] }}%</td>
                                    <td class="text-end">{{ money($t['spent']) }}</td>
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
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-layer-group text-gradient me-1"></i> Performance by Platform</h6>
            @if ($platformPerformance->isEmpty())
                <div class="text-center text-muted py-4">No data yet.</div>
            @else
                <div class="d-grid gap-3">
                    @foreach ($platformPerformance as $p)
                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-600">{{ $p['tasks'] }} task(s) · {{ $p['budget'] ? round($p['spent'] / $p['budget'] * 100) : 0 }}% used</span>
                                <span>{{ money($p['spent']) }} / {{ money($p['budget']) }}</span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar" style="width: {{ $p['budget'] ? min(100, $p['spent'] / $p['budget'] * 100) : 0 }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const daily = @json($daily);
new Chart(document.getElementById('analyticsChart'), {
    data: {
        labels: daily.map(d => d.date),
        datasets: [
            { label: 'Budget Spent', data: daily.map(d => d.spent), borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,.15)', fill: true, tension: .4, yAxisID: 'y' },
            { label: 'Participants', data: daily.map(d => d.participants), borderColor: '#22d3ee', backgroundColor: 'rgba(34,211,238,.15)', fill: true, tension: .4, yAxisID: 'y1' }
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

const budget = @json($platformPerformance->pluck('spent')->values());
const budgetLabels = @json($platformPerformance->pluck('name')->values());
new Chart(document.getElementById('budgetChart'), {
    type: 'doughnut',
    data: {
        labels: budgetLabels,
        datasets: [{ data: budget, backgroundColor: ['#6366f1', '#22d3ee', '#f59e0b', '#10b981', '#ef4444', '#8b5cf6', '#14b8a6'] }]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});
</script>
@endpush
