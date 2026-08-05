@extends('layouts.customer')

@section('title', 'Profile')
@section('page-title', 'Profile')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-4 text-center">
            <img src="{{ $user->avatar_url }}" class="avatar mx-auto mb-3" style="width: 96px; height: 96px; font-size: 2rem;" alt="">
            <h5 class="fw-800 mb-1">{{ $user->name }}</h5>
            <div class="text-muted small mb-3">{{ $user->company ?: 'Advertiser' }}</div>
            <span class="badge bg-soft-{{ $user->status === 'active' ? 'success' : 'warning' }} mx-auto">{{ ucfirst($user->status) }}</span>
            <div class="d-grid gap-2 text-start mt-4 small">
                <div class="d-flex justify-content-between"><span class="text-muted">Member since</span><span>{{ $user->created_at->format('d M Y') }}</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">KYC status</span>
                    <span class="badge bg-soft-{{ $user->kyc_status === 'approved' ? 'success' : ($user->kyc_status === 'pending' ? 'warning' : 'secondary') }}">{{ ucfirst($user->kyc_status ?? 'not submitted') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card p-4 mb-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-user-gear text-gradient me-1"></i> Account Information</h6>
            <form method="POST" action="{{ route('customer.profile.update') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Company / Brand</label>
                        <input type="text" name="company" class="form-control" value="{{ old('company', $user->company) }}" placeholder="Your business name">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mobile</label>
                        <input type="text" name="mobile" class="form-control" value="{{ old('mobile', $user->mobile) }}">
                    </div>
                </div>
                <button class="btn btn-primary mt-4"><i class="fa-solid fa-save me-1"></i> Save Changes</button>
            </form>
        </div>

        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-key text-gradient me-1"></i> Change Password</h6>
            <form method="POST" action="{{ route('customer.profile.password') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <button class="btn btn-outline mt-4"><i class="fa-solid fa-key me-1"></i> Update Password</button>
            </form>
        </div>
    </div>
</div>
@endsection
