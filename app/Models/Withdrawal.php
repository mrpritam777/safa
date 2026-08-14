<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Withdrawal extends Model
{
    use HasFactory;

    protected $fillable = [
        'withdrawal_id', 'user_id', 'method', 'network', 'wallet_address', 'tx_hash',
        'amount', 'charge', 'net_amount', 'account_details', 'status', 'admin_note', 'processed_at',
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
            'approved' => 'info',
            'processing' => 'warning',
            'completed' => 'success',
            'rejected' => 'danger',
            default => 'secondary',
        };
    }

    public function getMethodLabelAttribute(): string
    {
        return $this->network === 'BEP20' ? 'USDT (BEP20)' : 'USDT (TRC20)';
    }

    public function getNetworkColorAttribute(): string
    {
        return $this->network === 'BEP20' ? 'info' : 'success';
    }
}