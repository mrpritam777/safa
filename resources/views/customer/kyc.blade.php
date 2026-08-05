@extends('layouts.customer')

@section('title', 'KYC Verification')
@section('page-title', 'KYC Verification')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        @if ($kyc && $kyc->status === 'approved')
            <div class="card p-5 text-center">
                <span class="stat-icon green mx-auto mb-3"><i class="fa-solid fa-circle-check fs-3"></i></span>
                <h5 class="fw-800 mb-2">You are verified!</h5>
                <p class="text-muted mb-0">Your identity has been verified. Enjoy the full benefits of your advertiser account.</p>
            </div>
        @elseif ($kyc && $kyc->status === 'pending')
            <div class="card p-5 text-center">
                <span class="stat-icon gold mx-auto mb-3"><i class="fa-solid fa-hourglass-half fs-3"></i></span>
                <h5 class="fw-800 mb-2">Verification in progress</h5>
                <p class="text-muted mb-0">We are reviewing your documents. This usually takes 24-48 hours.</p>
                <p class="small text-muted mt-2">Submitted: {{ $kyc->created_at->diffForHumans() }}</p>
            </div>
        @else
            <div class="card p-4">
                <h6 class="fw-700 mb-1"><i class="fa-solid fa-id-card text-gradient me-1"></i> Identity Verification</h6>
                <p class="text-muted small mb-4">Verify your identity to unlock trusted advertiser status. Your documents are encrypted and stored securely.</p>

                <form method="POST" action="{{ route('customer.kyc.submit') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Full Legal Name <span class="text-danger">*</span></label>
                            <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Document Type <span class="text-danger">*</span></label>
                            <select name="document_type" class="form-select" required>
                                <option value="">Select</option>
                                @foreach (['aadhaar' => 'Aadhaar Card', 'pan' => 'PAN Card', 'passport' => 'Passport', 'driving_license' => 'Driving License'] as $k => $l)
                                    <option value="{{ $k }}" {{ old('document_type') === $k ? 'selected' : '' }}>{{ $l }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Document Number <span class="text-danger">*</span></label>
                            <input type="text" name="document_number" class="form-control" value="{{ old('document_number') }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Front Image <span class="text-danger">*</span></label>
                            <div class="upload-zone" data-upload-zone="Front of document">
                                <input type="file" name="front_image" accept="image/*" class="d-none" required>
                                <i class="fa-solid fa-image fs-3 text-gradient mb-2 d-block"></i>
                                <div class="small text-muted" data-file-name>Front of document</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Back Image</label>
                            <div class="upload-zone" data-upload-zone="Back of document (optional)">
                                <input type="file" name="back_image" accept="image/*" class="d-none">
                                <i class="fa-solid fa-image fs-3 text-gradient mb-2 d-block"></i>
                                <div class="small text-muted" data-file-name>Back of document (optional)</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Selfie</label>
                            <div class="upload-zone" data-upload-zone="Selfie with document (optional)">
                                <input type="file" name="selfie" accept="image/*" class="d-none">
                                <i class="fa-solid fa-camera fs-3 text-gradient mb-2 d-block"></i>
                                <div class="small text-muted" data-file-name>Selfie with document (optional)</div>
                            </div>
                        </div>
                    </div>
                    <button class="btn btn-primary px-5"><i class="fa-solid fa-paper-plane me-1"></i> Submit for Verification</button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection
