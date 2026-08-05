@extends('layouts.app')

@section('title', 'Log in - ' . setting('site_name', 'SAFA'))

@section('content')
<div class="auth-shell">
    <div class="auth-visual">
        <div class="orb a-orb-1"></div>
        <div class="orb a-orb-2"></div>
        <div class="text-center position-relative">
            <span class="brand-logo mb-4" style="width: 64px; height: 64px; font-size: 1.8rem;">S</span>
            <h2 class="fw-800 mb-3">Welcome back to<br>{{ setting('site_name', 'SAFA') }}</h2>
            <p class="opacity-75 mb-4">Your rewards are waiting. Log in and continue earning.</p>
            <div class="d-flex justify-content-center gap-4 text-start">
                <div><i class="fa-solid fa-bolt me-1"></i> Instant payouts</div>
                <div><i class="fa-solid fa-gift me-1"></i> Daily bonuses</div>
            </div>
        </div>
    </div>

    <div class="auth-form mx-auto">
        <div class="w-100">
            @include('partials.flash')
            <div class="mb-4">
                <h3 class="fw-800 mb-1">Log in</h3>
                <p class="text-muted mb-0">Access your account to explore tasks and rewards.</p>
            </div>

            <form method="POST" action="{{ route('login.submit') }}" class="d-grid gap-3">
                @csrf
                <div>
                    <label class="form-label">Email or Mobile Number</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                        <input type="text" class="form-control @error('login') is-invalid @enderror" name="login" value="{{ old('login') }}" placeholder="you@email.com or +91 9876543210" required autofocus>
                    </div>
                    @error('login')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="Your password" required>
                        <button class="btn btn-outline" type="button" data-password-toggle><i class="fa-solid fa-eye"></i></button>
                    </div>
                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="d-flex justify-content-between align-items-center">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Remember me</label>
                    </div>
                    <a class="small fw-600" href="{{ route('password.request') }}">Forgot password?</a>
                </div>

                <button type="submit" class="btn btn-primary py-3">Log in <i class="fa-solid fa-arrow-right ms-1"></i></button>
            </form>

            <div class="my-4 position-relative text-center">
                <hr>
                <span class="bg-soft px-3 position-absolute top-50 start-50 translate-middle small text-muted" style="border-radius: 50px;">or</span>
            </div>

            <form method="POST" action="{{ route('otp.send') }}" class="d-grid gap-3">
                @csrf
                <input type="hidden" name="purpose" value="login">
                <div class="input-group">
                    <span class="input-group-text"><i class="fa-solid fa-shield-halved"></i></span>
                    <input type="text" class="form-control" name="identifier" placeholder="Login with OTP - enter email/mobile" required>
                    <button class="btn btn-soft" type="submit">Send OTP</button>
                </div>
            </form>

            <p class="text-center text-muted small mt-4 mb-0">
                New to {{ setting('site_name', 'SAFA') }}? <a class="fw-700" href="{{ route('register') }}">Create a free account</a>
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
