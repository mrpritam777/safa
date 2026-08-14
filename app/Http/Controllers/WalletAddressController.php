<?php

namespace App\Http\Controllers;

use App\Models\WalletAddress;
use App\Services\OtpService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * CRUD for a user's saved USDT withdrawal addresses. Add/remove actions are
 * protected by an email OTP to guard against unauthorized wallet tampering.
 */
class WalletAddressController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $addresses = WalletAddress::where('user_id', $user->id)->latest()->get();
        return view('wallet.addresses', compact('user', 'addresses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'wallet_address' => ['required', 'string', 'min:20', 'max:255'],
            'network' => ['required', 'string', 'in:TRC20,BEP20'],
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $user = Auth::user();

        if (!bool_setting('enable_' . strtolower($request->network), true)) {
            return back()->with('error', 'This network is currently disabled.');
        }

        if (!app(OtpService::class)->verify($user->email, 'wallet_change', $request->otp)) {
            return back()->with('error', 'Invalid or expired OTP.');
        }

        if (WalletAddress::where('user_id', $user->id)->where('wallet_address', $request->wallet_address)->exists()) {
            return back()->with('error', 'This wallet address is already saved.');
        }

        $isFirst = !WalletAddress::where('user_id', $user->id)->exists();

        WalletAddress::create([
            'user_id' => $user->id,
            'label' => $request->label,
            'wallet_address' => $request->wallet_address,
            'network' => $request->network,
            'is_default' => $isFirst,
        ]);

        return redirect()->route('user.wallet.addresses')->with('success', 'Wallet address saved.');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['identifier' => ['required', 'email']]);
        $user = Auth::user();
        if (strtolower($request->identifier) !== strtolower($user->email)) {
            return back()->withErrors(['identifier' => 'Please enter your registered email address.']);
        }
        try {
            app(OtpService::class)->send($user->email, 'wallet_change', $user);
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }
        return back()->with('success', 'An OTP has been sent to your email.');
    }

    public function makeDefault(Request $request, WalletAddress $address)
    {
        $user = Auth::user();
        if ($address->user_id !== $user->id) {
            abort(403);
        }
        WalletAddress::where('user_id', $user->id)->update(['is_default' => false]);
        $address->update(['is_default' => true]);
        return back()->with('success', 'Default wallet address updated.');
    }

    public function destroy(Request $request, WalletAddress $address)
    {
        $request->validate(['otp' => ['required', 'string', 'size:6']]);
        $user = Auth::user();
        if ($address->user_id !== $user->id) {
            abort(403);
        }
        if (!app(OtpService::class)->verify($user->email, 'wallet_change', $request->otp)) {
            return back()->with('error', 'Invalid or expired OTP.');
        }
        $address->delete();
        return back()->with('success', 'Wallet address removed.');
    }
}