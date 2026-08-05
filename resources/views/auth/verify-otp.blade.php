@extends('layouts.app')

@section('title', 'Verify OTP - ' . setting('site_name', 'SAFA'))

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            @include('partials.flash')
            <div class="card card-glass card-glass-hover p-4 p-md-5 text-center">
                <div class="brand-logo mx-auto mb-3" style="width: 56px; height: 56px; font-size: 1.5rem;">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h4 class="fw-800 mb-2">Verify your identity</h4>
                <p class="text-muted mb-4">Enter the code sent to your email / mobile to continue.</p>

                <form method="POST" action="{{ route('verify.otp.submit') }}" class="d-grid gap-3">
                    @csrf
                    <div class="d-flex justify-content-center gap-2" id="otpBox">
                        <input type="text" class="form-control otp-input" name="otp[]" maxlength="1" inputmode="numeric" required>
                        <input type="text" class="form-control otp-input" name="otp[]" maxlength="1" inputmode="numeric" required>
                        <input type="text" class="form-control otp-input" name="otp[]" maxlength="1" inputmode="numeric" required>
                        <input type="text" class="form-control otp-input" name="otp[]" maxlength="1" inputmode="numeric" required>
                        <input type="text" class="form-control otp-input" name="otp[]" maxlength="1" inputmode="numeric" required>
                        <input type="text" class="form-control otp-input" name="otp[]" maxlength="1" inputmode="numeric" required>
                    </div>
                    <input type="hidden" name="code" id="codeHidden">

                    <button type="submit" class="btn btn-primary py-3">Verify & Continue <i class="fa-solid fa-check ms-1"></i></button>
                </form>

                <p class="text-muted small mt-3">
                    Didn't receive the code? <a href="{{ route('login') }}">Go back</a>
                </p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const inputs = document.querySelectorAll(".otp-input");
inputs.forEach((input, index) => {
    input.addEventListener("input", (e) => {
        e.target.value = e.target.value.replace(/[^0-9]/g, "").slice(0, 1);
        if (e.target.value && index < inputs.length - 1) inputs[index + 1].focus();
        sync();
    });
    input.addEventListener("keydown", (e) => {
        if (e.key === "Backspace" && !e.target.value && index > 0) inputs[index - 1].focus();
    });
    input.addEventListener("paste", (e) => {
        e.preventDefault();
        const text = (e.clipboardData.getData("text") || "").replace(/[^0-9]/g, "").slice(0, inputs.length);
        [...text].forEach((ch, i) => { inputs[i].value = ch; });
        if (text.length) inputs[Math.min(text.length, inputs.length) - 1].focus();
        sync();
    });
});
function sync() {
    document.getElementById("codeHidden").value = [...inputs].map(i => i.value).join("");
}
</script>
@endpush
@endsection
