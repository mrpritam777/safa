@extends('layouts.admin')

@section('title', isset($task) ? 'Edit Task' : 'Create Task')
@section('page-title', isset($task) ? 'Edit Task' : 'Create Task')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4 p-md-5">
            <form method="POST" action="{{ isset($task) ? route('admin.tasks.update', $task) : route('admin.tasks.store') }}">
                @csrf
                @if (isset($task)) @method('PUT') @endif

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Task Title</label>
                        <input type="text" class="form-control" name="title" value="{{ old('title', $task->title ?? '') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Category</label>
                        <select class="form-select" name="category_id" required>
                            @foreach ($categories as $c)
                                <option value="{{ $c->id }}" {{ old('category_id', $task->category_id ?? '') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="2">{{ old('description', $task->description ?? '') }}</textarea>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Reward ({{ setting('currency_symbol', '$') }})</label>
                        <input type="number" class="form-control" name="reward" step="0.01" min="0.01" value="{{ old('reward', $task->reward ?? '') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Est. Time (min)</label>
                        <input type="number" class="form-control" name="estimated_time" min="1" value="{{ old('estimated_time', $task->estimated_time ?? '') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Difficulty</label>
                        <select class="form-select" name="difficulty">
                            @foreach (['easy', 'medium', 'hard'] as $d)
                                <option value="{{ $d }}" {{ old('difficulty', $task->difficulty ?? 'easy') === $d ? 'selected' : '' }}>{{ ucfirst($d) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Expiry Date</label>
                        <input type="datetime-local" class="form-control" name="expiry_date" value="{{ old('expiry_date', isset($task) && $task->expiry_date ? $task->expiry_date->format('Y-m-d\TH:i') : '') }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Verification Method</label>
                        <select class="form-select" name="verification_method">
                            @foreach (['screenshot', 'username', 'auto', 'manual'] as $vm)
                                <option value="{{ $vm }}" {{ old('verification_method', $task->verification_method ?? 'screenshot') === $vm ? 'selected' : '' }}>{{ ucfirst($vm) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">External Link</label>
                        <input type="url" class="form-control" name="external_link" value="{{ old('external_link', $task->external_link ?? '') }}" placeholder="https://...">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Total Slots (0 = unlimited)</label>
                        <input type="number" class="form-control" name="total_slots" min="0" value="{{ old('total_slots', $task->total_slots ?? 0) }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Instructions</label>
                        <textarea class="form-control" name="instructions" rows="4" required>{{ old('instructions', $task->instructions ?? '') }}</textarea>
                        <div class="form-text">Step-by-step instructions shown to users.</div>
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="featured" id="featured" {{ old('featured', $task->featured ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="featured">Featured task</label>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="is_active" {{ old('is_active', ($task->status ?? 'active') === 'active') ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">Active (visible to users)</label>
                        </div>
                    </div>

                    <div class="col-12 d-flex gap-2">
                        <button class="btn btn-primary px-4">{{ isset($task) ? 'Update Task' : 'Create Task' }}</button>
                        <a href="{{ route('admin.tasks.index') }}" class="btn btn-outline">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
