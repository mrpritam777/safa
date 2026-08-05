@extends('layouts.customer')

@section('title', 'Deposit Invoice')
@section('page-title', 'Deposit Invoice')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4 p-md-5" id="invoice">
            <div class="d-flex flex-wrap justify-content-between align-items-start mb-4">
                <div>
                    <h4 class="fw-800 mb-1">{{ setting('site_name', 'SAFA') }}</h4>
                    <div class="text-muted small">Advertiser Deposit Invoice</div>
                </div>
                <div class="text-end">
                    <div class="fw-700">Invoice #{{ $deposit->deposit_id }}</div>
                    <div class="text-muted small">{{ $deposit->created_at->format('d M Y H:i') }}</div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="small text-muted mb-1">Billed To</div>
                    <div class="fw-600">{{ $deposit->user->name }}</div>
                    <div class="small text-muted">{{ $deposit->user->email }}</div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="small text-muted mb-1">Payment Method</div>
                    <div class="fw-600">{{ $deposit->method_label }}</div>
                    @if ($deposit->transaction_reference)
                        <div class="small text-muted">Ref: {{ $deposit->transaction_reference }}</div>
                    @endif
                </div>
            </div>

            <table class="table">
                <thead class="table-light">
                    <tr><th>Description</th><th class="text-end">Amount</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Wallet deposit via {{ $deposit->method_label }}</td>
                        <td class="text-end fw-700">{{ money($deposit->amount) }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th class="fs-5">Total</th>
                        <th class="text-end fs-5">{{ money($deposit->amount) }}</th>
                    </tr>
                </tfoot>
            </table>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <span class="badge bg-soft-{{ $deposit->status_color }} fs-6">{{ ucfirst($deposit->status) }}</span>
                <button class="btn btn-primary" data-print-invoice><i class="fa-solid fa-print me-1"></i> Print</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('[data-print-invoice]').forEach(function (btn) {
    btn.addEventListener('click', function () { window.print(); });
});
</script>
@endpush
