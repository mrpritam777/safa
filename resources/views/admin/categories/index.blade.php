@extends('layouts.admin')

@section('title', 'Categories')
@section('page-title', 'Category Management')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-plus text-gradient me-1"></i> Add Category</h6>
            <form method="POST" action="{{ route('admin.categories.store') }}" class="d-grid gap-3">
                @csrf
                <input type="text" class="form-control" name="name" placeholder="Category name" required>
                <input type="text" class="form-control" name="icon" placeholder="Font Awesome icon, e.g. fa-brands fa-youtube" required>
                <div class="row g-2">
                    <div class="col-7">
                        <input type="color" class="form-control form-control-color w-100" name="color" value="#6366f1" title="Color">
                    </div>
                    <div class="col-5">
                        <input type="number" class="form-control" name="sort_order" placeholder="Sort" value="0">
                    </div>
                </div>
                <textarea class="form-control" name="description" rows="2" placeholder="Short description"></textarea>
                <button class="btn btn-primary">Add Category</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-tags text-gradient me-1"></i> Categories ({{ $categories->count() }})</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Category</th><th>Icon</th><th>Tasks</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
                    <tbody>
                        @forelse ($categories as $cat)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="task-icon" style="width: 38px; height: 38px; font-size: .95rem; background: linear-gradient(135deg, {{ $cat->color }}, #8b5cf6);"><i class="{{ $cat->icon }}"></i></span>
                                        <span class="fw-600">{{ $cat->name }}</span>
                                    </div>
                                </td>
                                <td><code>{{ $cat->icon }}</code></td>
                                <td>{{ $cat->tasks_count }}</td>
                                <td><span class="badge bg-soft-{{ $cat->status ? 'success' : 'secondary' }}">{{ $cat->status ? 'Active' : 'Inactive' }}</span></td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.categories.toggle', $cat) }}" class="d-inline">
                                        @csrf
                                        <button class="btn btn-icon btn-outline btn-sm" title="Toggle status"><i class="fa-solid fa-power-off"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="d-inline" onsubmit="return confirm('Delete category?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-icon btn-outline btn-sm"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No categories yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
