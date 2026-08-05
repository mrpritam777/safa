@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

    <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 shadow-xl flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-white flex items-center">
                <i class="fa-solid fa-users-gear text-indigo-400 mr-3"></i> User Account Management
            </h1>
            <p class="text-slate-400 text-xs mt-1">Manage user roles, view balances, and suspend or ban fraudulent accounts.</p>
        </div>
    </div>

    <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-300">
                <thead class="bg-slate-950 text-slate-400 uppercase tracking-wider font-semibold border-b border-slate-800">
                    <tr>
                        <th class="px-6 py-4">ID & Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Deposit Balance</th>
                        <th class="px-6 py-4">Earnings Balance</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse($users as $u)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-6 py-4 font-bold text-white">
                            #{{ $u->id }} - {{ $u->name }}
                        </td>
                        <td class="px-6 py-4 text-slate-400">{{ $u->email }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2.5 py-1 rounded text-[10px] font-bold uppercase bg-slate-800 text-slate-300 border border-slate-700">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-bold text-emerald-400">${{ number_format($u->deposit_balance, 2) }}</td>
                        <td class="px-6 py-4 font-bold text-emerald-400">${{ number_format($u->earnings_balance, 2) }}</td>
                        <td class="px-6 py-4">
                            @if($u->status === 'active')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-950 text-emerald-400 border border-emerald-800 uppercase">Active</span>
                            @elseif($u->status === 'suspended')
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-amber-950 text-amber-400 border border-amber-800 uppercase">Suspended</span>
                            @else
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-rose-950 text-rose-400 border border-rose-800 uppercase">Banned</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if(!$u->isAdmin())
                            <form method="POST" action="{{ route('admin.users.status', $u->id) }}" class="flex items-center space-x-2">
                                @csrf
                                <select name="status" class="bg-slate-950 border border-slate-800 rounded px-2 py-1 text-[11px] text-white">
                                    <option value="active" {{ $u->status === 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="suspended" {{ $u->status === 'suspended' ? 'selected' : '' }}>Suspend</option>
                                    <option value="banned" {{ $u->status === 'banned' ? 'selected' : '' }}>Ban</option>
                                </select>
                                <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-2.5 py-1 rounded text-[11px] transition">
                                    Update
                                </button>
                            </form>
                            @else
                            <span class="text-slate-600 text-[11px]">System Admin</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-slate-500">No users found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-800">
            {{ $users->links() }}
        </div>
    </div>

</div>
@endsection