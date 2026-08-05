<div class="sf-topbar d-flex align-items-center justify-content-between gap-3">
    <div class="d-flex align-items-center gap-2">
        <button class="btn btn-icon btn-outline d-lg-none" data-sidebar-toggle><i class="fa-solid fa-bars"></i></button>
        <h1 class="h5 mb-0">@yield('page-title', 'Advertiser Dashboard')</h1>
    </div>

    <div class="d-flex align-items-center gap-2">
        <button class="theme-toggle d-none d-sm-inline-flex" data-theme-toggle aria-label="Toggle theme">
            <i data-theme-toggle-icon class="fa-solid fa-moon"></i>
        </button>

        <a href="{{ route('customer.wallet') }}" class="btn btn-success-soft btn-sm d-none d-md-inline-flex">
            <i class="fa-solid fa-circle-plus me-1"></i> Deposit
        </a>

        <div class="dropdown">
            <button class="btn btn-icon btn-outline position-relative" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fa-solid fa-bell"></i>
                @php($unread = auth()->user()->notifications()->where('is_read', false)->count())
                @if ($unread > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill text-bg-danger" style="font-size: .6rem;">{{ $unread }}</span>
                @endif
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-0" style="width: 320px;">
                <li class="dropdown-header fw-bold py-2 px-3 d-flex justify-content-between align-items-center">
                    Notifications
                    <a href="{{ route('customer.notifications') }}" class="small">View all</a>
                </li>
                @php($notifs = auth()->user()->notifications()->latest()->take(5)->get())
                @forelse ($notifs as $notif)
                    <li>
                        <a class="dropdown-item d-flex gap-2 py-2 px-3 {{ $notif->is_read ? '' : 'bg-soft' }}" href="{{ $notif->link ?: route('customer.notifications') }}">
                            <i class="fa-solid {{ $notif->type === 'task' ? 'fa-bullhorn' : ($notif->type === 'deposit' ? 'fa-arrow-down' : 'fa-bell') }} mt-1" style="color: var(--sf-primary);"></i>
                            <span class="text-truncate">{{ $notif->title }}</span>
                        </a>
                    </li>
                @empty
                    <li><span class="dropdown-item text-muted text-center py-3">No notifications yet</span></li>
                @endforelse
            </ul>
        </div>

        <a href="{{ route('customer.profile') }}" class="btn btn-icon btn-outline p-0 overflow-hidden" style="border-radius: 50%;">
            <img src="{{ auth()->user()->avatar_url }}" alt="{{ auth()->user()->name }}" class="avatar avatar-sm" style="width: 40px; height: 40px;">
        </a>
    </div>
</div>
