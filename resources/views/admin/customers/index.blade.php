@extends('layouts.admin')

@section('title', 'Customers')
@section('page-title', 'Advertiser Management')

@section('content')
<div class="card p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-700 mb-0"><i class="fa-solid fa-bullhorn text-gradient me-1"></i> All Advertisers</h6>
        <form method="GET" class="d-flex gap-2">
            <input type="text" class="form-control" name="search" value="{{ request('search') }}" placeholder="Search name / company / email...">
            <select class="form-select" name="status" style="width: auto;">
                <option value="">All statuses</option>
                @foreach (['pending', 'active', 'suspended', 'banned'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button class="btn btn-primary">Filter</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Advertiser</th>
                    <th>Company</th>
                    <th>Contact</th>
                    <th>Balance</th>
                    <th>Tasks</th>
                    <th>Deposits</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $c)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $c->avatar_url }}" class="avatar avatar-sm" alt="">
                                <div>
                                    <div class="fw-600">{{ $c->name }}</div>
                                    <div class="small text-muted">{{ $c->referral_code }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $c->company ?? '—' }}</td>
                        <td class="small text-muted">{{ $c->email ?? '—' }}<br>{{ $c->mobile ?? '' }}</td>
                        <td class="fw-700">{{ money($c->availableBalance()) }}</td>
                        <td>{{ $c->referred_users_count }}</td>
                        <td>{{ $c->deposits_count }}</td>
                        <td>
                            <span class="badge bg-soft-{{ $c->status === 'active' ? 'success' : ($c->status === 'pending' ? 'warning' : 'danger') }}">{{ ucfirst($c->status) }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.customers.show', $c) }}" class="btn btn-icon btn-outline btn-sm"><i class="fa-solid fa-eye"></i></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No advertisers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $customers->links() }}</div>
</div>
@endsection
