<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReferralController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $referralUsers = User::where('referred_by', $user->id)->latest()->get();
        $referrals = Referral::with('referredUser')->where('user_id', $user->id)->latest()->take(50)->get();

        $totalEarned = Referral::where('user_id', $user->id)->sum('reward');
        $pendingReward = Referral::where('user_id', $user->id)->where('status', 'pending')->sum('reward');

        // Level stats
        $level1 = Referral::where('user_id', $user->id)->where('level', 1)->sum('reward');
        $level2 = Referral::where('user_id', $user->id)->where('level', 2)->sum('reward');
        $level3 = Referral::where('user_id', $user->id)->where('level', 3)->sum('reward');

        $levels = [
            ['level' => 1, 'percent' => (float) setting('referral_level_1', 5), 'earned' => $level1],
            ['level' => 2, 'percent' => (float) setting('referral_level_2', 2), 'earned' => $level2],
            ['level' => 3, 'percent' => (float) setting('referral_level_3', 1), 'earned' => $level3],
        ];

        $referralLink = route('register', ['ref' => $user->referral_code]);

        return view('referrals.index', compact(
            'user', 'referralUsers', 'referrals', 'totalEarned',
            'pendingReward', 'levels', 'referralLink'
        ));
    }
}
