<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\Task;
use App\Models\TaskCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->seedSettings();
        $this->seedAdmin();
        $this->seedSampleUser();
        $this->seedSampleCustomer();
        $this->seedCategories();
        $this->seedTasks();
        $this->seedCustomerTask();
    }

    private function seedSettings(): void
    {
        $settings = [
            'general' => [
                'site_name' => 'SAFA',
                'site_tagline' => 'Earn by completing simple tasks',
                'site_logo' => '',
                'currency_symbol' => '$',
                'support_email' => 'support@safa.tasks',
                'support_phone' => '+1 800 SAFATASK',
                'social_facebook' => 'https://facebook.com',
                'social_instagram' => 'https://instagram.com',
                'social_telegram' => 'https://t.me',
                'social_twitter' => 'https://x.com',
                'social_youtube' => 'https://youtube.com',
            ],
            'wallet' => [
                'deposit_min' => 5,
                'withdraw_min' => 10,
                'withdraw_charge' => 2,
            ],
            'crypto' => [
                'enable_trc20' => 1,
                'trc20_address' => 'TNYJejBzSBxb9wmcbYh7Ycs5HnAmXcdVL5',
                'enable_bep20' => 1,
                'bep20_address' => '0x49d5fE1C3A5e8b0B69f3c9F7E4A2bD6e0C1a8D42',
                'blockchain_provider' => 'manual',
            ],
            'referral' => [
                'referral_signup_bonus' => 2,
                'referral_level_1' => 5,
                'referral_level_2' => 2,
                'referral_level_3' => 1,
            ],
            'rewards' => [
                'checkin_day_1' => 0.5,
                'checkin_day_2' => 1,
                'checkin_day_3' => 1.5,
                'checkin_day_4' => 2,
                'checkin_day_5' => 2.5,
                'checkin_day_6' => 3,
                'checkin_day_7' => 5,
                'spin_segments' => '1,2,5,0.5,10,3,7,1.5',
                'lucky_box_rewards' => '0.5,1,2,0.75,1.5,5,0.25,3',
            ],
            'otp' => [
                'otp_digits' => 6,
                'otp_lifetime' => 10,
            ],
            'marketplace' => [
                'task_service_fee_percent' => 10,
                'min_reward' => 0.1,
                'deposit_fee_percent' => 0,
                'featured_task_price' => 10,
                'priority_listing_price' => 5,
                'premium_membership_price' => 0,
            ],
        ];

        foreach ($settings as $group => $fields) {
            foreach ($fields as $key => $value) {
                Setting::set($key, $value, $group);
            }
        }
    }

    private function seedAdmin(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@safa.test'],
            [
                'name' => 'SAFA Super Admin',
                'username' => 'safa-admin',
                'mobile' => null,
                'email_verified_at' => now(),
                'password' => Hash::make('Admin@12345'),
                'role' => 'admin',
                'status' => 'active',
                'referral_code' => strtoupper(Str::random(7)),
            ]
        );

        $this->command->info('Admin login: admin@safa.test / Admin@12345');
    }

    private function seedSampleUser(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@safa.test'],
            [
                'name' => 'Demo User',
                'username' => 'demo-user',
                'mobile' => null,
                'email_verified_at' => now(),
                'password' => Hash::make('Password@123'),
                'role' => 'user',
                'status' => 'active',
                'balance' => 25,
                'total_earned' => 48.5,
                'tasks_completed' => 37,
                'referral_code' => strtoupper(Str::random(7)),
            ]
        );

        $this->command->info('Demo user: demo@safa.test / Password@123');
    }

    private function seedSampleCustomer(): void
    {
        $customer = User::firstOrCreate(
            ['email' => 'advertiser@safa.test'],
            [
                'name' => 'Apex Digital Agency',
                'username' => 'apex-digital',
                'company' => 'Apex Digital Agency',
                'email_verified_at' => now(),
                'password' => Hash::make('Advertiser@123'),
                'role' => 'customer',
                'status' => 'active',
                'balance' => 500,
                'referral_code' => strtoupper(Str::random(7)),
            ]
        );

        $this->command->info('Advertiser login: advertiser@safa.test / Advertiser@123');
    }

    private function seedCategories(): void
    {
        $categories = [
            ['name' => 'YouTube', 'icon' => 'fa-brands fa-youtube', 'color' => '#ff0000', 'sort_order' => 1, 'description' => 'Subscribe, like and watch videos'],
            ['name' => 'Instagram', 'icon' => 'fa-brands fa-instagram', 'color' => '#e1306c', 'sort_order' => 2, 'description' => 'Follow, like and engagement tasks'],
            ['name' => 'Telegram', 'icon' => 'fa-brands fa-telegram', 'color' => '#0088cc', 'sort_order' => 3, 'description' => 'Join channels and groups'],
            ['name' => 'Facebook', 'icon' => 'fa-brands fa-facebook-f', 'color' => '#1877f2', 'sort_order' => 4, 'description' => 'Follow pages and react to posts'],
            ['name' => 'TikTok', 'icon' => 'fa-brands fa-tiktok', 'color' => '#000000', 'sort_order' => 5, 'description' => 'Follow accounts and watch videos'],
            ['name' => 'Twitter / X', 'icon' => 'fa-brands fa-x-twitter', 'color' => '#000000', 'sort_order' => 6, 'description' => 'Follow, like and retweet posts'],
            ['name' => 'Websites', 'icon' => 'fa-solid fa-globe', 'color' => '#6366f1', 'sort_order' => 7, 'description' => 'Visit websites and complete signups'],
            ['name' => 'Mobile Apps', 'icon' => 'fa-solid fa-mobile-screen-button', 'color' => '#22d3ee', 'sort_order' => 8, 'description' => 'Download and review apps'],
            ['name' => 'Surveys & Tasks', 'icon' => 'fa-solid fa-clipboard-check', 'color' => '#10b981', 'sort_order' => 9, 'description' => 'Answer surveys and quick tasks'],
        ];

        foreach ($categories as $cat) {
            TaskCategory::updateOrCreate(
                ['slug' => Str::slug($cat['name'])],
                [
                    'name' => $cat['name'],
                    'icon' => $cat['icon'],
                    'color' => $cat['color'],
                    'description' => $cat['description'],
                    'status' => true,
                    'sort_order' => $cat['sort_order'],
                ]
            );
        }
    }

    private function seedTasks(): void
    {
        $cat = fn (string $name) => TaskCategory::where('name', $name)->first();

        $tasks = [
            [
                'title' => 'Subscribe to our YouTube channel',
                'category' => 'YouTube',
                'reward' => 0.50,
                'estimated_time' => 3,
                'difficulty' => 'easy',
                'verification_method' => 'screenshot',
                'instructions' => "1. Open our channel at https://youtube.com\n2. Click the Subscribe button.\n3. Like the featured video.\n4. Take a screenshot of the channel page showing you are subscribed.",
                'external_link' => 'https://youtube.com',
                'total_slots' => 100,
                'featured' => true,
            ],
            [
                'title' => 'Follow us on Instagram',
                'category' => 'Instagram',
                'reward' => 0.35,
                'estimated_time' => 2,
                'difficulty' => 'easy',
                'verification_method' => 'username',
                'instructions' => "1. Visit our Instagram profile at https://instagram.com\n2. Tap Follow.\n3. Like our latest post.\n4. Submit your Instagram username as proof.",
                'external_link' => 'https://instagram.com',
                'total_slots' => 150,
            ],
            [
                'title' => 'Join our Telegram announcement channel',
                'category' => 'Telegram',
                'reward' => 0.30,
                'estimated_time' => 2,
                'difficulty' => 'easy',
                'verification_method' => 'username',
                'instructions' => "1. Open https://t.me\n2. Click Join Channel.\n3. Submit your Telegram username (@username) as proof.",
                'external_link' => 'https://t.me',
                'total_slots' => 200,
            ],
            [
                'title' => 'Download the SAFA mobile app',
                'category' => 'Mobile Apps',
                'reward' => 1.25,
                'estimated_time' => 10,
                'difficulty' => 'medium',
                'verification_method' => 'screenshot',
                'instructions' => "1. Search for 'SAFA' in the app store.\n2. Download and install the app.\n3. Register a new account.\n4. Take a screenshot of the app dashboard.",
                'external_link' => '',
                'total_slots' => 50,
            ],
            [
                'title' => 'Retweet our pinned post on X',
                'category' => 'Twitter / X',
                'reward' => 0.40,
                'estimated_time' => 3,
                'difficulty' => 'easy',
                'verification_method' => 'screenshot',
                'instructions' => "1. Open our X profile at https://x.com\n2. Follow the account.\n3. Retweet the pinned post.\n4. Screenshot showing the retweet.",
                'external_link' => 'https://x.com',
                'total_slots' => 120,
            ],
            [
                'title' => 'Answer a short market research survey',
                'category' => 'Surveys & Tasks',
                'reward' => 2.00,
                'estimated_time' => 15,
                'difficulty' => 'medium',
                'verification_method' => 'manual',
                'instructions' => "1. Open the survey link.\n2. Answer all questions honestly.\n3. Submit the survey.\n4. Provide your registered email as proof.",
                'external_link' => '',
                'total_slots' => 30,
            ],
            [
                'title' => 'Like and share our Facebook page post',
                'category' => 'Facebook',
                'reward' => 0.25,
                'estimated_time' => 2,
                'difficulty' => 'easy',
                'verification_method' => 'screenshot',
                'instructions' => "1. Open our Facebook page at https://facebook.com\n2. Like the page.\n3. Like and share the latest post.\n4. Screenshot as proof.",
                'external_link' => 'https://facebook.com',
                'total_slots' => 180,
            ],
            [
                'title' => 'Follow our TikTok account',
                'category' => 'TikTok',
                'reward' => 0.30,
                'estimated_time' => 2,
                'difficulty' => 'easy',
                'verification_method' => 'username',
                'instructions' => "1. Open our TikTok profile at https://tiktok.com\n2. Tap Follow.\n3. Like a video.\n4. Submit your TikTok username as proof.",
                'external_link' => 'https://tiktok.com',
                'total_slots' => 140,
            ],
            [
                'title' => 'Visit website and create free account',
                'category' => 'Websites',
                'reward' => 1.00,
                'estimated_time' => 8,
                'difficulty' => 'medium',
                'verification_method' => 'screenshot',
                'instructions' => "1. Visit the website link.\n2. Create a free account with your email.\n3. Confirm the signup email.\n4. Screenshot of the dashboard as proof.",
                'external_link' => '',
                'total_slots' => 60,
            ],
        ];

        foreach ($tasks as $task) {
            $category = $cat($task['category']);

            Task::updateOrCreate(
                ['slug' => Str::slug($task['title']) . '-' . Str::lower(Str::random(5))],
                [
                    'category_id' => $category?->id,
                    'title' => $task['title'],
                    'description' => $task['instructions'],
                    'reward' => $task['reward'],
                    'estimated_time' => $task['estimated_time'],
                    'difficulty' => $task['difficulty'],
                    'expiry_date' => now()->addMonths(3),
                    'instructions' => $task['instructions'],
                    'verification_method' => $task['verification_method'],
                    'external_link' => $task['external_link'],
                    'total_slots' => $task['total_slots'],
                    'completed_slots' => random_int(0, 15),
                    'featured' => $task['featured'] ?? false,
                    'status' => 'active',
                ]
            );
        }
    }

    private function seedCustomerTask(): void
    {
        $customer = User::where('email', 'advertiser@safa.test')->first();
        $category = TaskCategory::where('name', 'YouTube')->first();
        if (!$customer || !$category) {
            return;
        }

        $reward = 0.5;
        $workers = 60;
        $budget = $reward * $workers;
        $feePercent = (float) setting('task_service_fee_percent', 10);
        $fee = round($budget * $feePercent / 100, 2);

        Task::firstOrCreate(
            ['title' => 'Subscribe to Apex Digital YouTube Channel'],
            [
                'category_id' => $category->id,
                'user_id' => $customer->id,
                'slug' => Str::slug('Subscribe to Apex Digital YouTube Channel') . '-' . Str::lower(Str::random(5)),
                'task_type' => 'youtube_subscribe',
                'url' => 'https://youtube.com',
                'description' => 'Support Apex Digital by subscribing to our channel.',
                'instructions' => "1. Open the channel link.\n2. Click Subscribe.\n3. Take a screenshot of the subscribed channel.",
                'reward' => $reward,
                'estimated_time' => 3,
                'difficulty' => 'easy',
                'verification_method' => 'screenshot',
                'total_slots' => $workers,
                'completed_slots' => 12,
                'budget' => $budget,
                'budget_spent' => 6,
                'service_fee_percent' => $feePercent,
                'service_fee' => $fee,
                'total_cost' => round($budget + $fee, 2),
                'approval_mode' => 'manual',
                'screenshot_required' => true,
                'featured' => false,
                'status' => 'active',
            ]
        );
    }
}
