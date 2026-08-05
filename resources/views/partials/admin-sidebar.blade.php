<aside class="sf-sidebar">
    <div class="d-flex align-items-center justify-content-between mb-4 px-2">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <span class="brand-logo">S</span>
            <span>
                {{ setting('site_name', 'SAFA') }}
                <small>Admin Panel</small>
            </span>
        </a>
        <button class="btn btn-icon btn-outline d-lg-none" data-sidebar-toggle><i class="fa-solid fa-xmark"></i></button>
    </div>

    <div class="nav-section">Overview</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <i class="fa-solid fa-gauge-high"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                <i class="fa-solid fa-chart-pie"></i> Reports
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.security-logs') ? 'active' : '' }}" href="{{ route('admin.security-logs') }}">
                <i class="fa-solid fa-shield-halved"></i> Security Logs
            </a>
        </li>
    </ul>

    <div class="nav-section">Management</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                <i class="fa-solid fa-users"></i> Users
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.customers*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                <i class="fa-solid fa-bullhorn"></i> Advertisers
                @php($pc = \App\Models\User::where('role', 'customer')->where('status', 'pending')->count())
                @if ($pc > 0)<span class="sidebar-badge">{{ $pc }}</span>@endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.tasks*') ? 'active' : '' }}" href="{{ route('admin.tasks.index') }}">
                <i class="fa-solid fa-list-check"></i> Tasks
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.categories*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                <i class="fa-solid fa-tags"></i> Categories
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.submissions*') ? 'active' : '' }}" href="{{ route('admin.submissions.index') }}">
                <i class="fa-solid fa-paper-plane"></i> Submissions
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.deposits*') ? 'active' : '' }}" href="{{ route('admin.deposits.index') }}">
                <i class="fa-solid fa-arrow-down-to-bracket"></i> Deposits
                @php($pd = \App\Models\Deposit::where('status', 'pending')->count())
                @if ($pd > 0)<span class="sidebar-badge">{{ $pd }}</span>@endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.withdrawals*') ? 'active' : '' }}" href="{{ route('admin.withdrawals.index') }}">
                <i class="fa-solid fa-arrow-up-from-bracket"></i> Withdrawals
                @php($pw = \App\Models\Withdrawal::where('status', 'pending')->count())
                @if ($pw > 0)<span class="sidebar-badge">{{ $pw }}</span>@endif
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.kyc*') ? 'active' : '' }}" href="{{ route('admin.kyc.index') }}">
                <i class="fa-solid fa-id-card"></i> KYC Requests
            </a>
        </li>
    </ul>

    <div class="nav-section">Content</div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.coupons*') ? 'active' : '' }}" href="{{ route('admin.coupons.index') }}">
                <i class="fa-solid fa-ticket"></i> Coupons
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.banners*') ? 'active' : '' }}" href="{{ route('admin.banners.index') }}">
                <i class="fa-solid fa-images"></i> Banners
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.cms*') ? 'active' : '' }}" href="{{ route('admin.cms.index') }}">
                <i class="fa-solid fa-file-lines"></i> CMS Pages
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.notifications*') ? 'active' : '' }}" href="{{ route('admin.notifications.index') }}">
                <i class="fa-solid fa-bell"></i> Notifications
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                <i class="fa-solid fa-gear"></i> Settings
            </a>
        </li>
    </ul>

    <div class="px-2 mt-4">
        <a href="{{ route('home') }}" class="btn btn-outline w-100 mb-2"><i class="fa-solid fa-globe me-1"></i> View Site</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-danger-soft w-100"><i class="fa-solid fa-right-from-bracket me-1"></i> Logout</button>
        </form>
    </div>
</aside>
