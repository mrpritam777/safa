<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = ['group', 'key', 'value'];

    public $timestamps = false;

    protected static array $cache = [];

    public static function get(string $key, $default = null)
    {
        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }
        $setting = self::where('key', $key)->first();
        self::$cache[$key] = $setting ? $setting->value : $default;
        return self::$cache[$key];
    }

    public static function set(string $key, $value, string $group = 'general'): void
    {
        self::updateOrCreate(['key' => $key], ['group' => $group, 'value' => $value]);
        unset(self::$cache[$key]);
    }
}
