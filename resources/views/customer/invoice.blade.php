@extends('layouts.customer')

@section('title', 'Task Invoice')
@section('page-title', 'Task Invoice')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4 p-md-5" id="invoice">
            <div class="d-flex flex-wrap justify-content-between align-items-start mb-4">
                <div>
                    <h4 class="fw-800 mb-1">{{ setting('site_name', 'SAFA') }}</h4>
                    <div class="text-muted small">Task / Campaign Invoice</div>
                </div>
                <div class="text-end">
                    <div class="fw-700">Invoice #{{ $task->id }}</div>
                    <div class="text-muted small">{{ $task->created_at->format('d M Y') }}</div>
                    <span class="badge bg-soft-{{ $task->statusColor() }} mt-1">{{ ucfirst($task->status) }}</span>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="small text-muted mb-1">Billed To</div>
                    <div class="fw-600">{{ $task->owner->name }}</div>
                    <div class="small text-muted">{{ $task->owner->company ?: $task->owner->email }}</div>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="small text-muted mb-1">Campaign</div>
                    <div class="fw-600">{{ $task->title }}</div>
                    <div class="small text-muted">{{ task_type_label($task->task_type) }} · {{ $task->total_slots }} workers</div>
                </div>
            </div>

            <table class="table">
                <thead class="table-light">
                    <tr><th>Description</th><th>Qty</th><th class="text-end">Rate</th><th class="text-end">Amount</th></tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Worker rewards</td>
                        <td>{{ $task->total_slots }}</td>
                        <td class="text-end">{{ money($task->reward) }}</td>
                        <td class="text-end">{{ money($task->budget) }}</td>
                    </tr>
                    <tr>
                        <td>Service fee ({{ $task->service_fee_percent }}%)</td>
                        <td>—</td>
                        <td class="text-end">—</td>
                        <td class="text-end">{{ money($task->service_fee) }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="fs-5">Total Charged</th>
                        <th class="text-end fs-5">{{ money($task->total_cost) }}</th>
                    </tr>
                    <tr>
                        <td colspan="3">Amount spent to date</td>
                        <td class="text-end">{{ money($task->budget_spent) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3">Remaining budget</td>
                        <td class="text-end fw-600 text-success">{{ money($task->remainingBudget()) }}</td>
                    </tr>
                </tfoot>
            </table>

            <div class="text-end">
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
