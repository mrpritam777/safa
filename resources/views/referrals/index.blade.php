@extends('layouts.user')

@section('title', 'Refer & Earn')
@section('page-title', 'Refer & Earn')

@section('content')
<div class="card bg-gradient text-white border-0 rounded-4 p-4 p-md-5 mb-4 overflow-hidden position-relative">
    <div class="position-relative">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <h4 class="fw-800 mb-2">Share your link & earn forever</h4>
                <p class="opacity-75 mb-3">Get a bonus for every signup and {{ setting('referral_level_1', 5) }}% commission on every task they complete — plus earnings from their referrals too.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <div class="input-group" style="max-width: 420px;">
                        <span class="input-group-text bg-white bg-opacity-10 text-white border-0"><i class="fa-solid fa-link"></i></span>
                        <input type="text" class="form-control bg-white bg-opacity-10 text-white border-0" value="{{ $referralLink }}" readonly id="refLink">
                        <button class="btn btn-light" type="button" data-copy="{{ $referralLink }}"><i class="fa-solid fa-copy me-1"></i>Copy</button>
                    </div>
                </div>
                <div class="small mt-3 opacity-75">
                    <i class="fa-solid fa-tag me-1"></i> Your referral code:
                    <code class="text-white fs-6">{{ $user->referral_code }}</code>
                    <button class="btn btn-sm btn-light ms-1" type="button" data-copy="{{ $user->referral_code }}"><i class="fa-solid fa-copy"></i></button>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-2 text-center">
                    <div class="col-4">
                        <div class="card bg-white bg-opacity-10 border-0 p-3">
                            <div class="fs-4 fw-800">{{ $referralUsers->count() }}</div>
                            <div class="small opacity-75">Invites</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card bg-white bg-opacity-10 border-0 p-3">
                            <div class="fs-4 fw-800 text-warning">{{ money($totalEarned) }}</div>
                            <div class="small opacity-75">Total Earned</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="card bg-white bg-opacity-10 border-0 p-3">
                            <div class="fs-4 fw-800">{{ $referrals->where('status', 'paid')->count() }}</div>
                            <div class="small opacity-75">Active</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Levels --}}
<div class="row g-3 mb-4">
    @foreach ($levels as $lvl)
        <div class="col-md-4">
            <div class="card card-glass card-glass-hover p-4 h-100 text-center">
                <span class="rank-medal rank-n mx-auto mb-2">L{{ $lvl['level'] }}</span>
                <h6 class="fw-700 mb-1">Level {{ $lvl['level'] }}</h6>
                <div class="text-gradient fw-800 fs-4 mb-1">{{ $lvl['percent'] }}%</div>
                <div class="small text-muted">commission on every task</div>
                <div class="badge bg-soft-success mt-3">{{ money($lvl['earned']) }} earned</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card p-3 p-md-4 h-100">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-user-plus text-gradient me-1"></i> People You Invited</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>User</th><th>Joined</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($referralUsers as $u)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $u->avatar_url }}" class="avatar avatar-sm" alt="">
                                        <div>
                                            <div class="fw-600">{{ $u->name }}</div>
                                            <div class="small text-muted">{{ $u->email ?? $u->mobile }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="small">{{ $u->created_at->format('d M Y') }}</td>
                                <td><span class="badge bg-soft-success">{{ ucfirst($u->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No referrals yet. Share your link!</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-3 p-md-4 h-100">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-sack-dollar text-gradient me-1"></i> Commission History</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Referral</th><th>Level</th><th>Date</th><th class="text-end">Amount</th></tr></thead>
                    <tbody>
                        @forelse ($referrals as $r)
                            <tr>
                                <td class="fw-600">{{ $r->referredUser->name ?? '-' }}</td>
                                <td><span class="badge bg-soft-primary">L{{ $r->level }}</span></td>
                                <td class="small">{{ $r->created_at->format('d M Y') }}</td>
                                <td class="text-end fw-700 text-success">+{{ money($r->reward) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-4">No commissions yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
