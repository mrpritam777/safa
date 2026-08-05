@extends('layouts.customer')

@section('title', 'Wallet')
@section('page-title', 'Wallet')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-800 mb-1">Your Wallet</h4>
        <p class="text-muted mb-0">Deposit funds to create and run advertising campaigns.</p>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="balance-card h-100">
            <div class="position-relative">
                <div class="label mb-1"><i class="fa-solid fa-wallet me-1"></i> Wallet Balance</div>
                <div class="amount"><span data-count="{{ $user->availableBalance() }}" data-prefix="{{ setting('currency_symbol', '$') }}" data-decimals="2">0</span></div>
                <div class="d-flex flex-wrap gap-3 mt-3 small">
                    <span><i class="fa-solid fa-sack-dollar me-1"></i>Spent on ads: <strong>{{ money($spending) }}</strong></span>
                    <span><i class="fa-solid fa-rotate-left me-1"></i>Refunded: <strong>{{ money($refunds) }}</strong></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="row g-3">
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon violet"><i class="fa-solid fa-arrow-down"></i></span>
                        <div><div class="fw-800 fs-5">{{ money($user->total_deposited) }}</div><div class="small text-muted">Total Deposited</div></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon cyan"><i class="fa-solid fa-hourglass-half"></i></span>
                        <div><div class="fw-800 fs-5" data-count="{{ $deposits->where('status', 'pending')->count() }}">0</div><div class="small text-muted">Pending Deposits</div></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon gold"><i class="fa-solid fa-circle-check"></i></span>
                        <div><div class="fw-800 fs-5" data-count="{{ $deposits->where('status', 'approved')->count() }}">0</div><div class="small text-muted">Approved Deposits</div></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-circle-plus text-gradient me-1"></i> Deposit Funds</h6>
            <form method="POST" action="{{ route('customer.deposit') }}" enctype="multipart/form-data">
                @csrf
                <label class="form-label">Select Payment Method</label>
                <div class="row g-2 mb-3">
                    @foreach ($depositMethods as $m)
                        <div class="col-4 col-md-3">
                            <div class="method-card" data-method-card="{{ $m['key'] }}">
                                <i class="{{ $m['icon'] }}"></i>
                                <div class="small fw-600 mt-1">{{ $m['name'] }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <input type="hidden" name="method" value="upi">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">{{ setting('currency_symbol', '$') }}</span>
                            <input type="number" class="form-control" name="amount" min="{{ setting('deposit_min', 5) }}" step="0.01" value="{{ old('amount') }}" required>
                        </div>
                        <div class="form-text">Min: {{ money(setting('deposit_min', 5)) }}</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Transaction Reference</label>
                        <input type="text" class="form-control" name="transaction_reference" placeholder="UTRN / Ref no.">
                    </div>
                </div>

                <div class="upload-zone mt-3" data-upload-zone="Upload payment screenshot">
                    <input type="file" name="screenshot" accept="image/*" class="d-none" required>
                    <i class="fa-solid fa-cloud-arrow-up fs-3 text-gradient mb-2 d-block"></i>
                    <div class="small text-muted" data-file-name>Upload payment screenshot</div>
                </div>

                <div class="mt-3">
                    <label class="form-label">Coupon Code <span class="text-muted">(optional)</span></label>
                    <input type="text" class="form-control" name="coupon_code" placeholder="Enter coupon">
                </div>

                <button class="btn btn-primary w-100 py-3 mt-3"><i class="fa-solid fa-check me-1"></i> Submit Deposit</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card p-4 mb-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-clock-rotate-left text-gradient me-1"></i> Recent Deposits</h6>
            @if ($deposits->isEmpty())
                <div class="text-center text-muted py-4">No deposits yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>ID</th><th>Method</th><th>Amount</th><th>Status</th><th class="text-end">Invoice</th></tr></thead>
                        <tbody>
                            @foreach ($deposits as $deposit)
                                <tr>
                                    <td class="small text-muted">{{ $deposit->deposit_id }}</td>
                                    <td>{{ $deposit->method_label }}</td>
                                    <td class="fw-600">{{ money($deposit->amount) }}</td>
                                    <td><span class="badge bg-soft-{{ $deposit->status_color }}">{{ ucfirst($deposit->status) }}</span></td>
                                    <td class="text-end">
                                        <a href="{{ route('customer.deposit.invoice', $deposit) }}" class="btn btn-soft btn-sm"><i class="fa-solid fa-file-invoice me-1"></i> View</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="card p-4">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-arrow-right-arrow-left text-gradient me-1"></i> Transactions</h6>
            @if ($transactions->isEmpty())
                <div class="text-center text-muted py-4">No transactions yet.</div>
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Type</th><th>Description</th><th>Amount</th><th>Date</th></tr></thead>
                        <tbody>
                            @foreach ($transactions as $txn)
                                <tr>
                                    <td>{{ $txn->type_label }}</td>
                                    <td class="small text-muted">{{ \Illuminate\Support\Str::limit($txn->description, 50) }}</td>
                                    <td class="fw-700 {{ $txn->direction === 'credit' ? 'text-success' : 'text-danger' }}">
                                        {{ $txn->direction === 'credit' ? '+' : '-' }}{{ money($txn->amount) }}
                                    </td>
                                    <td class="small text-muted">{{ $txn->created_at->format('d M Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-3">{{ $transactions->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll("[data-method-card]").forEach((card) => {
    card.addEventListener("click", () => {
        const name = card.dataset.methodCard;
        document.querySelectorAll("[data-method-card]").forEach((c) => c.classList.remove("selected"));
        card.classList.add("selected");
        document.querySelector('input[name="method"]').value = name;
    });
});
</script>
@endpush
