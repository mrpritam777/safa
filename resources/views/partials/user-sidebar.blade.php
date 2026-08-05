<aside class="sf-sidebar">
    <div class="d-flex align-items-center justify-content-between mb-4 px-2">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-logo">S</span>
            <span>
                {{ setting('site_name', 'SAFA') }}
                <small>Earn & Grow</small>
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
                    <div class="small text-muted"><i class="fa-solid fa-shield-halved me-1"></i>{{ ucfirst(auth()->user()->kyc_status) }} KYC</div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-end">
                <div>
                    <div class="small text-muted">Available Balance</div>
                    <div class="fw-800 fs-5">{{ money(auth()->user()->availableBalance()) }}</div>
                </div>
                <a href="{{ route('user.wallet') }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-arrow-right-arrow-left"></i></a>
            </div>
        </div>
    </div>

    <div class="nav-section">Menu</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}" href="{{ route('user.dashboard') }}">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('tasks.index') || request()->routeIs('tasks.show') ? 'active' : '' }}" href="{{ route('tasks.index') }}">
                <i class="fa-solid fa-list-check"></i> Explore Tasks
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('tasks.my') ? 'active' : '' }}" href="{{ route('tasks.my') }}">
                <i class="fa-solid fa-layer-group"></i> My Submissions
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.wallet') ? 'active' : '' }}" href="{{ route('user.wallet') }}">
                <i class="fa-solid fa-wallet"></i> Wallet
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.rewards') ? 'active' : '' }}" href="{{ route('user.rewards') }}">
                <i class="fa-solid fa-gift"></i> Daily Rewards
                @if (auth()->user()->checkin_streak > 0)
                    <span class="sidebar-badge">{{ auth()->user()->checkin_streak }}🔥</span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.referrals') ? 'active' : '' }}" href="{{ route('user.referrals') }}">
                <i class="fa-solid fa-user-plus"></i> Refer & Earn
            </a>
        </li>
    </ul>

    <div class="nav-section">More</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.notifications*') ? 'active' : '' }}" href="{{ route('user.notifications') }}">
                <i class="fa-solid fa-bell"></i> Notifications
                @php($unread = auth()->user()->notifications()->where(function ($q) { $q->where('user_id', auth()->id()); })->where('is_read', false)->count())
                @if ($unread > 0)
                    <span class="sidebar-badge">{{ $unread }}</span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.profile') ? 'active' : '' }}" href="{{ route('user.profile') }}">
                <i class="fa-solid fa-user-gear"></i> Profile
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('user.kyc') ? 'active' : '' }}" href="{{ route('user.kyc') }}">
                <i class="fa-solid fa-id-card"></i> KYC Verification
                @if (auth()->user()->kyc_status === 'pending')
                    <span class="sidebar-badge" style="background: var(--sf-gold);">Pending</span>
                @endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('leaderboard') }}">
                <i class="fa-solid fa-trophy"></i> Leaderboard
            </a>
        </li>
    </ul>

    <div class="px-2 mt-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger-soft w-100"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</button>
        </form>
    </div>
</aside>
