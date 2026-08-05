@extends('layouts.user')

@section('title', 'Profile')
@section('page-title', 'Profile Settings')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card card-glass p-4 text-center">
            <img src="{{ $user->avatar_url }}" class="avatar mx-auto mb-3" style="width: 96px; height: 96px; font-size: 2rem;" alt="">
            <h5 class="fw-800 mb-1">{{ $user->name }}</h5>
            <p class="text-muted small mb-2">{{ $user->email ?? $user->mobile }}</p>
            <div class="d-flex justify-content-center gap-2 mb-3">
                <span class="badge bg-soft-primary"><i class="fa-solid fa-user me-1"></i>{{ $user->referral_code }}</span>
                <span class="badge {{ $user->kyc_status === 'approved' ? 'bg-soft-success' : ($user->kyc_status === 'pending' ? 'bg-soft-warning' : 'bg-soft-secondary') }}">
                    <i class="fa-solid fa-shield-halved me-1"></i>{{ ucfirst($user->kyc_status) }} KYC
                </span>
            </div>
            <div class="row g-2 text-center">
                <div class="col-4">
                    <div class="card-neumorphic p-2">
                        <div class="fw-800">{{ $user->tasks_completed }}</div>
                        <div class="small text-muted">Tasks</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card-neumorphic p-2">
                        <div class="fw-800">{{ money($user->total_earned) }}</div>
                        <div class="small text-muted">Earned</div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card-neumorphic p-2">
                        <div class="fw-800">{{ $user->referredUsers()->count() }}</div>
                        <div class="small text-muted">Invites</div>
                    </div>
                </div>
            </div>
            <a href="{{ route('user.kyc') }}" class="btn btn-soft w-100 mt-3"><i class="fa-solid fa-id-card me-1"></i> KYC Verification</a>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card p-4 mb-3">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-user-gear text-gradient me-1"></i> Edit Profile</h6>
            <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" name="name" value="{{ $user->name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" value="{{ $user->email }}" placeholder="Not set">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Mobile</label>
                        <input type="tel" class="form-control" name="mobile" value="{{ $user->mobile }}" placeholder="Not set">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Profile Picture</label>
                        <input type="file" class="form-control" name="avatar" accept="image/*" data-file-label="#avatarLabel">
                        <div class="form-text" id="avatarLabel">JPG, PNG, WEBP · max 2MB</div>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary px-4"><i class="fa-solid fa-floppy-disk me-1"></i> Save Changes</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-lock text-gradient me-1"></i> Change Password</h6>
            <form method="POST" action="{{ route('user.profile.password') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Current Password</label>
                        <input type="password" class="form-control" name="current_password" required>
                        @error('current_password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">New Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" class="form-control" name="password_confirmation" required>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary px-4"><i class="fa-solid fa-key me-1"></i> Update Password</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
