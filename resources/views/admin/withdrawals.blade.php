@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-white flex items-center">
                <i class="fa-solid fa-hand-holding-dollar text-indigo-400 mr-3"></i> Admin Worker Payout Requests
            </h1>
            <p class="text-slate-400 text-xs mt-1">Send crypto to worker addresses, enter transaction hash, or reject & refund.</p>
        </div>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">Worker</th>
                        <th class="px-6 py-4">Network & Address</th>
                        <th class="px-6 py-4">Amount USD</th>
                        <th class="px-6 py-4">Net Payable</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Payout Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($withdrawals as $w)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-6 py-4 font-bold text-white">
                            {{ $w->user->name ?? 'Worker #'.$w->user_id }}
                            <div class="text-[10px] text-slate-500 font-normal">{{ $w->user->email ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-0.5 rounded bg-indigo-950 text-indigo-300 font-bold border border-indigo-800/50 mr-2">{{ $w->network }}</span>
                            <span class="font-mono text-[11px] text-slate-300 select-all">{{ $w->wallet_address }}</span>
                        </td>
                        <td class="px-6 py-4 font-bold text-white">${{ number_format($w->amount_usd, 2) }}</td>
                        <td class="px-6 py-4 font-extrabold text-emerald-400 text-sm">${{ number_format($w->payable_usd, 2) }}</td>
                        <td class="px-6 py-4">
                            @if($w->status === 'completed')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-950 text-emerald-400 border border-emerald-800 uppercase">Completed</span>
                            @elseif($w->status === 'rejected')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-950 text-rose-400 border border-rose-800 uppercase">Rejected</span>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-950 text-amber-400 border border-amber-800 uppercase">Pending</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-slate-500">{{ $w->created_at->format('M d, H:i') }}</td>
                        <td class="px-6 py-4">
                            @if($w->status === 'pending')
                            <div class="space-y-2">
                                <!-- Approve Payout Form with TxHash -->
                                <form method="POST" action="{{ route('admin.withdrawals.approve', $w->id) }}" class="flex items-center space-x-1">
                                    @csrf
                                    <input type="text" name="tx_hash" placeholder="Enter Payout TxHash..." required class="w-36 bg-slate-950 border border-slate-800 rounded px-2 py-1 text-[10px] text-white">
                                    <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold px-2.5 py-1 rounded text-[10px] transition">
                                        Complete Payout
                                    </button>
                                </form>

                                <!-- Reject Payout Form -->
                                <form method="POST" action="{{ route('admin.withdrawals.reject', $w->id) }}" class="flex items-center space-x-1">
                                    @csrf
                                    <input type="text" name="reason" placeholder="Reject Reason..." required class="w-36 bg-slate-950 border border-slate-800 rounded px-2 py-1 text-[10px] text-white">
                                    <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white font-bold px-2 py-1 rounded text-[10px] transition">
                                        Reject & Refund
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
                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">No withdrawal requests found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-800">
            {{ $withdrawals->links() }}
        </div>
    </div>

</div>
@endsection