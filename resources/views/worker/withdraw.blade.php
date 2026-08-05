@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <!-- Earnings Overview & Payout Request Grid -->
    <div class="grid lg:grid-cols-3 gap-6">

        <!-- Balance Card -->
        <div class="lg:col-span-1 bg-gradient-to-br from-slate-900 via-slate-900 to-emerald-950/60 border border-slate-800 rounded-3xl p-6 shadow-2xl flex flex-col justify-between space-y-6">
            <div class="space-y-3">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase text-slate-400">Worker Wallet Balance</span>
                    <i class="fa-solid fa-wallet text-emerald-400 text-xl"></i>
                </div>
                <div class="text-4xl font-extrabold text-white">${{ number_format($user->earnings_balance, 2) }}</div>
                <p class="text-slate-400 text-xs">Available for instant crypto withdrawal. Minimum withdrawal threshold is $5.00 USDT.</p>
            </div>

            <div class="bg-slate-950/80 border border-slate-800/80 rounded-2xl p-4 text-xs space-y-2 text-slate-300">
                <div class="flex justify-between">
                    <span class="text-slate-400">Network Fee:</span>
                    <span class="font-bold text-slate-200">$1.00 USDT</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-400">Processing Time:</span>
                    <span class="font-bold text-emerald-400">Within 1-12 Hours</span>
                </div>
            </div>
        </div>

        <!-- Withdrawal Form -->
        <div class="lg:col-span-2 bg-slate-900 border border-slate-800 rounded-3xl p-6 sm:p-8 shadow-2xl space-y-6">
            <h2 class="text-xl font-extrabold text-white flex items-center">
                <i class="fa-solid fa-paper-plane text-emerald-400 mr-3"></i> Request Crypto Withdrawal
            </h2>

            <form method="POST" action="{{ route('worker.withdraw.request') }}" class="space-y-4">
                @csrf

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <label for="network" class="block text-xs font-semibold text-slate-300 mb-1">Select Network</label>
                        <select id="network" name="network" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500">
                            <option value="TRC20">USDT (TRC20 - TRON)</option>
                            <option value="BEP20">USDT (BEP20 - BNB Chain)</option>
                            <option value="TON">USDT / TON (TON Network)</option>
                        </select>
                    </div>

                    <div>
                        <label for="amount_usd" class="block text-xs font-semibold text-slate-300 mb-1">Amount ($ USD)</label>
                        <input type="number" step="0.01" min="5.00" max="{{ $user->earnings_balance }}" id="amount_usd" name="amount_usd" value="{{ old('amount_usd', '5.00') }}" required
                            class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500">
                    </div>
                </div>

                <div>
                    <label for="wallet_address" class="block text-xs font-semibold text-slate-300 mb-1">Destination Crypto Wallet Address</label>
                    <input type="text" id="wallet_address" name="wallet_address" placeholder="Paste your USDT wallet address here..." required
                        class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-emerald-500 font-mono">
                </div>

                <button type="submit" class="w-full bg-gradient-to-r from-emerald-600 to-indigo-600 hover:from-emerald-500 hover:to-indigo-500 text-white font-bold py-3.5 rounded-xl shadow-emeraldGlow text-sm transition">
                    Submit Withdrawal Request
                </button>
            </form>
        </div>

    </div>

    <!-- Withdrawal History -->
    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl space-y-4">
        <h3 class="text-lg font-bold text-white flex items-center">
            <i class="fa-solid fa-list text-indigo-400 mr-2"></i> Payout Requests
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-4 py-3">Network</th>
                        <th class="px-4 py-3">Destination Address</th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Payable</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">TxHash</th>
                        <th class="px-4 py-3">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($withdrawals as $w)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-4 py-3 font-bold text-white">{{ $w->network }}</td>
                        <td class="px-4 py-3 font-mono text-[11px] text-slate-400">{{ Str::limit($w->wallet_address, 18) }}</td>
                        <td class="px-4 py-3 font-bold text-white">${{ number_format($w->amount_usd, 2) }}</td>
                        <td class="px-4 py-3 text-slate-500">${{ number_format($w->network_fee, 2) }}</td>
                        <td class="px-4 py-3 font-bold text-emerald-400">${{ number_format($w->payable_usd, 2) }}</td>
                        <td class="px-4 py-3">
                            @if($w->status === 'completed')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-950 text-emerald-400 border border-emerald-800/60 uppercase">Completed</span>
                            @elseif($w->status === 'rejected')
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-rose-950 text-rose-400 border border-rose-800/60 uppercase">Rejected</span>
                            @else
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-950 text-amber-400 border border-amber-800/60 uppercase">Pending</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-mono text-[11px]">
                            @if($w->tx_hash)
                            <span class="text-indigo-400">{{ Str::limit($w->tx_hash, 12) }}</span>
                            @else
                            <span class="text-slate-600">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $w->created_at->format('M d, H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-slate-500">No withdrawal records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection