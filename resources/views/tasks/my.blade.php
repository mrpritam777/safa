@extends('layouts.user')

@section('title', 'My Submissions')
@section('page-title', 'My Submissions')

@section('content')
<div class="card p-3 p-md-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h6 class="fw-700 mb-0"><i class="fa-solid fa-layer-group text-gradient me-1"></i> Task Submissions</h6>
        <div class="d-flex gap-2">
            <a href="{{ request()->fullUrlWithQuery(['status' => '']) }}" class="btn btn-soft btn-sm {{ !request('status') ? 'active' : '' }}">All</a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}" class="btn btn-soft btn-sm {{ request('status') == 'pending' ? 'active' : '' }}">Pending</a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'approved']) }}" class="btn btn-soft btn-sm {{ request('status') == 'approved' ? 'active' : '' }}">Approved</a>
            <a href="{{ request()->fullUrlWithQuery(['status' => 'rejected']) }}" class="btn btn-soft btn-sm {{ request('status') == 'rejected' ? 'active' : '' }}">Rejected</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Category</th>
                    <th>Reward</th>
                    <th>Submitted</th>
                    <th>Status</th>
                    <th class="text-end">Proof</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($submissions as $sub)
                    <tr>
                        <td>
                            <a class="fw-600" href="{{ route('tasks.show', $sub->task) }}">{{ \Illuminate\Support\Str::limit($sub->task->title ?? '-', 36) }}</a>
                            @if ($sub->username)
                                <div class="small text-muted">@ {{ $sub->username }}</div>
                            @endif
                        </td>
                        <td><span class="badge" style="background: {{ $sub->task->category->color ?? '#6366f1' }}22; color: {{ $sub->task->category->color ?? '#6366f1' }};">{{ $sub->task->category->name ?? '-' }}</span></td>
                        <td class="fw-700 text-success">{{ money($sub->task->reward ?? 0) }}</td>
                        <td class="small text-muted">{{ $sub->created_at->format('d M Y, h:i A') }}</td>
                        <td>
                            <span class="badge bg-soft-{{ $sub->status_color }}">
                                <i class="fa-solid {{ $sub->status === 'approved' ? 'fa-circle-check' : ($sub->status === 'rejected' ? 'fa-circle-xmark' : 'fa-hourglass-half') }} me-1"></i>{{ ucfirst($sub->status) }}
                            </span>
                            @if ($sub->admin_note)
                                <div class="small text-muted mt-1" data-bs-toggle="tooltip" title="{{ $sub->admin_note }}">Note: {{ \Illuminate\Support\Str::limit($sub->admin_note, 24) }}</div>
                            @endif
                        </td>
                        <td class="text-end">
                            @if ($sub->screenshot_path)
                                <a href="{{ asset('storage/' . $sub->screenshot_path) }}" target="_blank" class="btn btn-icon btn-outline btn-sm"><i class="fa-solid fa-image"></i></a>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <div class="empty-icon"><i class="fa-solid fa-file-circle-question"></i></div>
                                <h6>No submissions found</h6>
                                <p class="text-muted mb-3">Go explore tasks and start earning!</p>
                                <a href="{{ route('tasks.index') }}" class="btn btn-primary">Browse Tasks</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $submissions->links() }}</div>
</div>
@endsection
