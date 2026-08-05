<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Services\WalletService;
use Illuminate\Http\Request;

class DepositController extends Controller
{
    public function index(Request $request)
    {
        $query = Deposit::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $deposits = $query->latest()->paginate(15)->withQueryString();
        return view('admin.deposits.index', compact('deposits'));
    }

    public function approve(Request $request, Deposit $deposit)
    {
        try {
            app(WalletService::class)->approveDeposit($deposit, $request->note);
            return back()->with('success', 'Deposit approved and user credited.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, Deposit $deposit)
    {
        $request->validate(['note' => ['required', 'string', 'max:1000']]);
        try {
            app(WalletService::class)->rejectDeposit($deposit, $request->note);
            return back()->with('success', 'Deposit rejected.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
