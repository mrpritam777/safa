<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalletAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'label', 'wallet_address', 'network', 'is_default',
    ];

    protected $casts = ['is_default' => 'boolean'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getNetworkLabelAttribute(): string
    {
        return $this->network === 'BEP20' ? 'USDT (BEP20)' : 'USDT (TRC20)';
    }

    public function getStatusColorAttribute(): string
    {
        return $this->network === 'BEP20' ? 'info' : 'success';
    }
}