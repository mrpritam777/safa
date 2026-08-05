<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Deposit extends Model
{
    use HasFactory;

    protected $fillable = [
        'deposit_id', 'user_id', 'method', 'amount', 'transaction_reference',
        'screenshot_path', 'status', 'admin_note', 'processed_at',
    ];

    protected $casts = ['processed_at' => 'datetime', 'amount' => 'float'];

    protected static function booted()
    {
        static::creating(function ($deposit) {
            if (empty($deposit->deposit_id)) {
                $deposit->deposit_id = 'D' . date('ymd') . strtoupper(bin2hex(random_bytes(6)));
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
            'gpay' => 'Google Pay', 'bank' => 'Bank Transfer', 'crypto' => 'Crypto',
        ];
        return $labels[$this->method] ?? ucfirst($this->method);
    }
}
