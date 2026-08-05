<!DOCTYPE html>
<html lang="en" data-theme="{{ session('theme', 'light') }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Account Pending Approval - {{ setting('site_name', 'SAFA') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="min-vh-100 d-flex align-items-center justify-content-center p-4">
        <div class="card p-5 text-center" style="max-width: 520px;">
            <span class="stat-icon gold mx-auto mb-4"><i class="fa-solid fa-hourglass-half fs-3"></i></span>
            <h3 class="fw-800 mb-2">Your account is pending approval</h3>
            <p class="text-muted mb-4">
                Welcome, {{ auth()->user()->name }}! Your advertiser account has been created successfully.
                Our team is reviewing your registration and you will be able to create campaigns as soon as it is approved.
                This usually takes a few hours.
            </p>
            <div class="alert alert-soft bg-soft d-flex align-items-center gap-2 small mb-4 text-start">
                <i class="fa-solid fa-circle-info text-gradient"></i>
                You will receive a notification once your account is activated.
            </div>
            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('home') }}" class="btn btn-outline"><i class="fa-solid fa-house me-1"></i> Home</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger-soft"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</button>
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
