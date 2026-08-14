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

    public function process(Request $request, Withdrawal $withdrawal)
    {
        try {
            app(WalletService::class)->processWithdrawal($withdrawal, $request->note);
            return back()->with('success', 'Withdrawal marked as processing.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function complete(Request $request, Withdrawal $withdrawal)
    {
        $request->validate(['tx_hash' => ['required', 'string', 'max:128']]);
        try {
            app(WalletService::class)->completeWithdrawal($withdrawal, $request->tx_hash, $request->note);
            return back()->with('success', 'Withdrawal marked as completed with transaction hash.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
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
