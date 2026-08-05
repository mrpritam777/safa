<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Deposit;
use App\Models\Transaction;
use App\Models\Withdrawal;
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

        $depositMethods = [
            ['key' => 'upi', 'name' => 'UPI', 'icon' => 'fa-solid fa-mobile-screen'],
            ['key' => 'paytm', 'name' => 'Paytm', 'icon' => 'fa-brands fa-paypal'],
            ['key' => 'phonepe', 'name' => 'PhonePe', 'icon' => 'fa-solid fa-phone'],
            ['key' => 'gpay', 'name' => 'Google Pay', 'icon' => 'fa-brands fa-google-pay'],
            ['key' => 'bank', 'name' => 'Bank Transfer', 'icon' => 'fa-solid fa-building-columns'],
            ['key' => 'crypto', 'name' => 'Crypto', 'icon' => 'fa-brands fa-bitcoin'],
        ];

        $withdrawMethods = [
            ['key' => 'upi', 'name' => 'UPI', 'icon' => 'fa-solid fa-mobile-screen'],
            ['key' => 'paytm', 'name' => 'Paytm', 'icon' => 'fa-solid fa-wallet'],
            ['key' => 'phonepe', 'name' => 'PhonePe', 'icon' => 'fa-solid fa-phone'],
            ['key' => 'gpay', 'name' => 'Google Pay', 'icon' => 'fa-brands fa-google-pay'],
            ['key' => 'bank', 'name' => 'Bank Transfer', 'icon' => 'fa-solid fa-building-columns'],
            ['key' => 'paypal', 'name' => 'PayPal', 'icon' => 'fa-brands fa-paypal'],
            ['key' => 'binance', 'name' => 'Binance Pay', 'icon' => 'fa-solid fa-sack-dollar'],
            ['key' => 'usdt', 'name' => 'USDT', 'icon' => 'fa-brands fa-ethereum'],
        ];

        $upiQr = setting('deposit_upi_qr');
        $upiId = setting('deposit_upi_id');

        return view('wallet.index', compact(
            'user', 'transactions', 'deposits', 'withdrawals',
            'depositMethods', 'withdrawMethods', 'upiQr', 'upiId'
        ));
    }

    public function deposit(Request $request)
    {
        $request->validate([
            'method' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'min:' . (float) setting('deposit_min', 5)],
            'transaction_reference' => ['nullable', 'string', 'max:255'],
            'screenshot' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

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
            'method' => $request->method,
            'amount' => $amount,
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
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'Coupon Applied',
                'message' => "Coupon discount of " . number_format($discount, 2) . " will be added to your deposit once approved.",
                'type' => 'bonus',
            ]);
        }

        return redirect()->route('user.wallet')->with('success', 'Deposit request submitted! Our team will verify your payment shortly.');
    }

    public function withdraw(Request $request)
    {
        $request->validate([
            'method' => ['required', 'string'],
            'amount' => ['required', 'numeric', 'min:1'],
            'account_details' => ['required', 'array'],
        ]);

        $user = Auth::user();

        // Validate per-method account fields
        $account = $request->account_details;
        $methodRules = [
            'upi' => ['upi_id' => 'required'],
            'paytm' => ['mobile' => 'required'],
            'phonepe' => ['mobile' => 'required'],
            'gpay' => ['upi_id' => 'required'],
            'bank' => ['account_name' => 'required', 'account_no' => 'required', 'ifsc' => 'required'],
            'paypal' => ['email' => 'required'],
            'binance' => ['uid' => 'required'],
            'usdt' => ['wallet_address' => 'required', 'network' => 'required'],
        ];

        if (isset($methodRules[$request->method])) {
            $validated = $request->validate($methodRules[$request->method], [], $methodRules[$request->method]);
            $account = $validated;
        }

        try {
            app(WalletService::class)->requestWithdrawal($user, [
                'method' => $request->method,
                'amount' => $request->amount,
                'account_details' => $account,
            ]);

            return redirect()->route('user.wallet')->with('success', 'Withdrawal request submitted successfully!');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
