@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-white flex items-center">
                <i class="fa-solid fa-coins text-emerald-400 mr-3"></i> Admin Crypto Deposits Verification
            </h1>
            <p class="text-slate-400 text-xs mt-1">Verify TxHash on blockchain explorers and credit Employer deposit balances.</p>
        </div>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">User</th>
                        <th class="px-6 py-4">Network</th>
                        <th class="px-6 py-4">Amount Claimed</th>
                        <th class="px-6 py-4">TxHash Link</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Verification Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($deposits as $dep)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-6 py-4 font-bold text-white">
                            {{ $dep->user->name ?? 'User #'.$dep->user_id }}
                            <div class="text-[10px] text-slate-500 font-normal">{{ $dep->user->email ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4 font-bold text-white">{{ $dep->network }}</td>
                        <td class="px-6 py-4 font-extrabold text-emerald-400 text-sm">${{ number_format($dep->amount_usd, 2) }}</td>
                        <td class="px-6 py-4 font-mono">
                            @php
                            $explorerUrl = match($dep->network) {
                            'TRC20' => "https://tronscan.org/#/transaction/{$dep->tx_hash}",
                            'BEP20' => "https://bscscan.com/tx/{$dep->tx_hash}",
                            'TON' => "https://tonscan.org/tx/{$dep->tx_hash}",
                            default => "#",
                            };
                            @endphp
                            <a href="{{ $explorerUrl }}" target="_blank" class="text-indigo-400 hover:underline bg-slate-950 px-2.5 py-1 rounded border border-slate-800 font-bold inline-flex items-center">
                                {{ Str::limit($dep->tx_hash, 16) }} <i class="fa-solid fa-arrow-up-right-from-square ml-1.5 text-[10px]"></i>
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            @if($dep->status === 'approved')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-950 text-emerald-400 border border-emerald-800 uppercase">Approved</span>
                            @elseif($dep->status === 'rejected')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-950 text-rose-400 border border-rose-800 uppercase">Rejected</span>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-950 text-amber-400 border border-amber-800 uppercase">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-500">{{ $dep->created_at->format('M d, H:i') }}</td>
                        <td class="px-6 py-4">
                            @if($dep->status === 'pending')
                            <div class="flex items-center space-x-2">
                                <form method="POST" action="{{ route('admin.deposits.approve', $dep->id) }}">
                                    @csrf
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-3 py-1.5 rounded-lg text-[11px] transition shadow-emeraldGlow">
                                        Approve Deposit
                                    </button>
                                </form>

                                <form method="POST" action="{{ route('admin.deposits.reject', $dep->id) }}" class="flex items-center space-x-1">
                                    @csrf
                                    <input type="text" name="admin_note" placeholder="Reason..." required class="w-24 bg-slate-950 border border-slate-800 rounded px-2 py-1 text-[10px] text-white">
                                    <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white font-bold px-2.5 py-1.5 rounded-lg text-[11px] transition">
                                        Reject
                                    </button>
                                </form>
                            </div>
                            @else
                            <span class="text-slate-500 text-[11px]">Processed</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">No deposit records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-800">
            {{ $deposits->links() }}
        </div>
    </div>

</div>
@endsection