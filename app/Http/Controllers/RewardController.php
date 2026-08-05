<?php

namespace App\Http\Controllers;

use App\Models\DailyCheckin;
use App\Models\RewardClaim;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RewardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $lastCheckin = DailyCheckin::where('user_id', $user->id)->latest()->first();
        $streak = $user->checkin_streak;
        $checkedToday = $lastCheckin && $lastCheckin->checkin_date->isToday();

        $weekRewards = collect(range(1, 7))->map(function ($day) {
            return ['day' => $day, 'reward' => (float) setting("checkin_day_{$day}", $day * 0.5)];
        });

        $spinClaimedToday = RewardClaim::where('user_id', $user->id)
            ->where('type', 'spin_wheel')
            ->where('period', now()->toDateString())
            ->exists();

        $spinSegments = array_map('floatval', explode(',', setting('spin_segments', '1,2,5,0.5,10,3,7,1.5')));

        $boxClaimedToday = RewardClaim::where('user_id', $user->id)
            ->where('type', 'lucky_box')
            ->where('period', now()->toDateString())
            ->exists();

        $claimHistory = RewardClaim::where('user_id', $user->id)->latest()->take(10)->get();

        return view('rewards.index', compact(
            'user', 'checkedToday', 'streak', 'weekRewards',
            'spinClaimedToday', 'spinSegments', 'boxClaimedToday', 'claimHistory'
        ));
    }

    public function checkin()
    {
        $user = Auth::user();

        if (DailyCheckin::where('user_id', $user->id)->where('checkin_date', now()->toDateString())->exists()) {
            return back()->with('error', 'You have already checked in today.');
        }

        $streak = $user->checkin_streak;
        $lastCheckin = DailyCheckin::where('user_id', $user->id)->latest()->first();

        if ($lastCheckin && $lastCheckin->checkin_date->isYesterday()) {
            $streak = min($streak + 1, 7);
        } else {
            $streak = 1;
        }

        $reward = (float) setting("checkin_day_{$streak}", $streak * 0.5);

        DB::transaction(function () use ($user, $streak, $reward) {
            $locked = User::where('id', $user->id)->lockForUpdate()->first();

            DailyCheckin::create([
                'user_id' => $locked->id,
                'checkin_date' => now()->toDateString(),
                'reward' => $reward,
                'streak' => $streak,
            ]);

            $locked->bonus_balance += $reward;
            $locked->total_earned += $reward;
            $locked->checkin_streak = $streak;
            $locked->last_checkin_at = now();
            $locked->save();

            Transaction::create([
                'user_id' => $locked->id,
                'type' => 'daily_bonus',
                'balance_type' => 'bonus',
                'direction' => 'credit',
                'amount' => $reward,
                'balance_after' => (float) $locked->bonus_balance,
                'description' => "Daily check-in reward (day {$streak} streak)",
                'status' => 'completed',
            ]);
        });

        return back()->with('success', "Daily check-in complete! You earned " . number_format($reward, 2) . " bonus (streak: {$streak} day" . ($streak > 1 ? 's' : '') . ").");
    }

    public function spin(Request $request)
    {
        $user = Auth::user();

        if (RewardClaim::where('user_id', $user->id)->where('type', 'spin_wheel')->where('period', now()->toDateString())->exists()) {
            return back()->with('error', 'You have already spun the wheel today.');
        }

        $segments = array_map('floatval', explode(',', setting('spin_segments', '1,2,5,0.5,10,3,7,1.5')));
        $reward = $segments[array_rand($segments)];

        DB::transaction(function () use ($user, $reward) {
            $locked = User::where('id', $user->id)->lockForUpdate()->first();

            RewardClaim::create([
                'user_id' => $locked->id,
                'type' => 'spin_wheel',
                'period' => now()->toDateString(),
                'reward' => $reward,
                'label' => 'Spin Wheel',
            ]);

            $locked->bonus_balance += $reward;
            $locked->total_earned += $reward;
            $locked->save();

            Transaction::create([
                'user_id' => $locked->id,
                'type' => 'spin_reward',
                'balance_type' => 'bonus',
                'direction' => 'credit',
                'amount' => $reward,
                'balance_after' => (float) $locked->bonus_balance,
                'description' => 'Spin the wheel reward',
                'status' => 'completed',
            ]);
        });

        return response()->json(['success' => true, 'reward' => $reward]);
    }

    public function luckyBox(Request $request)
    {
        $user = Auth::user();

        if (RewardClaim::where('user_id', $user->id)->where('type', 'lucky_box')->where('period', now()->toDateString())->exists()) {
            return back()->with('error', 'You have already opened the lucky box today.');
        }

        $options = array_map('floatval', explode(',', setting('lucky_box_rewards', '0.5,1,2,0.75,1.5,5,0.25,3')));
        $reward = $options[array_rand($options)];

        DB::transaction(function () use ($user, $reward) {
            $locked = User::where('id', $user->id)->lockForUpdate()->first();

            RewardClaim::create([
                'user_id' => $locked->id,
                'type' => 'lucky_box',
                'period' => now()->toDateString(),
                'reward' => $reward,
                'label' => 'Lucky Box',
            ]);

            $locked->bonus_balance += $reward;
            $locked->total_earned += $reward;
            $locked->save();

            Transaction::create([
                'user_id' => $locked->id,
                'type' => 'lucky_box',
                'balance_type' => 'bonus',
                'direction' => 'credit',
                'amount' => $reward,
                'balance_after' => (float) $locked->bonus_balance,
                'description' => 'Lucky box reward',
                'status' => 'completed',
            ]);
        });

        return back()->with('success', 'Lucky box opened! You won ' . number_format($reward, 2) . ' bonus balance.');
    }
}
