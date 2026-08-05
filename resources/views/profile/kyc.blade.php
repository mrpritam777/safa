@extends('layouts.user')

@section('title', 'KYC Verification')
@section('page-title', 'KYC Verification')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        @if ($kyc)
            <div class="card p-4 mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="fw-700 mb-1">Verification Status</h6>
                        <span class="badge bg-soft-{{ $kyc->status_color }} fs-6">
                            <i class="fa-solid {{ $kyc->status === 'approved' ? 'fa-circle-check' : ($kyc->status === 'rejected' ? 'fa-circle-xmark' : 'fa-hourglass-half') }} me-1"></i>{{ ucfirst($kyc->status) }}
                        </span>
                    </div>
                    <div class="text-end small text-muted">
                        Submitted: {{ $kyc->created_at->format('d M Y') }}<br>
                        @if ($kyc->reviewed_at) Reviewed: {{ $kyc->reviewed_at->format('d M Y') }}@endif
                    </div>
                </div>
                @if ($kyc->admin_note)
                    <div class="alert alert-danger mt-3 mb-0">Note from admin: {{ $kyc->admin_note }}</div>
                @endif
            </div>
        @endif

        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-id-card text-gradient me-1"></i> Submit KYC Documents</h6>
            <form method="POST" action="{{ route('user.kyc.submit') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name (as per document)</label>
                        <input type="text" class="form-control" name="full_name" value="{{ old('full_name', $user->name) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Document Type</label>
                        <select class="form-select" name="document_type" required>
                            <option value="aadhaar">Aadhaar Card</option>
                            <option value="pan">PAN Card</option>
                            <option value="passport">Passport</option>
                            <option value="driving_license">Driving License</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Document Number</label>
                        <input type="text" class="form-control" name="document_number" value="{{ old('document_number') }}" placeholder="Document number" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Selfie (holding document)</label>
                        <input type="file" class="form-control" name="selfie" accept="image/*" required data-file-label="#selfieLabel">
                        <div class="form-text" id="selfieLabel">Clear selfie with document</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Document Front</label>
                        <input type="file" class="form-control" name="front_image" accept="image/*" required data-file-label="#frontLabel">
                        <div class="form-text" id="frontLabel">Front side of document</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Document Back <span class="text-muted">(optional)</span></label>
                        <input type="file" class="form-control" name="back_image" accept="image/*" data-file-label="#backLabel">
                        <div class="form-text" id="backLabel">Back side of document</div>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary px-4" {{ $kyc && $kyc->status === 'pending' ? 'disabled' : '' }}>
                            <i class="fa-solid fa-paper-plane me-1"></i> Submit for Review
                        </button>
                        @if ($kyc && $kyc->status === 'pending')
                            <span class="small text-muted ms-2">You already have a pending verification.</span>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-glass p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-circle-info text-gradient me-1"></i> Why verify?</h6>
            <ul class="list-unstyled d-grid gap-3 small text-muted mb-0">
                <li><i class="fa-solid fa-circle-check text-success me-2"></i>Required to withdraw funds</li>
                <li><i class="fa-solid fa-circle-check text-success me-2"></i>Unlocks higher withdrawal limits</li>
                <li><i class="fa-solid fa-circle-check text-success me-2"></i>Builds trust & prevents fraud</li>
                <li><i class="fa-solid fa-circle-check text-success me-2"></i>Usually verified within 24 hours</li>
            </ul>
            <div class="alert alert-warning mt-3 small mb-0">
                <i class="fa-solid fa-shield-halved me-1"></i> Your documents are encrypted and used only for identity verification.
            </div>
        </div>
    </div>
</div>
@endsection
