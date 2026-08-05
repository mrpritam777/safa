@extends('layouts.admin')

@section('title', 'Banners')
@section('page-title', 'Banner Management')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-flag text-gradient me-1"></i> Add Banner</h6>
            <form method="POST" action="{{ route('admin.banners.store') }}" enctype="multipart/form-data" class="d-grid gap-3">
                @csrf
                <input type="text" class="form-control" name="title" placeholder="Title">
                <input type="text" class="form-control" name="subtitle" placeholder="Subtitle">
                <input type="url" class="form-control" name="link" placeholder="Link URL">
                <select class="form-select" name="placement">
                    <option value="home">Home</option>
                    <option value="tasks">Tasks</option>
                    <option value="app">App</option>
                </select>
                <input type="number" class="form-control" name="sort_order" placeholder="Sort order" value="0">
                <div>
                    <label class="form-label small">Banner Image (jpg/png/webp)</label>
                    <input type="file" class="form-control" name="image" accept="image/*" required>
                </div>
                <button class="btn btn-primary">Upload Banner</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-images text-gradient me-1"></i> Banners ({{ $banners->count() }})</h6>
            <div class="row g-3">
                @forelse ($banners as $banner)
                    <div class="col-md-6">
                        <div class="sf-banner-card position-relative overflow-hidden rounded-4">
                            <img src="{{ asset('storage/' . $banner->image) }}" class="w-100" style="height: 130px; object-fit: cover;" alt="{{ $banner->title }}">
                            <div class="position-absolute top-0 start-0 p-2 w-100 d-flex justify-content-between" style="background: linear-gradient(180deg, rgba(0,0,0,.55), transparent);">
                                <span class="badge bg-white bg-opacity-75 text-dark">{{ $banner->placement }}</span>
                                <span class="badge bg-soft-{{ $banner->status ? 'success' : 'secondary' }}">{{ $banner->status ? 'Active' : 'Inactive' }}</span>
                            </div>
                            <div class="p-3">
                                <div class="fw-700">{{ $banner->title ?? 'Untitled' }}</div>
                                <div class="small text-muted">{{ $banner->subtitle }}</div>
                                <div class="d-flex gap-2 mt-2">
                                    <form method="POST" action="{{ route('admin.banners.toggle', $banner) }}">
                                        @csrf
                                        <button class="btn btn-icon btn-outline btn-sm" title="Toggle"><i class="fa-solid fa-power-off"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" onsubmit="return confirm('Delete banner?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-icon btn-outline btn-sm"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center text-muted py-4">No banners yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
