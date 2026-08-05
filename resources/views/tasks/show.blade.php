@extends('layouts.app')

@section('title', $task->title . ' - ' . setting('site_name', 'SAFA'))

@section('content')
<section class="py-4">
    <div class="container">
        <nav class="small text-muted mb-3">
            <a href="{{ route('tasks.index') }}" class="text-muted">Tasks</a>
            <i class="fa-solid fa-chevron-right mx-1" style="font-size: .6rem;"></i>
            <a href="{{ route('tasks.index', ['category' => $task->category_id]) }}" class="text-muted">{{ $task->category->name }}</a>
            <i class="fa-solid fa-chevron-right mx-1" style="font-size: .6rem;"></i>
            <span>{{ \Illuminate\Support\Str::limit($task->title, 30) }}</span>
        </nav>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card card-glass p-4 p-md-5">
                    <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="task-icon" style="width: 56px; height: 56px; font-size: 1.4rem; background: linear-gradient(135deg, {{ $task->category->color ?? '#6366f1' }}, #8b5cf6);">
                                <i class="{{ $task->category->icon ?? 'fa-solid fa-circle' }}"></i>
                            </span>
                            <div>
                                <span class="badge mb-1" style="background: {{ $task->category->color ?? '#6366f1' }}22; color: {{ $task->category->color ?? '#6366f1' }};">{{ $task->category->name }}</span>
                                <h1 class="fw-800 mb-0" style="font-size: 1.5rem;">{{ $task->title }}</h1>
                            </div>
                        </div>
                        <span class="badge bg-soft-{{ $task->difficulty_color }}"><i class="fa-solid fa-signal me-1"></i>{{ ucfirst($task->difficulty) }}</span>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-3">
                            <div class="card-neumorphic p-3 text-center">
                                <div class="small text-muted">Reward</div>
                                <div class="fw-800 fs-5 text-success">{{ money($task->reward) }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card-neumorphic p-3 text-center">
                                <div class="small text-muted">Time</div>
                                <div class="fw-800 fs-5">{{ $task->estimated_time }} min</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card-neumorphic p-3 text-center">
                                <div class="small text-muted">Slots Left</div>
                                <div class="fw-800 fs-5">{{ $task->total_slots ? max(0, $task->total_slots - $task->completed_slots) : '∞' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="card-neumorphic p-3 text-center">
                                <div class="small text-muted">Verification</div>
                                <div class="fw-800 fs-6">{{ ucfirst($task->verification_method) }}</div>
                            </div>
                        </div>
                    </div>

                    @if ($task->description)
                        <h6 class="fw-700 mb-2"><i class="fa-solid fa-circle-info text-gradient me-1"></i> About this task</h6>
                        <p class="text-muted mb-4">{{ $task->description }}</p>
                    @endif

                    <h6 class="fw-700 mb-2"><i class="fa-solid fa-list-ol text-gradient me-1"></i> Instructions</h6>
                    <div class="text-muted mb-4" style="white-space: pre-line; line-height: 1.8;">{{ $task->instructions }}</div>

                    @if ($task->external_link)
                        <a href="{{ $task->external_link }}" target="_blank" rel="noopener nofollow" class="btn btn-soft mb-4">
                            <i class="fa-solid fa-up-right-from-square me-1"></i> Open task link
                        </a>
                    @endif

                    @if ($task->expiry_date)
                        <div class="alert alert-warning d-flex align-items-center gap-2">
                            <i class="fa-solid fa-clock"></i> Task expires on {{ $task->expiry_date->format('d M Y, h:i A') }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-4">
                {{-- Submission panel --}}
                <div class="card card-glass p-4 mb-4">
                    @auth
                        @if ($submission)
                            <div class="text-center">
                                <span class="badge bg-soft-{{ $submission->status_color }} fs-6 mb-3">
                                    <i class="fa-solid {{ $submission->status === 'approved' ? 'fa-circle-check' : ($submission->status === 'rejected' ? 'fa-circle-xmark' : 'fa-hourglass-half') }} me-1"></i>
                                    {{ ucfirst($submission->status) }}
                                </span>
                                <p class="text-muted small mb-0">You submitted this task on {{ $submission->created_at->format('d M Y') }}. Check <a href="{{ route('tasks.my') }}">My Submissions</a> for status updates.</p>
                                @if ($submission->status === 'rejected' && $submission->admin_note)
                                    <div class="alert alert-danger small mt-3 mb-0">Rejected: {{ $submission->admin_note }}</div>
                                @endif
                            </div>
                        @elseif ($task->isAvailable())
                            <h6 class="fw-700 mb-3"><i class="fa-solid fa-paper-plane text-gradient me-1"></i> Submit Proof</h6>
                            <form method="POST" action="{{ route('tasks.submit', $task) }}" enctype="multipart/form-data" class="d-grid gap-3">
                                @csrf
                                @if ($task->verification_method === 'username')
                                    <div>
                                        <label class="form-label">Your {{ $task->category->name }} Username</label>
                                        <input type="text" class="form-control" name="username" placeholder="@username" required>
                                    </div>
                                @endif
                                @if (in_array($task->verification_method, ['screenshot', 'manual']))
                                    <div class="upload-zone" data-upload-zone="Click to upload proof">
                                        <input type="file" name="screenshot" accept="image/*" class="d-none" required>
                                        <i class="fa-solid fa-cloud-arrow-up fs-3 text-gradient mb-2 d-block"></i>
                                        <div class="small text-muted" data-file-name>Click to upload proof screenshot</div>
                                        <div class="small text-muted">JPG, PNG, WEBP · max 5MB</div>
                                    </div>
                                @endif
                                <div>
                                    <label class="form-label">Proof Text <span class="text-muted">(optional)</span></label>
                                    <textarea class="form-control" name="proof_text" rows="3" placeholder="Any additional details..."></textarea>
                                </div>
                                <button class="btn btn-primary py-3"><i class="fa-solid fa-send me-1"></i> Submit Task</button>
                            </form>
                        @else
                            <div class="text-center">
                                <span class="badge bg-soft-danger fs-6 mb-2"><i class="fa-solid fa-circle-xmark me-1"></i>Task Full</span>
                                <p class="text-muted small mb-0">This task has reached its submission limit.</p>
                            </div>
                        @endif
                    @else
                        <div class="text-center">
                            <i class="fa-solid fa-lock fs-2 text-muted mb-2 d-block"></i>
                            <h6 class="fw-700">Login to submit this task</h6>
                            <p class="text-muted small mb-3">Create a free account and start earning immediately.</p>
                            <a href="{{ route('login') }}" class="btn btn-primary w-100">Log in</a>
                            <a href="{{ route('register') }}" class="btn btn-outline w-100 mt-2">Register Free</a>
                        </div>
                    @endauth
                </div>

                {{-- Similar tasks --}}
                @if ($relatedTasks->isNotEmpty())
                    <div class="card card-glass p-4">
                        <h6 class="fw-700 mb-3"><i class="fa-solid fa-layer-group text-gradient me-1"></i> Similar Tasks</h6>
                        <div class="d-grid gap-2">
                            @foreach ($relatedTasks as $rt)
                                <a href="{{ route('tasks.show', $rt) }}" class="d-flex justify-content-between align-items-center p-2 rounded-3" style="background: var(--sf-bg-soft); text-decoration: none; color: inherit;">
                                    <span class="small fw-600 text-truncate">{{ \Illuminate\Support\Str::limit($rt->title, 34) }}</span>
                                    <span class="badge bg-soft-success ms-2 flex-shrink-0">{{ money($rt->reward) }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
