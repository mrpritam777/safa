@extends('layouts.user')

@section('title', 'Daily Rewards')
@section('page-title', 'Daily Rewards')

@section('content')
<div class="row g-3 mb-4">
    {{-- Check-in --}}
    <div class="col-lg-6">
        <div class="card card-glass p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-800 mb-0"><i class="fa-solid fa-calendar-check text-gradient me-1"></i> Daily Check-in</h5>
                @if ($checkedToday)
                    <span class="badge bg-soft-success">Checked in today</span>
                @else
                    <span class="badge bg-soft-warning">Not checked in yet</span>
                @endif
            </div>
            <div class="d-flex align-items-center justify-content-between mb-3">
                <span class="text-muted small">Current streak</span>
                <span class="fw-800 fs-5">{{ $streak }} <span class="fs-6">🔥</span></span>
            </div>
            <div class="row g-2 mb-3">
                @foreach ($weekRewards as $day)
                    <div class="col">
                        <div class="checkin-day {{ $day['day'] <= $streak ? 'done' : '' }} {{ $day['day'] === $streak + 1 && !$checkedToday ? 'active' : '' }}">
                            <div class="day">Day {{ $day['day'] }}</div>
                            <div class="amount">{{ money($day['reward']) }}</div>
                            @if ($day['day'] <= $streak)
                                <i class="fa-solid fa-check text-success small"></i>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <form method="POST" action="{{ route('user.checkin') }}">
                @csrf
                <button class="btn btn-primary w-100 py-3" {{ $checkedToday ? 'disabled' : '' }}>
                    <i class="fa-solid fa-hand-point-up me-1"></i>{{ $checkedToday ? 'Come back tomorrow!' : 'Check in now' }}
                </button>
            </form>
        </div>
    </div>

    {{-- Spin wheel --}}
    <div class="col-lg-6">
        <div class="card card-glass p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-800 mb-0"><i class="fa-solid fa-dragon text-gradient me-1"></i> Spin the Wheel</h5>
                @if ($spinClaimedToday)
                    <span class="badge bg-soft-secondary">1 spin used today</span>
                @else
                    <span class="badge bg-soft-success">1 spin free today</span>
                @endif
            </div>
            <div class="wheel-wrap my-3">
                <div class="wheel" id="spinWheel">
                    @foreach ($spinSegments as $i => $seg)
                        @php
                            $colors = ['#6366f1', '#f59e0b', '#10b981', '#f43f5e', '#22d3ee', '#8b5cf6', '#f97316', '#0ea5e9'];
                            $angle = 360 / count($spinSegments);
                        @endphp
                        <div class="wheel-seg" style="background: {{ $colors[$i % count($colors)] }}; transform: rotate({{ $i * $angle }}deg) skewY(-{{ 90 - $angle }}deg);">
                            <span style="transform: translateX(-50%) rotate({{ -$angle }}deg); font-weight: 700; color: #fff; font-size: .95rem;">{{ $seg }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="wheel-pointer"></div>
            </div>
            <button class="btn btn-primary w-100 py-3" data-spin-wheel="{{ route('user.spin') }}" {{ $spinClaimedToday ? 'disabled' : '' }}>
                <i class="fa-solid fa-dragon me-1"></i>{{ $spinClaimedToday ? 'Spin used for today' : 'Spin Now' }}
            </button>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Lucky box --}}
    <div class="col-lg-5">
        <div class="card card-glass p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-800 mb-0"><i class="fa-solid fa-gift text-gradient me-1"></i> Lucky Box</h5>
                @if ($boxClaimedToday)
                    <span class="badge bg-soft-secondary">Opened today</span>
                @else
                    <span class="badge bg-soft-warning">1 free today</span>
                @endif
            </div>
            <div class="text-center py-4">
                <div class="lucky-box" data-claimed="{{ $boxClaimedToday ? '1' : '0' }}" data-lucky-url="{{ route('user.lucky-box') }}">
                    <i class="fa-solid fa-gift"></i>
                </div>
                <p class="text-muted small mt-3 mb-0">Tap the box to reveal today's surprise reward!</p>
            </div>
            @if (!$boxClaimedToday)
                <form method="POST" action="{{ route('user.lucky-box') }}" data-lucky-form>
                    @csrf
                    <button class="btn btn-gold w-100 py-3"><i class="fa-solid fa-box-open me-1"></i> Open Lucky Box</button>
                </form>
            @endif
        </div>
    </div>

    {{-- Claim history + achievements --}}
    <div class="col-lg-7">
        <div class="card p-3 p-md-4 h-100">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-clock-rotate-left text-gradient me-1"></i> Recent Rewards</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Reward</th><th>Type</th><th>Date</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse ($claimHistory as $c)
                            <tr>
                                <td class="fw-600">{{ $c->label }}</td>
                                <td><span class="badge bg-soft-primary">{{ ucwords(str_replace('_', ' ', $c->type)) }}</span></td>
                                <td class="small">{{ $c->created_at->format('d M Y, h:i A') }}</td>
                                <td class="text-end fw-700 text-success">+{{ money($c->reward) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No rewards claimed yet. Start with a check-in!</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
