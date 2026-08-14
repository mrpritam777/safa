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
                <div class="small text-muted mt-1">USDT ({{ $networks->first()['label'] ?? 'Tether' }})</div>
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
                <div class="alert alert-info mb-0 d-flex align-items-center gap-2 flex-wrap">
                    <i class="fa-solid fa-circle-info"></i>
                    <span>Minimum withdrawal: <strong>{{ setting('withdraw_min', 10) }} USDT</strong></span>
                    <span>&middot;</span>
                    <span>Withdrawal charge: <strong>{{ setting('withdraw_charge', 2) }}%</strong></span>
                    <span>&middot;</span>
                    <span>KYC is required to withdraw.</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Saved addresses promo --}}
<div class="card p-3 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fa-solid fa-book text-gradient"></i>
            <div>
                <div class="fw-700 small">Saved USDT Withdrawal Addresses</div>
                <div class="small text-muted">{{ $savedAddresses->count() }} saved &middot; save once, withdraw easily</div>
            </div>
        </div>
        <a href="{{ route('user.wallet.addresses') }}" class="btn btn-soft btn-sm px-4">Manage Addresses</a>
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
                    <thead><tr><th>ID</th><th>Network</th><th>Date</th><th class="text-end">Amount</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($deposits as $d)
                            <tr>
                                <td class="small text-muted">{{ $d->deposit_id }}</td>
                                <td><span class="badge bg-soft-{{ $d->network_color }}">{{ $d->method_label }}</span></td>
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
                    <thead><tr><th>ID</th><th>Network</th><th>Date</th><th class="text-end">Net</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($withdrawals as $w)
                            <tr>
                                <td class="small text-muted">{{ $w->withdrawal_id }}</td>
                                <td><span class="badge bg-soft-{{ $w->network_color }}">{{ $w->method_label }}</span></td>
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
                <h5 class="modal-title fw-800"><i class="fa-solid fa-circle-plus text-gradient me-1"></i> Deposit USDT</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('user.deposit') }}" enctype="multipart/form-data">
                    @csrf
                    <label class="form-label">Select Network</label>
                    <div class="row g-2 mb-3" data-network-group>
                        @foreach ($networks as $n)
                            <div class="col-6 col-md-4">
                                <div class="method-card" data-network-card="{{ $n['key'] }}">
                                    <i class="{{ $n['icon'] }}"></i>
                                    <div class="small fw-600 mt-1">{{ $n['label'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <input type="hidden" name="network" value="{{ $networks->first()['key'] }}">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Amount (USDT)</label>
                            <div class="input-group">
                                <span class="input-group-text">₮</span>
                                <input type="number" class="form-control" name="amount" min="{{ setting('deposit_min', 5) }}" step="0.01" value="{{ old('amount') }}" placeholder="Min {{ setting('deposit_min', 5) }}" required>
                            </div>
                            <div class="form-text">Min deposit: {{ setting('deposit_min', 5) }} USDT</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Transaction ID (TXID)</label>
                            <input type="text" class="form-control" name="transaction_reference" placeholder="Paste your TX hash">
                            <div class="form-text">The blockchain hash of your transfer.</div>
                        </div>
                    </div>

                    <div class="mt-3 mb-3" data-network-info>
                        <div class="alert alert-info mb-0">
                            <div class="fw-700 mb-1">Send {{ $networks->first()['label'] }} to this address</div>
                            <code class="fs-6 d-block overflow-hidden text-truncate" data-receiving-address>{{ $networks->first()['address'] ?? 'Not configured' }}</code>
                            @if ($networks->first()['address'])
                                <button class="btn btn-soft btn-sm d-block mt-2" type="button" data-copy="{{ $networks->first()['address'] }}"><i class="fa-solid fa-copy me-1"></i>Copy Address</button>
                            @else
                                <div class="small text-danger mt-1">No receiving address configured yet.</div>
                            @endif
                        </div>
                    </div>

                    <div class="upload-zone" data-upload-zone="Upload transfer screenshot / proof">
                        <input type="file" name="screenshot" accept="image/*" class="d-none" required>
                        <i class="fa-solid fa-cloud-arrow-up fs-3 text-gradient mb-2 d-block"></i>
                        <div class="small text-muted" data-file-name>Upload transfer screenshot / proof</div>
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
                <h5 class="modal-title fw-800"><i class="fa-solid fa-arrow-up-from-bracket text-gradient me-1"></i> Withdraw USDT</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @if ($user->kyc_status !== 'approved')
                    <div class="alert alert-warning d-flex align-items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        Complete <a href="{{ route('user.kyc') }}" class="fw-700">KYC verification</a> to enable withdrawals.
                    </div>
                @endif
                <form method="POST" action="{{ route('user.withdraw') }}" id="withdrawForm">
                    @csrf
                    <label class="form-label">Select Network</label>
                    <div class="row g-2 mb-3" data-network-group-wd>
                        @foreach ($networks as $n)
                            <div class="col-6 col-md-4">
                                <div class="method-card" data-network-card-wd="{{ $n['key'] }}">
                                    <i class="{{ $n['icon'] }}"></i>
                                    <div class="small fw-600 mt-1">{{ $n['label'] }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <input type="hidden" name="network" value="{{ $networks->first()['key'] }}">

                    <div class="mb-3">
                        <label class="form-label">Amount (USDT)</label>
                        <div class="input-group">
                            <span class="input-group-text">₮</span>
                            <input type="number" class="form-control" name="amount" min="{{ setting('withdraw_min', 10) }}" step="0.01" max="{{ $user->availableBalance() }}" placeholder="Min {{ setting('withdraw_min', 10) }}" required>
                        </div>
                        <div class="form-text">Available: <strong>{{ money($user->availableBalance()) }}</strong> &middot; Charge: {{ setting('withdraw_charge', 2) }}%</div>
                    </div>

                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <label class="form-label mb-0">Withdrawal Wallet Address</label>
                        <a href="{{ route('user.wallet.addresses') }}" class="small fw-600">Manage saved addresses</a>
                    </div>
                    @if ($savedAddresses->count())
                        <input type="text" class="form-control mb-2" id="wdAddress" name="wallet_address" placeholder="Paste wallet address or pick below" value="{{ old('wallet_address') }}" list="savedAddressesList" required>
                        <datalist id="savedAddressesList">
                            @foreach ($savedAddresses as $sa)
                                <option value="{{ $sa->wallet_address }}">{{ $sa->label }} ({{ $sa->network_label }})</option>
                            @endforeach
                        </datalist>
                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach ($savedAddresses as $sa)
                                <button type="button" class="btn btn-soft btn-sm" data-fill-address="{{ $sa->wallet_address }}">{{ $sa->label }} &middot; {{ $sa->network_label }}</button>
                            @endforeach
                        </div>
                    @else
                        <input type="text" class="form-control mb-3" name="wallet_address" placeholder="Paste your USDT wallet address" value="{{ old('wallet_address') }}" required>
                    @endif

                    <div class="alert alert-warning d-flex align-items-center gap-2">
                        <i class="fa-solid fa-shield-halved"></i>
                        A one-time password (OTP) is required to authorize this withdrawal. It will be sent to {{ $user->email }}.
                    </div>

                    <div class="row g-2">
                        <div class="col-8">
                            <label class="form-label">OTP Code</label>
                            <input type="text" class="form-control" name="otp" maxlength="6" placeholder="6-digit code" inputmode="numeric" required>
                        </div>
                        <div class="col-4 d-flex align-items-end">
                            <button type="button" class="btn btn-soft w-100" id="sendWdOtp" data-email="{{ $user->email }}"><i class="fa-solid fa-paper-plane me-1"></i> Send OTP</button>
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

{{-- Withdraw OTP form --}}
<form method="POST" action="{{ route('user.withdraw.otp') }}" id="wdOtpForm" class="d-none">
    @csrf
    <input type="hidden" name="identifier" id="wdOtpIdentifier">
</form>
@endsection

@push('scripts')
<script>
// Deposit network selector + receiving address
const networks = @json($networks->map(fn($n) => ['key' => $n['key'], 'label' => $n['label'], 'address' => $n['address']]));
document.querySelectorAll("[data-network-card]").forEach(card => {
    card.addEventListener("click", () => {
        const key = card.dataset.networkCard;
        document.querySelectorAll("[data-network-card]").forEach(c => c.classList.toggle("active", c === card));
        document.querySelector("input[name='network']").value = key;
        const n = networks.find(n => n.key === key);
        const info = document.querySelector("[data-network-info]");
        const addr = info.querySelector("[data-receiving-address]");
        const copy = info.querySelector("[data-copy]");
        addr.textContent = n.address || "Not configured";
        if (n.address) {
            copy.style.display = 'inline-block';
            copy.dataset.copy = n.address;
        } else {
            copy.style.display = 'none';
        }
        info.querySelector("form-text")?.remove();
    });
});

// Withdraw network selection
document.querySelectorAll("[data-network-card-wd]").forEach(card => {
    card.addEventListener("click", () => {
        const key = card.dataset.networkCardWd;
        document.querySelectorAll("[data-network-card-wd]").forEach(c => c.classList.toggle("active", c === card));
        document.querySelectorAll("[name=network]")[1].value = key;
    });
});

// Fill saved addresses
document.querySelectorAll("[data-fill-address]").forEach(btn => {
    btn.addEventListener("click", () => {
        const target = document.getElementById("wdAddress") || document.querySelector("[name=wallet_address]");
        if (target) target.value = btn.dataset.fillAddress;
    });
});

// Send withdrawal OTP via AJAX
document.getElementById("sendWdOtp").addEventListener("click", (e) => {
    e.preventDefault();
    const btn = e.currentTarget;
    const email = btn.dataset.email;
    btn.disabled = true;
    const original = btn.innerHTML;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Sending...';
    const form = document.getElementById("wdOtpForm");
    document.getElementById("wdOtpIdentifier").value = email;
    const fd = new FormData(form);
    fetch(form.action, { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': form.querySelector('input[name=_token]').value }, credentials: 'same-origin' })
        .then(r => r.text())
        .then(() => location.reload())
        .catch(() => { btn.disabled = false; btn.innerHTML = original; });
});

// Upload zone
document.querySelectorAll("[data-input"]).forEach(zone => {
    const fileInput = zone.querySelector("input[type=file]");
    const nameEl = zone.querySelector("[data-file-name]");
    zone.addEventListener("click", () => fileInput.click());
    fileInput.addEventListener("change", () => {
        nameEl.textContent = fileInput.files[0] ? fileInput.files[0].name : nameEl.dataset.original || "Upload transfer screenshot / proof";
    });
});
</script>
@endpush