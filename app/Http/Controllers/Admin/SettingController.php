<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index(Request $request)
    {
        $active = $request->get('tab', 'general');

        $groups = [
            'general' => [
                'title' => 'General',
                'icon' => 'fa-solid fa-gear',
                'fields' => [
                    'site_name' => ['type' => 'text', 'default' => 'SAFA', 'label' => 'Site Name'],
                    'site_tagline' => ['type' => 'text', 'default' => 'Earn by completing simple tasks', 'label' => 'Tagline'],
                    'site_logo' => ['type' => 'text', 'default' => '', 'label' => 'Logo (text/URL)'],
                    'currency_symbol' => ['type' => 'text', 'default' => '$', 'label' => 'Currency Symbol'],
                    'support_email' => ['type' => 'email', 'default' => 'support@safa.tasks', 'label' => 'Support Email'],
                    'support_phone' => ['type' => 'text', 'default' => '', 'label' => 'Support Phone'],
                    'social_facebook' => ['type' => 'url', 'default' => '', 'label' => 'Facebook'],
                    'social_instagram' => ['type' => 'url', 'default' => '', 'label' => 'Instagram'],
                    'social_telegram' => ['type' => 'url', 'default' => '', 'label' => 'Telegram'],
                    'social_twitter' => ['type' => 'url', 'default' => '', 'label' => 'Twitter / X'],
                    'social_youtube' => ['type' => 'url', 'default' => '', 'label' => 'YouTube'],
                ],
            ],
            'wallet' => [
                'title' => 'Wallet & Payments',
                'icon' => 'fa-solid fa-wallet',
                'fields' => [
                    'deposit_min' => ['type' => 'number', 'default' => 5, 'label' => 'Minimum Deposit (USDT)'],
                    'withdraw_min' => ['type' => 'number', 'default' => 10, 'label' => 'Minimum Withdrawal (USDT)'],
                    'withdraw_charge' => ['type' => 'number', 'default' => 2, 'label' => 'Withdrawal Charge (%)'],
                ],
            ],
            'crypto' => [
                'title' => 'Crypto (USDT)',
                'icon' => 'fa-brands fa-bitcoin',
                'fields' => [
                    'enable_trc20' => ['type' => 'checkbox', 'default' => true, 'label' => 'Enable TRC20 (Tron)'],
                    'trc20_address' => ['type' => 'text', 'default' => '', 'label' => 'TRC20 Receiving Wallet Address'],
                    'enable_bep20' => ['type' => 'checkbox', 'default' => true, 'label' => 'Enable BEP20 (Binance Smart Chain)'],
                    'bep20_address' => ['type' => 'text', 'default' => '', 'label' => 'BEP20 Receiving Wallet Address'],
                    'blockchain_provider' => ['type' => 'select', 'default' => 'manual', 'options' => ['manual' => 'Manual Review', 'tatum' => 'Tatum', 'trongrid' => 'TronGrid', 'nowpayments' => 'NOWPayments'], 'label' => 'Blockchain Provider'],
                ],
            ],
            'referral' => [
                'title' => 'Referral Program',
                'icon' => 'fa-solid fa-users',
                'fields' => [
                    'referral_signup_bonus' => ['type' => 'number', 'default' => 2, 'label' => 'Signup Bonus (flat)'],
                    'referral_level_1' => ['type' => 'number', 'default' => 5, 'label' => 'Level 1 Commission (%)'],
                    'referral_level_2' => ['type' => 'number', 'default' => 2, 'label' => 'Level 2 Commission (%)'],
                    'referral_level_3' => ['type' => 'number', 'default' => 1, 'label' => 'Level 3 Commission (%)'],
                ],
            ],
            'rewards' => [
                'title' => 'Daily Rewards',
                'icon' => 'fa-solid fa-gift',
                'fields' => [
                    'checkin_day_1' => ['type' => 'number', 'default' => 0.5, 'label' => 'Check-in Day 1'],
                    'checkin_day_2' => ['type' => 'number', 'default' => 1, 'label' => 'Check-in Day 2'],
                    'checkin_day_3' => ['type' => 'number', 'default' => 1.5, 'label' => 'Check-in Day 3'],
                    'checkin_day_4' => ['type' => 'number', 'default' => 2, 'label' => 'Check-in Day 4'],
                    'checkin_day_5' => ['type' => 'number', 'default' => 2.5, 'label' => 'Check-in Day 5'],
                    'checkin_day_6' => ['type' => 'number', 'default' => 3, 'label' => 'Check-in Day 6'],
                    'checkin_day_7' => ['type' => 'number', 'default' => 5, 'label' => 'Check-in Day 7'],
                    'spin_segments' => ['type' => 'text', 'default' => '1,2,5,0.5,10,3,7,1.5', 'label' => 'Spin Wheel Segments (comma separated)'],
                    'lucky_box_rewards' => ['type' => 'text', 'default' => '0.5,1,2,0.75,1.5,5,0.25,3', 'label' => 'Lucky Box Rewards (comma separated)'],
                ],
            ],
            'otp' => [
                'title' => 'OTP & Security',
                'icon' => 'fa-solid fa-shield-halved',
                'fields' => [
                    'otp_digits' => ['type' => 'number', 'default' => 6, 'label' => 'OTP Length'],
                    'otp_lifetime' => ['type' => 'number', 'default' => 10, 'label' => 'OTP Validity (minutes)'],
                ],
            ],
            'marketplace' => [
                'title' => 'Advertiser Marketplace',
                'icon' => 'fa-solid fa-bullhorn',
                'fields' => [
                    'task_service_fee_percent' => ['type' => 'number', 'default' => 10, 'label' => 'Platform Service Fee (%)'],
                    'min_reward' => ['type' => 'number', 'default' => 0.1, 'label' => 'Minimum Reward per Task'],
                    'deposit_fee_percent' => ['type' => 'number', 'default' => 0, 'label' => 'Deposit Processing Fee (%)'],
                    'featured_task_price' => ['type' => 'number', 'default' => 10, 'label' => 'Featured Task Price'],
                    'priority_listing_price' => ['type' => 'number', 'default' => 5, 'label' => 'Priority Listing Price'],
                    'premium_membership_price' => ['type' => 'number', 'default' => 0, 'label' => 'Premium Membership Price'],
                ],
            ],
        ];

        return view('admin.settings.index', compact('groups', 'active'));
    }

    public function save(Request $request, string $group)
    {
        $fields = $this->fieldsFor($group);
        $keys = array_keys($fields);
        $data = $request->only($keys);

        foreach ($data as $key => $value) {
            if ($value !== null) {
                Setting::set($key, $value, $group);
            }
        }

        return redirect()->route('admin.settings.index', ['tab' => $group])
            ->with('success', 'Settings saved successfully.');
    }

    private function fieldsFor(string $group): array
    {
        $groups = [
            'general' => ['site_name', 'site_tagline', 'site_logo', 'currency_symbol', 'support_email', 'support_phone', 'social_facebook', 'social_instagram', 'social_telegram', 'social_twitter', 'social_youtube'],
            'wallet' => ['deposit_min', 'withdraw_min', 'withdraw_charge'],
            'crypto' => ['enable_trc20', 'trc20_address', 'enable_bep20', 'bep20_address', 'blockchain_provider'],
            'referral' => ['referral_signup_bonus', 'referral_level_1', 'referral_level_2', 'referral_level_3'],
            'rewards' => ['checkin_day_1', 'checkin_day_2', 'checkin_day_3', 'checkin_day_4', 'checkin_day_5', 'checkin_day_6', 'checkin_day_7', 'spin_segments', 'lucky_box_rewards'],
            'otp' => ['otp_digits', 'otp_lifetime'],
            'marketplace' => ['task_service_fee_percent', 'min_reward', 'deposit_fee_percent', 'featured_task_price', 'priority_listing_price', 'premium_membership_price'],
        ];

        return array_fill_keys($groups[$group] ?? [], null);
    }
}
