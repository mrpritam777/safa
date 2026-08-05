@extends('layouts.customer')

@section('title', 'Notifications')
@section('page-title', 'Notifications')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-800 mb-1">Notifications</h4>
        <p class="text-muted mb-0">Stay up to date with your campaigns.</p>
    </div>
    <div class="d-flex gap-2">
        <form method="POST" action="{{ route('customer.notifications.read-all') }}">
            @csrf
            <button class="btn btn-soft"><i class="fa-solid fa-check-double me-1"></i> Mark All Read</button>
        </form>
    </div>
</div>

<div class="card p-4">
    @if ($notifications->isEmpty())
        <div class="text-center text-muted py-5">No notifications yet.</div>
    @else
        <div class="d-grid gap-2">
            @foreach ($notifications as $notif)
                <div class="d-flex align-items-start gap-3 p-3 rounded-3 {{ $notif->is_read ? '' : 'bg-soft' }}">
                    <span class="stat-icon {{ $notif->type_color }}"><i class="fa-solid {{ $notif->type === 'task' ? 'fa-bullhorn' : ($notif->type === 'deposit' ? 'fa-arrow-down' : 'fa-bell') }}"></i></span>
                    <div class="flex-grow-1">
                        <div class="fw-700 small">{{ $notif->title }}</div>
                        <div class="small text-muted">{{ $notif->message }}</div>
                        <div class="small text-muted mt-1">{{ $notif->created_at->diffForHumans() }}</div>
                    </div>
                    <div class="d-flex gap-2">
                        @if (!$notif->is_read)
                            <form method="POST" action="{{ route('customer.notifications.read', $notif->id) }}">
                                @csrf
                                <button class="btn btn-soft btn-sm" title="Mark read"><i class="fa-solid fa-check"></i></button>
                            </form>
                        @endif
                        @if ($notif->link)
                            <a href="{{ $notif->link }}" class="btn btn-outline btn-sm" title="View"><i class="fa-solid fa-arrow-right"></i></a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-3">{{ $notifications->links() }}</div>
    @endif
</div>
@endsection
