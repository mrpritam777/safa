@extends('layouts.app')

@section('title', 'Advertiser Registration - ' . setting('site_name', 'SAFA'))

@section('content')
<div class="auth-shell">
    <div class="auth-visual">
        <div class="orb a-orb-1"></div>
        <div class="orb a-orb-2"></div>
        <div class="text-center position-relative">
            <span class="brand-logo mb-4" style="width: 64px; height: 64px; font-size: 1.8rem;">S</span>
            <h2 class="fw-800 mb-3">Advertise &<br>reach real users</h2>
            <p class="opacity-75 mb-4">Create campaigns that get completed by thousands of active workers.</p>
            <div class="d-flex justify-content-center gap-4 text-start">
                <div><i class="fa-solid fa-chart-line me-1"></i> Live analytics</div>
                <div><i class="fa-solid fa-shield-halved me-1"></i> Verified users</div>
            </div>
        </div>
    </div>

    <div class="auth-form mx-auto">
        <div class="w-100">
            @include('partials.flash')
            <div class="mb-4">
                <h3 class="fw-800 mb-1">Advertiser registration</h3>
                <p class="text-muted mb-0">Your account will be reviewed by our team after signup.</p>
            </div>

            <form method="POST" action="{{ route('register.customer.submit') }}" class="d-grid gap-3">
                @csrf
                <div>
                    <label class="form-label">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="e.g. Priya Sharma" required>
                    </div>
                </div>

                <div>
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-at"></i></span>
                        <input type="text" class="form-control @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}" placeholder="e.g. apexdigital" required>
                    </div>
                    @error('username')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="form-label">Company / Brand <span class="text-muted">(optional)</span></label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-building"></i></span>
                        <input type="text" class="form-control" name="company" value="{{ old('company') }}" placeholder="e.g. Apex Digital">
                    </div>
                </div>

                <div>
                    <label class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" placeholder="you@company.com" required>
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

                <div class="alert alert-soft bg-soft small d-flex align-items-start gap-2 mb-0">
                    <i class="fa-solid fa-circle-info mt-1"></i>
                    <span>Advertiser accounts require approval before campaigns can be created. This usually takes a few hours.</span>
                </div>

                <div class="form-check">
                    <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" name="terms" id="terms" value="1" {{ old('terms') ? 'checked' : '' }} required>
                    <label class="form-check-label small text-muted" for="terms">
                        I agree to the <a href="#" class="fw-600">Terms of Service</a> and <a href="#" class="fw-600">Privacy Policy</a>.
                    </label>
                    @error('terms')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <button type="submit" class="btn btn-primary py-3">Create Advertiser Account <i class="fa-solid fa-arrow-right ms-1"></i></button>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                Want to earn instead? <a class="fw-700" href="{{ route('register') }}">Create a worker account</a>
            </p>
            <p class="text-center text-muted small mt-2 mb-0">
                Already have an account? <a class="fw-700" href="{{ route('login') }}">Log in</a>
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
