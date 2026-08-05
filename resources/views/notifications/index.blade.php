@extends('layouts.user')

@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')
<div class="card p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-700 mb-0"><i class="fa-solid fa-bell text-gradient me-1"></i> All Notifications</h6>
        <form method="POST" action="{{ route('user.notifications.read-all') }}">
            @csrf
            <button class="btn btn-soft btn-sm"><i class="fa-solid fa-check-double me-1"></i> Mark all read</button>
        </form>
    </div>

    <div class="d-grid gap-2">
        @forelse ($notifications as $notif)
            <form method="POST" action="{{ route('user.notifications.read', $notif->id) }}" class="m-0">
                @csrf
                <button type="submit" class="w-100 border-0 bg-transparent p-0 text-start">
                    <div class="notif-item {{ $notif->is_read ? '' : 'notif-unread' }}">
                        <span class="notif-dot" style="background: linear-gradient(135deg, {{ $notif->type === 'bonus' ? '#f59e0b' : ($notif->type === 'task' ? '#6366f1' : ($notif->type === 'withdrawal' ? '#22d3ee' : '#10b981')) }}, #8b5cf6);">
                            <i class="fa-solid {{ $notif->type === 'bonus' ? 'fa-gift' : ($notif->type === 'task' ? 'fa-list-check' : ($notif->type === 'withdrawal' ? 'fa-arrow-up-from-bracket' : 'fa-bell')) }}"></i>
                        </span>
                        <span class="flex-grow-1">
                            <span class="d-flex justify-content-between">
                                <span class="fw-700">{{ $notif->title }}</span>
                                <span class="small text-muted ms-3">{{ $notif->created_at->diffForHumans() }}</span>
                            </span>
                            <span class="small text-muted d-block">{{ $notif->message }}</span>
                        </span>
                        @if (!$notif->is_read)
                            <span class="badge bg-soft-primary align-self-center">New</span>
                        @endif
                    </div>
                </button>
            </form>
        @empty
            <div class="empty-state">
                <div class="empty-icon"><i class="fa-solid fa-bell-slash"></i></div>
                <h6>No notifications</h6>
                <p class="text-muted mb-0">We'll notify you here when something happens.</p>
            </div>
        @endforelse
    </div>

    <div class="mt-3">{{ $notifications->links() }}</div>
</div>
@endsection
