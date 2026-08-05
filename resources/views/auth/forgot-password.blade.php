@extends('layouts.app')

@section('title', 'Forgot Password - ' . setting('site_name', 'SAFA'))

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            @include('partials.flash')
            <div class="card card-glass card-glass-hover p-4 p-md-5">
                <div class="text-center mb-4">
                    <div class="brand-logo mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.5rem;">
                        <i class="fa-solid fa-key"></i>
                    </div>
                    <h4 class="fw-800 mb-1">Forgot your password?</h4>
                    <p class="text-muted mb-0">Enter your email or mobile and we'll send you a reset code.</p>
                </div>

                <form method="POST" action="{{ route('password.email') }}" class="d-grid gap-3">
                    @csrf
                    <div class="input-group">
                        <span class="input-group-text"><i class="fa-solid fa-envelope"></i></span>
                        <input type="text" class="form-control @error('identifier') is-invalid @enderror" name="identifier" value="{{ old('identifier') }}" placeholder="you@email.com or +91 9876543210" required>
                    </div>
                    @error('identifier')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror

                    <button type="submit" class="btn btn-primary py-3">Send Reset Code</button>
                </form>

                <p class="text-center text-muted small mt-3 mb-0">
                    Remembered it? <a class="fw-700" href="{{ route('login') }}">Log in</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
