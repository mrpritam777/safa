<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Withdrawal extends Model
{
    use HasFactory;

    protected $fillable = [
        'withdrawal_id', 'user_id', 'method', 'amount', 'charge',
        'net_amount', 'account_details', 'status', 'admin_note', 'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
        'amount' => 'float',
        'charge' => 'float',
        'net_amount' => 'float',
        'account_details' => 'array',
    ];

    protected static function booted()
    {
        static::creating(function ($withdrawal) {
            if (empty($withdrawal->withdrawal_id)) {
                $withdrawal->withdrawal_id = 'W' . date('ymd') . strtoupper(bin2hex(random_bytes(6)));
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'approved' => 'success',
            'rejected' => 'danger',
            default => 'warning',
        };
    }

    public function getMethodLabelAttribute(): string
    {
        $labels = [
            'upi' => 'UPI', 'paytm' => 'Paytm', 'phonepe' => 'PhonePe',
            'gpay' => 'Google Pay', 'bank' => 'Bank Transfer', 'paypal' => 'PayPal',
            'binance' => 'Binance Pay', 'usdt' => 'USDT',
        ];
        return $labels[$this->method] ?? ucfirst($this->method);
    }
}
