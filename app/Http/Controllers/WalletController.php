<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Deposit;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\Withdrawal;
use App\Models\WalletAddress;
use App\Services\OtpService;
use App\Services\WalletService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $transactions = Transaction::where('user_id', $user->id)->latest()->paginate(10);
        $deposits = Deposit::where('user_id', $user->id)->latest()->take(10)->get();
        $withdrawals = Withdrawal::where('user_id', $user->id)->latest()->take(10)->get();

        $networks = collect(['TRC20', 'BEP20'])->map(function ($network) {
            $key = strtolower($network);
            return [
                'key' => $network,
                'label' => $network === 'BEP20' ? 'USDT (BEP20)' : 'USDT (TRC20)',
                'color' => $network === 'BEP20' ? 'info' : 'success',
                'enabled' => bool_setting('enable_' . $key, true),
                'address' => setting($key . '_address'),
                'icon' => $network === 'BEP20' ? 'fa-brands fa-ethereum' : 'fa-brands fa-btc',
            ];
        })->filter(fn ($n) => $n['enabled'])->values();

        $enabledNetworks = $networks->pluck('key')->all();
        $savedAddresses = WalletAddress::where('user_id', $user->id)
            ->whereIn('network', $enabledNetworks)
            ->get();

        return view('wallet.index', compact(
            'user', 'transactions', 'deposits', 'withdrawals',
            'networks', 'savedAddresses'
        ));
    }

    public function deposit(Request $request)
    {
        $request->validate([
            'network' => ['required', 'string', 'in:TRC20,BEP20'],
            'amount' => ['required', 'numeric', 'min:' . (float) setting('deposit_min', 5)],
            'transaction_reference' => ['nullable', 'string', 'max:128'],
            'screenshot' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $network = strtoupper($request->network);
        $receivingAddress = setting(strtolower($network) . '_address');

        if (!bool_setting('enable_' . strtolower($network), true)) {
            return back()->with('error', 'This network is currently disabled.');
        }
        if (!$receivingAddress) {
            return back()->with('error', 'No receiving address is configured for this network yet. Please try again later.');
        }

        $user = Auth::user();
        $amount = (float) $request->amount;

        // Coupon discount
        $discount = 0;
        $couponId = null;
        if ($request->filled('coupon_code')) {
            $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();
            if (!$coupon || !$coupon->isValid()) {
                return back()->with('error', 'This coupon is invalid or expired.');
            }
            $discount = $coupon->discountFor($amount);
            $couponId = $coupon->id;
        }

        $screenshotPath = $request->file('screenshot')->store('deposits', 'public');

        $deposit = Deposit::create([
            'user_id' => $user->id,
            'method' => 'usdt',
            'network' => $network,
            'amount' => $amount,
            'wallet_address' => $receivingAddress,
            'transaction_reference' => $request->transaction_reference,
            'screenshot_path' => $screenshotPath,
            'status' => 'pending',
        ]);

        if ($couponId) {
            $coupon = Coupon::find($couponId);
            $coupon->increment('used_count');
            CouponUsage::create([
                'coupon_id' => $couponId,
                'user_id' => $user->id,
                'amount' => $discount,
            ]);
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Coupon Applied',
                'message' => "Coupon discount of " . number_format($discount, 2) . " USDT will be added to your deposit once approved.",
                'type' => 'bonus',
            ]);
        }

        return redirect()->route('user.wallet')->with('success', 'Deposit request submitted! Our team will verify your USDT transfer shortly.');
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'network' => ['required', 'string', 'in:TRC20,BEP20'],
            'amount' => ['required', 'numeric', 'min:' . (float) setting('withdraw_min', 10)],
            'wallet_address' => ['required', 'string', 'min:20'],
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $user = Auth::user();

        if ($user->kyc_status !== 'approved') {
            return back()->with('error', 'Please complete KYC verification before withdrawing.');
        }
        if (!bool_setting('enable_' . strtolower($request->network), true)) {
            return back()->with('error', 'This network is currently disabled.');
        }

        if (!app(OtpService::class)->verify($user->email, 'withdraw', $request->otp)) {
            return back()->with('error', 'Invalid or expired withdrawal OTP. Please request a new code.');
        }

        try {
            $withdrawal = app(WalletService::class)->requestWithdrawal($user, [
                'amount' => $request->amount,
                'network' => $request->network,
                'wallet_address' => $request->wallet_address,
            ]);

            return redirect()->route('user.wallet')->with('success', 'Withdrawal request #' . $withdrawal->withdrawal_id . ' submitted. An admin will review your payout.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Send an OTP to authorize a withdrawal request.
     */
    public function sendWithdrawOtp(Request $request)
    {
        $request->validate([
            'identifier' => ['required', 'email'],
        ]);

        $user = Auth::user();
        if (strtolower($request->identifier) !== strtolower($user->email)) {
            return back()->withErrors(['identifier' => 'Please enter your registered email address.']);
        }

        try {
            app(OtpService::class)->send($user->email, 'withdraw', $user);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'A withdrawal OTP has been sent to your email.');
    }
}