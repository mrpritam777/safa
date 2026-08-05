@extends('layouts.app')

@section('title', 'Leaderboard - ' . setting('site_name', 'SAFA'))

@section('content')
<section class="py-4">
    <div class="container">
        <div class="text-center mb-5 reveal">
            <span class="section-eyebrow"><i class="fa-solid fa-trophy"></i> Leaderboard</span>
            <h1 class="section-title mt-2">Top performers of {{ setting('site_name', 'SAFA') }}</h1>
            <p class="text-muted">Compete, complete tasks and climb the rankings.</p>
        </div>

        <div class="row g-3 mb-4">
            @foreach ($earners->take(3) as $i => $earner)
                <div class="col-md-4 reveal">
                    <div class="card card-glass card-glass-hover p-4 text-center h-100 {{ $i === 0 ? 'border-warning' : '' }}">
                        <div class="d-flex justify-content-center mb-3">
                            <span class="rank-medal {{ $i === 0 ? 'rank-1' : ($i === 1 ? 'rank-2' : 'rank-3') }}">
                                <i class="fa-solid {{ $i === 0 ? 'fa-crown' : ($i === 1 ? 'fa-medal' : 'fa-award') }}"></i>
                            </span>
                        </div>
                        <img src="{{ $earner->avatar_url }}" class="avatar avatar-lg mx-auto mb-2" alt="{{ $earner->name }}">
                        <h6 class="fw-700 mb-0">{{ $earner->name }}</h6>
                        <div class="small text-muted">{{ $earner->tasks_completed }} tasks completed</div>
                        <div class="text-gradient fw-800 fs-4 mt-2">{{ money($earner->total_earned) }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card p-3 p-md-4 h-100">
                    <h6 class="fw-700 mb-3"><i class="fa-solid fa-sack-dollar text-gradient me-1"></i> Top Earners</h6>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>#</th><th>User</th><th>Tasks</th><th class="text-end">Earnings</th></tr></thead>
                            <tbody>
                                @foreach ($earners as $earner)
                                    <tr>
                                        <td><span class="rank-medal {{ $earner->rank <= 3 ? ('rank-' . $earner->rank) : 'rank-n' }}">{{ $earner->rank }}</span></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ $earner->avatar_url }}" class="avatar avatar-sm" alt="">
                                                <div>
                                                    <div class="fw-600">{{ $earner->name }}</div>
                                                    <div class="small text-muted">{{ $earner->referral_code }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="small">{{ $earner->tasks_completed }}</td>
                                        <td class="text-end fw-700 text-success">{{ money($earner->total_earned) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card p-3 p-md-4 mb-3 h-100">
                    <h6 class="fw-700 mb-3"><i class="fa-solid fa-user-group text-gradient me-1"></i> Top Referrers</h6>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>#</th><th>User</th><th class="text-end">Invites</th></tr></thead>
                            <tbody>
                                @foreach ($topReferrers as $referrer)
                                    <tr>
                                        <td><span class="rank-medal rank-n">{{ $loop->iteration }}</span></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="{{ $referrer->avatar_url }}" class="avatar avatar-sm" alt="">
                                                <span class="fw-600">{{ $referrer->name }}</span>
                                            </div>
                                        </td>
                                        <td class="text-end fw-700">{{ $referrer->referred_users_count }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-6">
                <div class="card p-3 p-md-4 h-100">
                    <h6 class="fw-700 mb-3"><i class="fa-solid fa-calendar-week text-gradient me-1"></i> Weekly Winners</h6>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>#</th><th>User</th><th class="text-end">This Week</th></tr></thead>
                            <tbody>
                                @forelse ($weeklyEarners as $w)
                                    <tr>
                                        <td><span class="rank-medal rank-n">{{ $w['rank'] }}</span></td>
                                        <td class="fw-600">{{ $w['user']->name ?? '-' }}</td>
                                        <td class="text-end fw-700 text-success">{{ money($w['total']) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-4">No data yet this week.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card p-3 p-md-4 h-100">
                    <h6 class="fw-700 mb-3"><i class="fa-solid fa-calendar-days text-gradient me-1"></i> Monthly Winners</h6>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th>#</th><th>User</th><th class="text-end">This Month</th></tr></thead>
                            <tbody>
                                @forelse ($monthlyEarners as $m)
                                    <tr>
                                        <td><span class="rank-medal rank-n">{{ $m['rank'] }}</span></td>
                                        <td class="fw-600">{{ $m['user']->name ?? '-' }}</td>
                                        <td class="text-end fw-700 text-success">{{ money($m['total']) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-muted py-4">No data yet this month.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
