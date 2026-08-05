@extends('layouts.admin')

@section('title', 'CMS Pages')
@section('page-title', 'Page Management')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-plus text-gradient me-1"></i> New Page</h6>
            <form method="POST" action="{{ route('admin.cms.store') }}" class="d-grid gap-3">
                @csrf
                <input type="text" class="form-control" name="title" placeholder="Page title" required>
                <textarea class="form-control" name="content" rows="10" placeholder="Page content (HTML supported)" required></textarea>
                <button class="btn btn-primary">Create Page</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-file-lines text-gradient me-1"></i> Pages ({{ $pages->count() }})</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pages as $page)
                            <tr>
                                <td class="fw-600">{{ $page->title }}</td>
                                <td><code>{{ $page->slug }}</code></td>
                                <td><span class="badge bg-soft-{{ $page->status ? 'success' : 'secondary' }}">{{ $page->status ? 'Published' : 'Draft' }}</span></td>
                                <td class="small text-muted">{{ $page->updated_at->diffForHumans() }}</td>
                                <td class="text-end">
                                    <button class="btn btn-icon btn-outline btn-sm" data-bs-toggle="modal" data-bs-target="#editPage{{ $page->id }}"><i class="fa-solid fa-pen"></i></button>
                                    <form method="POST" action="{{ route('admin.cms.destroy', $page) }}" class="d-inline" onsubmit="return confirm('Delete page?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-icon btn-outline btn-sm"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>

                            <div class="modal fade" id="editPage{{ $page->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content p-2">
                                        <div class="modal-header border-0">
                                            <h5 class="modal-title fw-800">Edit Page</h5>
                                            <button class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form method="POST" action="{{ route('admin.cms.update', $page) }}">
                                                @csrf @method('PUT')
                                                <label class="form-label">Title</label>
                                                <input type="text" class="form-control mb-3" name="title" value="{{ $page->title }}" required>
                                                <label class="form-label">Content</label>
                                                <textarea class="form-control" name="content" rows="8" required>{{ $page->content }}</textarea>
                                                <div class="form-check form-switch mt-2">
                                                    <input class="form-check-input" type="checkbox" name="status" id="pg{{ $page->id }}" {{ $page->status ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="pg{{ $page->id }}">Published</label>
                                                </div>
                                                <button class="btn btn-primary w-100 mt-3">Save Changes</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No pages yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
