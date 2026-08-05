@if (session('success'))
    <div class="alert alert-success alert-dismissible-auto d-flex align-items-center gap-2 shadow-sm mb-3">
        <i class="fa-solid fa-circle-check"></i>
        <span>{{ session('success') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible-auto d-flex align-items-center gap-2 shadow-sm mb-3">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span>{{ session('error') }}</span>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
@endif

@if (session('demo_otp'))
    <div class="alert alert-info alert-dismissible d-flex align-items-center gap-2 shadow-sm mb-3">
        <i class="fa-solid fa-key"></i>
        <div>
            <strong>Demo mode:</strong> Your verification code is
            <code class="fs-5 fw-bold ms-1">{{ session('demo_otp') }}</code>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible shadow-sm mb-3">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
