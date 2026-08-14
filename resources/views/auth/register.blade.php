@extends('layouts.app')

@section('title', 'Create Account - ' . setting('site_name', 'SAFA'))

@section('content')
<div class="auth-shell">
    <div class="auth-visual">
        <div class="orb a-orb-1"></div>
        <div class="orb a-orb-2"></div>
        <div class="text-center position-relative">
            <span class="brand-logo mb-4" style="width: 64px; height: 64px; font-size: 1.8rem;">S</span>
            <h2 class="fw-800 mb-3">Start earning<br>in minutes</h2>
            <p class="opacity-75 mb-4">Join thousands of users completing simple tasks for real rewards.</p>
            <div class="d-flex justify-content-center gap-4 text-start">
                <div><i class="fa-solid fa-rocket me-1"></i> Easy setup</div>
                <div><i class="fa-solid fa-hand-holding-dollar me-1"></i> Withdraw anytime</div>
            </div>
        </div>
    </div>

    <div class="auth-form mx-auto">
        <div class="w-100">
            @include('partials.flash')
            <div class="mb-4">
                <h3 class="fw-800 mb-1">Create your account</h3>
                <p class="text-muted mb-0">Takes less than a minute.</p>
            </div>

            <form method="POST" action="{{ route('register.submit') }}" class="d-grid gap-3">
                @csrf
                <div>
                    <label class="form-label">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="e.g. Aarav Sharma" required>
                    </div>
                </div>

                <div>
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-at"></i></span>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" placeholder="e.g. aarav79" required>
                    </div>
                    @error('username')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div class="form-text">This will be your public handle. Letters, numbers, dots, underscores, dashes.</div>
                </div>

                <div>
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="you@email.com" required>
                    </div>
                    @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" class="form-control" name="password" placeholder="Min. 8 characters" required>
                        <button class="btn btn-outline" type="button" data-password-toggle><i class="fa-solid fa-eye"></i></button>
                    </div>
                </div>

                <div>
                    <label class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" class="form-control" name="password_confirmation" placeholder="Repeat password" required>
                    </div>
                </div>

                <div>
                    <label class="form-label">Referral Code <span class="text-muted">(optional)</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-ticket"></i></span>
                        <input type="text" class="form-control @error('referral_code') is-invalid @enderror" name="referral_code" value="{{ old('referral_code', $ref) }}" placeholder="e.g. SAFABCD">
                    </div>
                    @error('referral_code')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="form-check">
                    <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                    <label class="form-check-label small text-muted" for="terms">
                        I agree to the <a href="#" class="fw-600">Terms of Service</a> and <a href="#" class="fw-600">Privacy Policy</a>.
                    </label>
                    @error('terms')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary py-3">Create Account <i class="fa-solid fa-arrow-right ms-1"></i></button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Already have an account? <a class="fw-700" href="{{ route('login') }}">Log in</a>
            </p>
            <p class="text-center text-muted small mt-2 mb-0">
                Want to advertise instead? <a class="fw-700" href="{{ route('register.customer') }}">Create an advertiser account</a>
            </p>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.querySelectorAll("[data-password-toggle]").forEach(btn => {
    btn.addEventListener("click", () => {
        const input = btn.closest(".input-group").querySelector("input");
        const show = input.type === "password";
        input.type = show ? "text" : "password";
        btn.innerHTML = show ? '<i class="fa-solid fa-eye-slash"></i>' : '<i class="fa-solid fa-eye"></i>';
    });
});
</script>
@endpush
@endsection
