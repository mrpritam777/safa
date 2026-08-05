<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'txn_id', 'user_id', 'type', 'balance_type', 'direction',
        'amount', 'balance_after', 'description', 'reference_type',
        'reference_id', 'status',
    ];

    protected $casts = [
        'amount' => 'float',
        'balance_after' => 'float',
    ];

    protected static function booted()
    {
        static::creating(function ($transaction) {
            if (empty($transaction->txn_id)) {
                $transaction->txn_id = Str::upper(Str::random(2)) . date('ymd') . strtoupper(bin2hex(random_bytes(6)));
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return ucwords(str_replace('_', ' ', $this->type));
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'completed' => 'success',
            'pending' => 'warning',
            'failed', 'cancelled' => 'danger',
            default => 'secondary',
        };
    }
}
