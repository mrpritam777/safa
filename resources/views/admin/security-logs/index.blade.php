@extends('layouts.admin')

@section('title', 'Security Logs')
@section('page-title', 'Login Activity')

@section('content')
<div class="card p-3 p-md-4">
    <h6 class="fw-700 mb-3"><i class="fa-solid fa-shield-halved text-gradient me-1"></i> Login Logs</h6>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email / Mobile</th>
                    <th>IP Address</th>
                    <th>Device</th>
                    <th>Status</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $log->user->avatar_url ?? '' }}" class="avatar avatar-sm" alt="">
                                <span class="fw-600 small">{{ $log->user->name ?? 'Guest attempt' }}</span>
                            </div>
                        </td>
                        <td class="small text-muted">{{ $log->email }}</td>
                        <td><code>{{ $log->ip }}</code></td>
                        <td class="small text-muted">{{ \Illuminate\Support\Str::limit($log->user_agent, 40) }}</td>
                        <td>
                            <span class="badge bg-soft-{{ $log->status === 'success' ? 'success' : 'danger' }}">{{ ucfirst($log->status) }}</span>
                        </td>
                        <td class="small text-muted">{{ $log->login_at?->format('d M, h:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">No login activity yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $logs->links() }}</div>
</div>
@endsection
