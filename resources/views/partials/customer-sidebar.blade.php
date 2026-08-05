<aside class="sf-sidebar">
    <div class="d-flex align-items-center justify-content-between mb-4 px-2">
        <a class="brand" href="{{ route('customer.dashboard') }}">
            <span class="brand-logo">S</span>
            <span>
                {{ setting('site_name', 'SAFA') }}
                <small>Advertiser Panel</small>
            </span>
        </a>
        <button class="btn btn-icon btn-outline d-lg-none" data-sidebar-toggle><i class="fa-solid fa-xmark"></i></button>
    </div>

    <div class="px-2 mb-3">
        <div class="card-neumorphic p-3">
            <div class="d-flex align-items-center gap-2 mb-2">
                <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="avatar avatar-sm">
                <div class="lh-sm">
                    <div class="fw-bold text-truncate" style="max-width: 150px;">{{ auth()->user()->name }}</div>
                    <div class="small text-muted text-truncate" style="max-width: 150px;">{{ auth()->user()->company ?: 'Advertiser' }}</div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <div class="small text-muted">Wallet Balance</div>
                    <div class="fw-800 fs-5">{{ money(auth()->user()->availableBalance()) }}</div>
                </div>
                <a href="{{ route('customer.wallet') }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-wallet"></i></a>
            </div>
        </div>
    </div>

    <div class="nav-section">Overview</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('customer.tasks*') ? 'active' : '' }}" href="{{ route('customer.tasks.index') }}">
                <i class="fa-solid fa-bullhorn"></i> My Tasks
                @php($pt = \App\Models\Task::where('user_id', auth()->id())->where('status', 'pending')->count())
                @if ($pt > 0)<span class="sidebar-badge">{{ $pt }}</span>@endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('customer.submissions*') ? 'active' : '' }}" href="{{ route('customer.submissions.index') }}">
                <i class="fa-solid fa-paper-plane"></i> Submissions
                @php($ps = \App\Models\TaskSubmission::whereHas('task', fn($q) => $q->where('user_id', auth()->id()))->where('status', 'pending')->count())
                @if ($ps > 0)<span class="sidebar-badge">{{ $ps }}</span>@endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('customer.wallet') ? 'active' : '' }}" href="{{ route('customer.wallet') }}">
                <i class="fa-solid fa-wallet"></i> Wallet
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('customer.analytics') ? 'active' : '' }}" href="{{ route('customer.analytics') }}">
                <i class="fa-solid fa-chart-line"></i> Analytics
            </a>
        </li>
    </ul>

    <div class="nav-section">More</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('customer.notifications*') ? 'active' : '' }}" href="{{ route('customer.notifications') }}">
                <i class="fa-solid fa-bell"></i> Notifications
                @php($unread = auth()->user()->notifications()->where('is_read', false)->count())
                @if ($unread > 0)<span class="sidebar-badge">{{ $unread }}</span>@endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('customer.profile') ? 'active' : '' }}" href="{{ route('customer.profile') }}">
                <i class="fa-solid fa-user-gear"></i> Profile
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('customer.kyc*') ? 'active' : '' }}" href="{{ route('customer.kyc') }}">
                <i class="fa-solid fa-id-card"></i> KYC Verification
                @if (auth()->user()->kyc_status === 'pending')
                    <span class="sidebar-badge" style="background: var(--sf-gold);">Pending</span>
                @endif
            </a>
        </li>
    </ul>

    <div class="px-2 mt-4">
        <a href="{{ route('customer.tasks.create') }}" class="btn btn-primary w-100 mb-2"><i class="fa-solid fa-plus me-1"></i> Create Task</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger-soft w-100"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</button>
        </form>
    </div>
</aside>
