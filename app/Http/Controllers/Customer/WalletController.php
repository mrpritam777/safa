<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Deposit;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WalletController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $transactions = Transaction::where('user_id', $user->id)->latest()->paginate(12);
        $deposits = Deposit::where('user_id', $user->id)->latest()->take(10)->get();

        $spending = Transaction::where('user_id', $user->id)->where('type', 'task_cost')->where('direction', 'debit')->sum('amount');
        $refunds = Transaction::where('user_id', $user->id)->where('type', 'task_refund')->where('direction', 'credit')->sum('amount');

        $depositMethods = [
            ['key' => 'upi', 'name' => 'UPI', 'icon' => 'fa-solid fa-mobile-screen'],
            ['key' => 'paytm', 'name' => 'Paytm', 'icon' => 'fa-solid fa-wallet'],
            ['key' => 'phonepe', 'name' => 'PhonePe', 'icon' => 'fa-solid fa-phone'],
            ['key' => 'gpay', 'name' => 'Google Pay', 'icon' => 'fa-brands fa-google-pay'],
            ['key' => 'bank', 'name' => 'Bank Transfer', 'icon' => 'fa-solid fa-building-columns'],
            ['key' => 'paypal', 'name' => 'PayPal', 'icon' => 'fa-brands fa-paypal'],
            ['key' => 'stripe', 'name' => 'Stripe', 'icon' => 'fa-solid fa-bolt'],
            ['key' => 'razorpay', 'name' => 'Razorpay', 'icon' => 'fa-solid fa-indian-rupee-sign'],
            ['key' => 'binance', 'name' => 'Binance Pay', 'icon' => 'fa-solid fa-sack-dollar'],
            ['key' => 'crypto', 'name' => 'Crypto', 'icon' => 'fa-brands fa-bitcoin'],
        ];

        return view('customer.wallet', compact('user', 'transactions', 'deposits', 'spending', 'refunds', 'depositMethods'));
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
            CouponUsage::create(['coupon_id' => $couponId, 'user_id' => $user->id, 'amount' => $discount]);
        }

        return redirect()->route('customer.wallet')->with('success', 'Deposit request submitted! Our team will verify your payment shortly.');
    }

    public function invoice(Deposit $deposit)
    {
        abort_if($deposit->user_id !== Auth::id(), 403);
        return view('customer.deposit-invoice', compact('deposit'));
    }
}
