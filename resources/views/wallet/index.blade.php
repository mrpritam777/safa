@extends('layouts.user')

@section('title', 'Wallet')
@section('page-title', 'Wallet & Payments')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-lg-5">
        <div class="balance-card h-100">
            <div class="position-relative">
                <div class="label mb-1"><i class="fa-solid fa-wallet me-1"></i> Available Balance</div>
                <div class="amount">{{ money($user->availableBalance()) }}</div>
                <div class="row g-2 mt-3 small">
                    <div class="col-6"><span class="label">Main Balance</span><div class="fw-700">{{ money($user->balance) }}</div></div>
                    <div class="col-6"><span class="label">Bonus</span><div class="fw-700">{{ money($user->bonus_balance) }}</div></div>
                    <div class="col-6"><span class="label">Referral</span><div class="fw-700">{{ money($user->referral_balance) }}</div></div>
                    <div class="col-6"><span class="label">Pending</span><div class="fw-700">{{ money($user->pending_balance) }}</div></div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-light btn-sm px-4" data-bs-toggle="modal" data-bs-target="#depositModal"><i class="fa-solid fa-circle-plus me-1"></i> Deposit</button>
                    <button class="btn btn-outline-light btn-sm px-4" data-bs-toggle="modal" data-bs-target="#withdrawModal"><i class="fa-solid fa-arrow-up-from-bracket me-1"></i> Withdraw</button>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="row g-3">
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon green"><i class="fa-solid fa-arrow-down-to-bracket"></i></span>
                        <div>
                            <div class="fw-800 fs-5">{{ money($user->total_deposited) }}</div>
                            <div class="small text-muted">Total Deposits</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon cyan"><i class="fa-solid fa-arrow-up-from-bracket"></i></span>
                        <div>
                            <div class="fw-800 fs-5">{{ money($user->total_withdrawn) }}</div>
                            <div class="small text-muted">Total Withdrawn</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card stat-card p-3 h-100">
                    <div class="d-flex align-items-center gap-3">
                        <span class="stat-icon violet"><i class="fa-solid fa-sack-dollar"></i></span>
                        <div>
                            <div class="fw-800 fs-5">{{ money($user->total_earned) }}</div>
                            <div class="small text-muted">Total Earned</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12">
                <div class="alert alert-info mb-0 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-circle-info"></i>
                    Minimum withdrawal: <strong>{{ money(setting('withdraw_min', 10)) }}</strong>
                    &nbsp;·&nbsp; Withdrawal charge: <strong>{{ setting('withdraw_charge', 2) }}%</strong>
                    &nbsp;·&nbsp; KYC is required to withdraw.
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Transactions --}}
<div class="card p-3 p-md-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-700 mb-0"><i class="fa-solid fa-right-left text-gradient me-1"></i> Transaction History</h6>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Description</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th class="text-end">Amount</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $txn)
                    <tr>
                        <td><span class="badge bg-soft-{{ $txn->direction === 'credit' ? 'success' : 'danger' }}"><i class="fa-solid {{ $txn->direction === 'credit' ? 'fa-arrow-down' : 'fa-arrow-up' }} me-1"></i>{{ $txn->type_label }}</span></td>
                        <td class="small text-muted">{{ \Illuminate\Support\Str::limit($txn->description ?? '-', 44) }}</td>
                        <td class="small">{{ $txn->created_at->format('d M Y, h:i A') }}</td>
                        <td><span class="badge bg-soft-{{ $txn->status_color }}">{{ ucfirst($txn->status) }}</span></td>
                        <td class="text-end fw-700 {{ $txn->direction === 'credit' ? 'text-success' : 'text-danger' }}">{{ $txn->direction === 'credit' ? '+' : '-' }}{{ money($txn->amount) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">No transactions yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div>{{ $transactions->links() }}</div>
</div>

{{-- Deposits & Withdrawals --}}
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card p-3 p-md-4 h-100">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-arrow-down-to-bracket text-gradient me-1"></i> Recent Deposits</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>ID</th><th>Method</th><th>Date</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($deposits as $d)
                            <tr>
                                <td class="small text-muted">{{ $d->deposit_id }}</td>
                                <td class="small fw-600">{{ $d->method_label }}</td>
                                <td class="small">{{ $d->created_at->format('d M') }}</td>
                                <td class="text-end fw-700">{{ money($d->amount) }}</td>
                                <td><span class="badge bg-soft-{{ $d->status_color }}">{{ ucfirst($d->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No deposits yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card p-3 p-md-4 h-100">
            <h6 class="fw-700 mb-3"><i class="fa-solid fa-arrow-up-from-bracket text-gradient me-1"></i> Recent Withdrawals</h6>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>ID</th><th>Method</th><th>Date</th><th class="text-end">Net</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($withdrawals as $w)
                            <tr>
                                <td class="small text-muted">{{ $w->withdrawal_id }}</td>
                                <td class="small fw-600">{{ $w->method_label }}</td>
                                <td class="small">{{ $w->created_at->format('d M') }}</td>
                                <td class="text-end fw-700">{{ money($w->net_amount) }}</td>
                                <td><span class="badge bg-soft-{{ $w->status_color }}">{{ ucfirst($w->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No withdrawals yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Deposit Modal --}}
<div class="modal fade" id="depositModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content p-2 p-md-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-800"><i class="fa-solid fa-circle-plus text-gradient me-1"></i> Deposit Funds</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('user.deposit') }}" enctype="multipart/form-data">
                    @csrf
                    <label class="form-label">Select Payment Method</label>
                    <div class="row g-2 mb-3" data-method-group="deposit">
                        @foreach ($depositMethods as $m)
                            <div class="col-6 col-md-4">
                                <div class="method-card" data-method-card="{{ $m['key'] }}" data-method-group="deposit">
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
                                <input type="number" class="form-control" name="amount" min="{{ setting('deposit_min', 5) }}" step="0.01" value="{{ old('amount') }}" placeholder="Min {{ setting('deposit_min', 5) }}" required>
                            </div>
                            <div class="form-text">Min deposit: {{ money(setting('deposit_min', 5)) }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Transaction Reference</label>
                            <input type="text" class="form-control" name="transaction_reference" placeholder="UTRN / Ref no.">
                        </div>
                    </div>

                    @if ($upiQr || $upiId)
                        <div class="alert alert-info mt-3 mb-3">
                            <div class="d-flex align-items-center gap-3">
                                @if ($upiQr)
                                    <img src="{{ asset('storage/' . $upiQr) }}" alt="UPI QR" style="width: 110px; border-radius: 12px;">
                                @endif
                                <div>
                                    <div class="fw-700 mb-1">Pay to this UPI ID</div>
                                    <code class="fs-6">{{ $upiId }}</code>
                                    @if ($upiId)
                                        <button class="btn btn-soft btn-sm d-block mt-2" type="button" data-copy="{{ $upiId }}"><i class="fa-solid fa-copy me-1"></i>Copy</button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif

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
    </div>
</div>

{{-- Withdraw Modal --}}
<div class="modal fade" id="withdrawModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content p-2 p-md-3">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-800"><i class="fa-solid fa-arrow-up-from-bracket text-gradient me-1"></i> Withdraw Funds</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @if ($user->kyc_status !== 'approved')
                    <div class="alert alert-warning d-flex align-items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        Complete <a href="{{ route('user.kyc') }}" class="fw-700">KYC verification</a> to enable withdrawals.
                    </div>
                @endif
                <form method="POST" action="{{ route('user.withdraw') }}">
                    @csrf
                    <label class="form-label">Select Withdrawal Method</label>
                    <div class="row g-2 mb-3" data-method-group="withdraw">
                        @foreach ($withdrawMethods as $m)
                            <div class="col-4 col-md-3">
                                <div class="method-card" data-method-card="{{ $m['key'] }}" data-method-group="withdraw">
                                    <i class="{{ $m['icon'] }}"></i>
                                    <div class="small fw-600 mt-1">{{ $m['name'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <input type="hidden" name="method" value="upi">

                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <div class="input-group">
                            <span class="input-group-text">{{ setting('currency_symbol', '$') }}</span>
                            <input type="number" class="form-control" name="amount" min="{{ setting('withdraw_min', 10) }}" step="0.01" max="{{ $user->availableBalance() }}" placeholder="Min {{ setting('withdraw_min', 10) }}" required>
                        </div>
                        <div class="form-text">Available: <strong>{{ money($user->availableBalance()) }}</strong> · Charge: {{ setting('withdraw_charge', 2) }}%</div>
                    </div>

                    {{-- UPI --}}
                    <div class="method-fields" data-fields="upi">
                        <label class="form-label">UPI ID</label>
                        <input type="text" class="form-control" name="account_details[upi_id]" placeholder="yourname@upi">
                    </div>
                    {{-- Paytm / PhonePe --}}
                    <div class="method-fields d-none" data-fields="paytm">
                        <label class="form-label">Paytm Mobile Number</label>
                        <input type="text" class="form-control" name="account_details[mobile]" placeholder="+91 9876543210">
                    </div>
                    <div class="method-fields d-none" data-fields="phonepe">
                        <label class="form-label">PhonePe Mobile Number</label>
                        <input type="text" class="form-control" name="account_details[mobile]" placeholder="+91 9876543210">
                    </div>
                    {{-- GPay --}}
                    <div class="method-fields d-none" data-fields="gpay">
                        <label class="form-label">Google Pay UPI ID</label>
                        <input type="text" class="form-control" name="account_details[upi_id]" placeholder="yourname@okhdfcbank">
                    </div>
                    {{-- Bank --}}
                    <div class="method-fields d-none" data-fields="bank">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Account Holder</label><input type="text" class="form-control" name="account_details[account_name]"></div>
                            <div class="col-md-6"><label class="form-label">Account Number</label><input type="text" class="form-control" name="account_details[account_no]"></div>
                            <div class="col-md-6"><label class="form-label">IFSC Code</label><input type="text" class="form-control" name="account_details[ifsc]"></div>
                            <div class="col-md-6"><label class="form-label">Bank Name</label><input type="text" class="form-control" name="account_details[bank_name]"></div>
                        </div>
                    </div>
                    {{-- PayPal --}}
                    <div class="method-fields d-none" data-fields="paypal">
                        <label class="form-label">PayPal Email</label>
                        <input type="email" class="form-control" name="account_details[email]" placeholder="you@paypal.com">
                    </div>
                    {{-- Binance --}}
                    <div class="method-fields d-none" data-fields="binance">
                        <label class="form-label">Binance Pay UID</label>
                        <input type="text" class="form-control" name="account_details[uid]" placeholder="Your Binance UID">
                    </div>
                    {{-- USDT --}}
                    <div class="method-fields d-none" data-fields="usdt">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Network</label>
                                <select class="form-select" name="account_details[network]">
                                    <option value="TRC20">TRC20 (TRON)</option>
                                    <option value="BEP20">BEP20 (BSC)</option>
                                    <option value="ERC20">ERC20 (Ethereum)</option>
                                </select>
                            </div>
                            <div class="col-md-6"><label class="form-label">Wallet Address</label><input type="text" class="form-control" name="account_details[wallet_address]" placeholder="Wallet address"></div>
                        </div>
                    </div>

                    <button class="btn btn-primary w-100 py-3 mt-3" {{ $user->kyc_status !== 'approved' ? 'disabled' : '' }}>
                        <i class="fa-solid fa-arrow-up-from-bracket me-1"></i> Request Withdrawal
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll("[data-method-card][data-method-group='withdraw']").forEach(card => {
    card.addEventListener("click", () => {
        const key = card.dataset.methodCard;
        document.querySelectorAll(".method-fields").forEach(f => f.classList.add("d-none"));
        document.querySelectorAll(".method-fields").forEach(f => {
            f.querySelectorAll("[name^='account_details']").forEach(i => i.removeAttribute("required"));
        });
        const fields = document.querySelector(`.method-fields[data-fields="${key}"]`);
        if (fields) {
            fields.classList.remove("d-none");
            fields.querySelectorAll("[name^='account_details']").forEach(i => i.setAttribute("required", "required"));
        }
    });
});
</script>
@endpush
