@extends('layouts.app')

@section('title', $page->title . ' - ' . setting('site_name', 'SAFA'))

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <nav class="small text-muted mb-3">
                    <a href="{{ route('home') }}" class="text-muted">Home</a>
                    <i class="fa-solid fa-chevron-right mx-1" style="font-size: .6rem;"></i>
                    <span>{{ $page->title }}</span>
                </nav>
                <div class="card card-glass p-4 p-md-5">
                    <h1 class="fw-800 mb-4">{{ $page->title }}</h1>
                    <div class="text-muted" style="line-height: 1.8;">{!! nl2br(e($page->content)) !!}</div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
