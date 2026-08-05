@extends('layouts.admin')

@section('title', 'Notifications')
@section('page-title', 'Push Notifications')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-paper-plane text-gradient me-1"></i> Send Notification</h6>
            <form method="POST" action="{{ route('admin.notifications.send') }}" class="d-grid gap-3">
                @csrf
                <input type="text" class="form-control" name="title" placeholder="Title" required>
                <textarea class="form-control" name="message" rows="4" placeholder="Message" required></textarea>
                <select class="form-select" name="type">
                    <option value="info">Info</option>
                    <option value="task">Task</option>
                    <option value="withdrawal">Withdrawal</option>
                    <option value="deposit">Deposit</option>
                    <option value="bonus">Bonus</option>
                    <option value="system">System</option>
                </select>
                <input type="text" class="form-control" name="link" placeholder="Link (optional)">
                <select class="form-select" name="audience">
                    <option value="all_users">All users</option>
                    <option value="active">Active users only</option>
                </select>
                <button class="btn btn-primary">Send to All</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h6 class="fw-700 mb-0"><i class="fa-solid fa-bell text-gradient me-1"></i> History</h6>
                <div class="d-flex gap-2">
                    <a href="{{ request()->fullUrlWithQuery(['type' => '']) }}" class="btn btn-soft btn-sm {{ !request('type') ? 'active' : '' }}">All</a>
                    @foreach (['info', 'task', 'withdrawal', 'deposit', 'bonus', 'system'] as $t)
                        <a href="{{ request()->fullUrlWithQuery(['type' => $t]) }}" class="btn btn-soft btn-sm {{ request('type') == $t ? 'active' : '' }}">{{ ucfirst($t) }}</a>
                    @endforeach
                </div>
            </div>

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Message</th>
                            <th>Type</th>
                            <th>Read</th>
                            <th>Sent</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($notifications as $n)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $n->user->avatar_url ?? '' }}" class="avatar avatar-sm" alt="">
                                        <span class="fw-600 small">{{ $n->user->name ?? 'Deleted user' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-600 small">{{ $n->title }}</div>
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($n->message, 50) }}</div>
                                </td>
                                <td><span class="badge bg-soft-primary">{{ $n->type }}</span></td>
                                <td>
                                    <span class="badge bg-soft-{{ $n->is_read ? 'success' : 'secondary' }}">{{ $n->is_read ? 'Read' : 'Unread' }}</span>
                                </td>
                                <td class="small text-muted">{{ $n->created_at->diffForHumans() }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.notifications.destroy', $n) }}" class="d-inline" onsubmit="return confirm('Delete notification?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-icon btn-outline btn-sm"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No notifications.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div>{{ $notifications->links() }}</div>
        </div>
    </div>
</div>
@endsection
