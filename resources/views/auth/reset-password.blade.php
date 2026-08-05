@extends('layouts.app')

@section('title', 'Reset Password - ' . setting('site_name', 'SAFA'))

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            @include('partials.flash')
            <div class="card card-glass card-glass-hover p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="brand-logo mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.5rem;">
                        <i class="fa-solid fa-lock-open"></i>
                    </div>
                    <h4 class="fw-800 mb-1">Set a new password</h4>
                    <p class="text-muted mb-0">Choose a strong password you haven't used before.</p>
                </div>

                <form method="POST" action="{{ route('password.update') }}" class="d-grid gap-3">
                    @csrf
                    <div>
                        <label class="form-label">New Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" class="form-control" name="password" placeholder="Min. 8 characters" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label">Confirm New Password</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                            <input type="password" class="form-control" name="password_confirmation" placeholder="Repeat password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary py-3">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
