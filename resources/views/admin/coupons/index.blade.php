@extends('layouts.admin')

@section('title', 'Coupons')
@section('page-title', 'Coupon Management')

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-ticket text-gradient me-1"></i> Add Coupon</h6>
            <form method="POST" action="{{ route('admin.coupons.store') }}" class="d-grid gap-3">
                @csrf
                <div class="row g-2">
                    <div class="col-8">
                        <input type="text" class="form-control text-uppercase" name="code" placeholder="CODE" required>
                    </div>
                    <div class="col-4">
                        <select class="form-select" name="type">
                            <option value="percent">% Off</option>
                            <option value="fixed">Fixed</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small">Value</label>
                        <input type="number" class="form-control" name="value" step="0.01" min="0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Min. Amount</label>
                        <input type="number" class="form-control" name="min_amount" step="0.01" min="0">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Max Discount</label>
                        <input type="number" class="form-control" name="max_discount" step="0.01" min="0">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Usage Limit</label>
                        <input type="number" class="form-control" name="usage_limit" min="0">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Valid From</label>
                        <input type="date" class="form-control" name="valid_from">
                    </div>
                    <div class="col-6">
                        <label class="form-label small">Valid To</label>
                        <input type="date" class="form-control" name="valid_to">
                    </div>
                </div>
                <button class="btn btn-primary">Create Coupon</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-tags text-gradient me-1"></i> Coupons ({{ $coupons->count() }})</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Code</th>
                            <th>Discount</th>
                            <th>Used</th>
                            <th>Validity</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($coupons as $coupon)
                            <tr>
                                <td>
                                    <span class="badge bg-soft-primary fw-700">{{ $coupon->code }}</span>
                                    @if ($coupon->min_amount > 0)
                                        <div class="small text-muted">Min {{ money($coupon->min_amount) }}</div>
                                    @endif
                                </td>
                                <td class="fw-700">
                                    {{ $coupon->type === 'percent' ? $coupon->value . '%' : money($coupon->value) }}
                                    @if ($coupon->max_discount !== null)
                                        <div class="small text-muted">Up to {{ money($coupon->max_discount) }}</div>
                                    @endif
                                </td>
                                <td>{{ $coupon->usages_count }}{{ $coupon->usage_limit ? ' / ' . $coupon->usage_limit : '' }}</td>
                                <td class="small">
                                    @if ($coupon->valid_from || $coupon->valid_to)
                                        {{ $coupon->valid_from?->format('d M') }} → {{ $coupon->valid_to?->format('d M') }}
                                    @else
                                        <span class="text-muted">No expiry</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-soft-{{ $coupon->status ? 'success' : 'secondary' }}">{{ $coupon->status ? 'Active' : 'Inactive' }}</span>
                                </td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('admin.coupons.toggle', $coupon) }}" class="d-inline">
                                        @csrf
                                        <button class="btn btn-icon btn-outline btn-sm" title="Toggle"><i class="fa-solid fa-power-off"></i></button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" class="d-inline" onsubmit="return confirm('Delete coupon?');">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-icon btn-outline btn-sm"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">No coupons yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
