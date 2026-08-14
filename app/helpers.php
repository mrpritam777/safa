<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    function setting(string $key, $default = null)
    {
        return Setting::get($key, $default);
    }
}

if (!function_exists('bool_setting')) {
    function bool_setting(string $key, $default = false): bool
    {
        $value = Setting::get($key, $default);
        if (is_bool($value)) {
            return $value;
        }
        return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? (bool) $default;
    }
}

if (!function_exists('money')) {
    function money($amount): string
    {
        $currency = setting('currency_symbol', '$');
        return $currency . number_format((float) $amount, 2);
    }
}

if (!function_exists('is_route')) {
    function is_route(string $name): bool
    {
        return request()->route() && request()->route()->named($name);
    }
}

if (!function_exists('task_types')) {
    function task_types(): array
    {
        return [
            'youtube_subscribe' => 'YouTube Subscribe',
            'youtube_like' => 'YouTube Like',
            'youtube_watch' => 'YouTube Watch Time',
            'youtube_comment' => 'YouTube Comment',
            'instagram_follow' => 'Instagram Follow',
            'instagram_like' => 'Instagram Like',
            'instagram_comment' => 'Instagram Comment',
            'instagram_story' => 'Instagram Story View',
            'facebook_like' => 'Facebook Like',
            'facebook_follow' => 'Facebook Follow',
            'facebook_share' => 'Facebook Share',
            'telegram_join' => 'Telegram Channel Join',
            'telegram_group' => 'Telegram Group Join',
            'tiktok_follow' => 'TikTok Follow',
            'tiktok_like' => 'TikTok Like',
            'twitter_follow' => 'Twitter (X) Follow',
            'twitter_like' => 'Twitter (X) Like',
            'twitter_retweet' => 'Twitter (X) Retweet',
            'website_visit' => 'Website Visit',
            'app_install' => 'App Install',
            'survey' => 'Survey',
            'custom' => 'Custom Task',
        ];
    }
}

if (!function_exists('task_type_label')) {
    function task_type_label(?string $key): string
    {
        return task_types()[$key] ?? 'General Task';
    }
}
