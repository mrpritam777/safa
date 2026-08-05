<nav class="navbar navbar-expand-lg navbar-safa">
    <div class="container">
        <a class="brand" href="{{ route('home') }}">
            <span class="brand-logo">S</span>
            <span>
                {{ setting('site_name', 'SAFA') }}
                <small>Earn & Grow</small>
            </span>
        </a>

        <button class="btn btn-outline d-lg-none me-2 ms-auto" data-sidebar-toggle type="button">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}"><i class="fa-solid fa-house me-1"></i> Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}" href="{{ route('tasks.index') }}"><i class="fa-solid fa-list-check me-1"></i> Tasks</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('leaderboard') ? 'active' : '' }}" href="{{ route('leaderboard') }}"><i class="fa-solid fa-trophy me-1"></i> Leaderboard</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#how-it-works">How it Works</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#faq">FAQ</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2">
                <button class="theme-toggle me-1" data-theme-toggle aria-label="Toggle theme">
                    <i data-theme-toggle-icon class="fa-solid fa-moon"></i>
                </button>

                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-gauge-high me-1"></i> Admin</a>
                    @elseif (auth()->user()->isCustomer())
                        <a href="{{ route('customer.dashboard') }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-gauge-high me-1"></i> Dashboard</a>
                    @else
                        <a href="{{ route('user.dashboard') }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-gauge-high me-1"></i> Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('register.customer') }}" class="btn btn-outline btn-sm">Advertise</a>
                    <a href="{{ route('login') }}" class="btn btn-outline btn-sm">Log in</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Join Free</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<div class="sf-backdrop"></div>
