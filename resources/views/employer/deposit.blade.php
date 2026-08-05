@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Overview Grid -->
    <div class="grid lg:grid-cols-3 gap-6">

        <!-- Wallet Receiving Addresses Card -->
        <div class="lg:col-span-1 bg-gradient-to-br from-slate-900 via-slate-900 to-indigo-950/60 border border-slate-800 rounded-3xl p-6 shadow-2xl space-y-6">
            <div class="space-y-2">
                <span class="text-xs font-semibold uppercase text-slate-400">Employer Escrow Deposit</span>
                <div class="text-3xl font-extrabold text-emerald-400">${{ number_format($user->deposit_balance, 2) }}</div>
                <p class="text-slate-400 text-xs">Send USDT to any of the verified system receiving wallets below, then paste your Transaction Hash (TxHash).</p>
            </div>

            <div class="space-y-4 text-xs">
                <!-- TRC20 -->
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 space-y-1">
                    <div class="flex items-center justify-between text-indigo-400 font-bold">
                        <span><i class="fa-solid fa-coins mr-1"></i> USDT (TRC20 - TRON)</span>
                    </div>
                    <div class="font-mono text-slate-300 text-[11px] break-all bg-slate-900 p-2 rounded border border-slate-800">
                        TWorkPulseUSDT777DepositAddressTRC20
                    </div>
                </div>

                <!-- BEP20 -->
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 space-y-1">
                    <div class="flex items-center justify-between text-yellow-400 font-bold">
                        <span><i class="fa-brands fa-ethereum mr-1"></i> USDT (BEP20 - BNB Chain)</span>
                    </div>
                    <div class="font-mono text-slate-300 text-[11px] break-all bg-slate-900 p-2 rounded border border-slate-800">
                        0xWorkPulseUSDT999DepositAddressBEP20
                    </div>
                </div>

                <!-- TON -->
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 space-y-1">
                    <div class="flex items-center justify-between text-cyan-400 font-bold">
                        <span><i class="fa-solid fa-gem mr-1"></i> USDT / TON (TON Network)</span>
                    </div>
                    <div class="font-mono text-slate-300 text-[11px] break-all bg-slate-900 p-2 rounded border border-slate-800">
                        EQWorkPulseUSDTTonDepositAddress555
                    </div>
                </div>
            </div>
        </div>

        <!-- Deposit TxHash Form -->
        <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6">
            <h2 class="text-xl font-extrabold text-white flex items-center">
                <i class="fa-solid fa-receipt text-emerald-400 mr-3"></i> Submit Crypto Deposit Claim
            </h2>

            <form method="POST" action="{{ route('employer.deposit.store') }}" class="space-y-4">
                @csrf

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="network" class="block text-xs font-semibold text-slate-300 mb-1">Network Used</label>
                        <select id="network" name="network" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                            <option value="TRC20">TRC20 (TRON Network)</option>
                            <option value="BEP20">BEP20 (BNB Smart Chain)</option>
                            <option value="TON">TON (The Open Network)</option>
                        </select>
                    </div>

                    <div>
                        <label for="amount_usd" class="block text-xs font-semibold text-slate-300 mb-1">Amount Sent ($ USD)</label>
                        <input type="number" step="0.01" min="5.00" id="amount_usd" name="amount_usd" value="{{ old('amount_usd', '50.00') }}" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div>
                    <label for="tx_hash" class="block text-xs font-semibold text-slate-300 mb-1">Blockchain Transaction Hash (TxHash / TxID)</label>
                    <input type="text" id="tx_hash" name="tx_hash" value="{{ old('tx_hash') }}" placeholder="e.g. 0x8f3c7... or 4a12b..." required
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-indigo-500 font-mono">
                    <p class="text-[11px] text-slate-500 mt-1"><i class="fa-solid fa-shield-halved text-indigo-400 mr-1"></i> Each TxHash is verified once on the blockchain to prevent double-claim fraud.</p>
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-emerald-600 hover:from-indigo-500 hover:to-emerald-500 text-white font-bold py-3.5 rounded-xl shadow-glow text-sm transition">
                    Submit Deposit Claim
                </button>
            </form>
        </div>

    </div>

    <!-- Deposit Transaction History -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl space-y-4">
        <h3 class="text-lg font-bold text-white flex items-center">
            <i class="fa-solid fa-clock-rotate-left text-indigo-400 mr-2"></i> Deposit History
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-4 py-3">Network</th>
                        <th class="px-4 py-3">Amount Sent</th>
                        <th class="px-4 py-3">Transaction Hash</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Admin Note</th>
                        <th class="px-4 py-3">Submitted At</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($deposits as $dep)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-4 py-3 font-bold text-white">{{ $dep->network }}</td>
                        <td class="px-4 py-3 font-bold text-emerald-400">${{ number_format($dep->amount_usd, 2) }}</td>
                        <td class="px-4 py-3 font-mono text-[11px] text-indigo-400">{{ Str::limit($dep->tx_hash, 18) }}</td>
                        <td class="px-4 py-3">
                            @if($dep->status === 'approved')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-950 text-emerald-400 border border-emerald-800/60 uppercase">Approved</span>
                            @elseif($dep->status === 'rejected')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-950 text-rose-400 border border-rose-800/60 uppercase">Rejected</span>
                            @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-950 text-amber-400 border border-amber-800/60 uppercase">Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-400">{{ $dep->admin_note ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-500">{{ $dep->created_at->format('M d, H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500">No deposit records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection