<div class="sf-topbar d-flex align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-icon btn-outline d-lg-none" data-sidebar-toggle><i class="fa-solid fa-bars"></i></button>
        <h1 class="h5 mb-0">@yield('page-title', 'Admin')</h1>
    </div>

    <div class="d-flex align-items-center gap-2">
        <button class="theme-toggle d-none d-sm-inline-flex" data-theme-toggle aria-label="Toggle theme">
            <i data-theme-toggle-icon class="fa-solid fa-moon"></i>
        </button>
        <a href="{{ route('home') }}" class="btn btn-outline btn-sm d-none d-md-inline-flex">
            <i class="fa-solid fa-globe me-1"></i> View Site
        </a>
        <span class="badge bg-soft-primary d-none d-md-inline">Admin</span>
        <form method="POST" action="{{ route('logout') }}" class="m-0">
            @csrf
            <button class="btn btn-icon btn-outline" title="Logout"><i class="fa-solid fa-right-from-bracket"></i></button>
        </form>
    </div>
</div>
