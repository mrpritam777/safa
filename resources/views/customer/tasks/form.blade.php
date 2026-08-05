@extends('layouts.customer')

@section('title', isset($task) ? 'Edit Task' : 'Create Task')
@section('page-title', isset($task) ? 'Edit Task' : 'Create Task')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card p-4">
            @if (isset($task) && $task->rejection_reason)
                <div class="alert alert-danger d-flex align-items-start gap-2">
                    <i class="fa-solid fa-circle-exclamation mt-1"></i>
                    <div>
                        <div class="fw-700">This task was rejected</div>
                        <div class="small">{{ $task->rejection_reason }}</div>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ isset($task) ? route('customer.tasks.update', $task) : route('customer.tasks.store') }}">
                @csrf
                @if (isset($task)) @method('PUT') @endif

                <h6 class="fw-700 mb-3"><i class="fa-solid fa-circle-info text-gradient me-1"></i> Basic Details</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-8">
                        <label class="form-label">Task Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $task->title ?? '') }}" placeholder="e.g. Subscribe to my YouTube channel" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Category <span class="text-danger">*</span></label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select category</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $task->category_id ?? '') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Task Type <span class="text-danger">*</span></label>
                        <select name="task_type" class="form-select" required>
                            <option value="">Select type</option>
                            @foreach (task_types() as $key => $label)
                                <option value="{{ $key }}" {{ old('task_type', $task->task_type ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Target URL <span class="text-danger">*</span></label>
                        <input type="url" name="url" class="form-control" value="{{ old('url', $task->url ?? '') }}" placeholder="https://example.com" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="2" placeholder="Short description shown to workers">{{ old('description', $task->description ?? '') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Instructions <span class="text-danger">*</span></label>
                        <textarea name="instructions" class="form-control" rows="3" placeholder="Step-by-step instructions workers must follow" required>{{ old('instructions', $task->instructions ?? '') }}</textarea>
                    </div>
                </div>

                <h6 class="fw-700 mb-3"><i class="fa-solid fa-money-bill-wave text-gradient me-1"></i> Budget & Reward</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Reward per Worker <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">{{ setting('currency_symbol', '$') }}</span>
                            <input type="number" name="reward" class="form-control" step="0.01" min="{{ setting('min_reward', 0.1) }}" value="{{ old('reward', $task->reward ?? '') }}" placeholder="Min {{ setting('min_reward', 0.1) }}" {{ isset($task) && !in_array($task->status, ['pending', 'rejected']) ? 'disabled' : 'required' }}>
                        </div>
                        <div class="form-text">Min: {{ money(setting('min_reward', 0.1)) }}</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Total Workers / Slots <span class="text-danger">*</span></label>
                        <input type="number" name="total_slots" class="form-control" min="1" value="{{ old('total_slots', $task->total_slots ?? '') }}" placeholder="e.g. 100" {{ isset($task) && !in_array($task->status, ['pending', 'rejected']) ? 'disabled' : 'required' }}>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Max Daily Participants</label>
                        <input type="number" name="max_daily_participants" class="form-control" min="1" value="{{ old('max_daily_participants', $task->max_daily_participants ?? '') }}" placeholder="Unlimited">
                    </div>

                    @if (isset($task))
                        <div class="col-12">
                            <div class="alert alert-soft bg-soft p-3 mb-0">
                                <div class="d-flex flex-wrap gap-4 small">
                                    <span>Budget: <strong>{{ money($task->budget) }}</strong></span>
                                    <span>Service Fee ({{ $task->service_fee_percent }}%): <strong>{{ money($task->service_fee) }}</strong></span>
                                    <span>Total Cost: <strong>{{ money($task->total_cost) }}</strong></span>
                                    <span>Spent: <strong>{{ money($task->budget_spent) }}</strong></span>
                                    <span>Remaining: <strong class="text-success">{{ money($task->remainingBudget()) }}</strong></span>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="col-12">
                            <div class="alert alert-soft bg-soft p-3 mb-0 small">
                                A <strong>{{ setting('task_service_fee_percent', 10) }}%</strong> service fee applies to the total budget. The full cost is deducted from your wallet when you submit the task.
                            </div>
                        </div>
                    @endif
                </div>

                <h6 class="fw-700 mb-3"><i class="fa-solid fa-calendar text-gradient me-1"></i> Schedule & Targeting</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" class="form-control" value="{{ old('start_date', isset($task) && $task->start_date ? $task->start_date->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" class="form-control" value="{{ old('end_date', isset($task) && $task->end_date ? $task->end_date->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Target Country</label>
                        <input type="text" name="target_country" class="form-control" value="{{ old('target_country', $task->target_country ?? '') }}" placeholder="e.g. India">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Target Device</label>
                        <select name="target_device" class="form-select">
                            @foreach (['all' => 'All Devices', 'android' => 'Android', 'ios' => 'iOS', 'desktop' => 'Desktop'] as $k => $l)
                                <option value="{{ $k }}" {{ old('target_device', $task->target_device ?? 'all') === $k ? 'selected' : '' }}>{{ $l }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <h6 class="fw-700 mb-3"><i class="fa-solid fa-shield-halved text-gradient me-1"></i> Approval & Verification</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Approval Mode <span class="text-danger">*</span></label>
                        <select name="approval_mode" class="form-select" required>
                            <option value="manual" {{ old('approval_mode', $task->approval_mode ?? '') === 'manual' ? 'selected' : '' }}>Manual Review (you approve each)</option>
                            <option value="auto" {{ old('approval_mode', $task->approval_mode ?? '') === 'auto' ? 'selected' : '' }}>Auto Approve (instant)</option>
                        </select>
                    </div>
                    <div class="col-md-6 d-flex align-items-end">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="screenshot_required" value="1" id="screenshot_required" {{ old('screenshot_required', $task->screenshot_required ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="screenshot_required">Require screenshot proof from workers</label>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center border-top pt-4">
                    <a href="{{ route('customer.tasks.index') }}" class="btn btn-outline"><i class="fa-solid fa-arrow-left me-1"></i> Cancel</a>
                    <button class="btn btn-primary px-5"><i class="fa-solid fa-paper-plane me-1"></i> {{ isset($task) ? 'Update Task' : 'Submit for Approval' }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
