@extends('layouts.admin')

@section('title', 'Users')
@section('page-title', 'User Management')

@section('content')
<div class="card p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-700 mb-0"><i class="fa-solid fa-users text-gradient me-1"></i> All Users</h6>
        <div class="d-flex gap-2 flex-wrap">
            <form method="GET" class="d-flex gap-2">
                <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search name / email / mobile...">
                <select class="form-select" name="status" style="width: auto;">
                    <option value="">All statuses</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                    <option value="banned" {{ request('status') == 'banned' ? 'selected' : '' }}>Banned</option>
                </select>
                <button class="btn btn-primary">Filter</button>
            </form>
            <button class="btn btn-soft" data-bs-toggle="modal" data-bs-target="#addUserModal"><i class="fa-solid fa-plus me-1"></i> Add User</button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Contact</th>
                    <th>Balance</th>
                    <th>Earned</th>
                    <th>Tasks</th>
                    <th>Referred</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $u->avatar_url }}" class="avatar avatar-sm" alt="">
                                <div>
                                    <div class="fw-600">{{ $u->name }}</div>
                                    <div class="small text-muted">{{ $u->referral_code }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small text-muted">{{ $u->email ?? '—' }}<br>{{ $u->mobile ?? '' }}</td>
                        <td class="fw-700">{{ money($u->availableBalance()) }}</td>
                        <td>{{ money($u->total_earned) }}</td>
                        <td>{{ $u->tasks_completed }}</td>
                        <td>{{ $u->referred_users_count }}</td>
                        <td>
                            <span class="badge bg-soft-{{ $u->status === 'active' ? 'success' : ($u->status === 'banned' ? 'danger' : 'warning') }}">{{ ucfirst($u->status) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.users.show', $u) }}" class="btn btn-icon btn-outline btn-sm"><i class="fa-solid fa-eye"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No users found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $users->links() }}</div>
</div>

{{-- Add user modal --}}
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-2">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-800">Add User</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.users.store') }}" class="d-grid gap-3">
                    @csrf
                    <input type="text" class="form-control" name="name" placeholder="Full name" required>
                    <input type="email" class="form-control" name="email" placeholder="Email (optional)">
                    <input type="text" class="form-control" name="mobile" placeholder="Mobile (optional)">
                    <input type="password" class="form-control" name="password" placeholder="Password (min 8)" required>
                    <input type="number" class="form-control" name="balance" step="0.01" placeholder="Starting balance">
                    <button class="btn btn-primary w-100">Create User</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
