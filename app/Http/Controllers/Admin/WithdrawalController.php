<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Withdrawal;
use App\Services\WalletService;
use Illuminate\Http\Request;

class WithdrawalController extends Controller
{
    public function index(Request $request)
    {
        $query = Withdrawal::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $withdrawals = $query->latest()->paginate(15)->withQueryString();
        return view('admin.withdrawals.index', compact('withdrawals'));
    }

    public function approve(Request $request, Withdrawal $withdrawal)
    {
        try {
            app(WalletService::class)->approveWithdrawal($withdrawal, $request->note);
            return back()->with('success', 'Withdrawal approved.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, Withdrawal $withdrawal)
    {
        $request->validate(['note' => ['required', 'string', 'max:1000']]);
        try {
            app(WalletService::class)->rejectWithdrawal($withdrawal, $request->note);
            return back()->with('success', 'Withdrawal rejected and funds refunded.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
