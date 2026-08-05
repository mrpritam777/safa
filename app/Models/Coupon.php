<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'type', 'value', 'min_amount', 'max_discount',
        'valid_from', 'valid_to', 'usage_limit', 'used_count', 'status',
    ];

    protected $casts = [
        'value' => 'float',
        'min_amount' => 'float',
        'max_discount' => 'float',
        'valid_from' => 'datetime',
        'valid_to' => 'datetime',
        'status' => 'boolean',
    ];

    public function usages()
    {
        return $this->hasMany(CouponUsage::class);
    }

    public function isValid(): bool
    {
        if (!$this->status) {
            return false;
        }
        if ($this->valid_from && $this->valid_from->isFuture()) {
            return false;
        }
        if ($this->valid_to && $this->valid_to->isPast()) {
            return false;
        }
        if ($this->usage_limit > 0 && $this->used_count >= $this->usage_limit) {
            return false;
        }
        return true;
    }

    public function discountFor(float $amount): float
    {
        if ($amount < $this->min_amount) {
            return 0;
        }
        $discount = $this->type === 'percent'
            ? ($amount * $this->value / 100)
            : $this->value;
        if ($this->max_discount !== null) {
            $discount = min($discount, $this->max_discount);
        }
        return round($discount, 2);
    }
}
