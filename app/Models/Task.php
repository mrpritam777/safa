<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id', 'title', 'slug', 'description', 'reward', 'estimated_time',
        'difficulty', 'expiry_date', 'instructions', 'verification_method',
        'external_link', 'total_slots', 'completed_slots', 'featured', 'status',
        'user_id', 'task_type', 'url', 'budget', 'budget_spent', 'service_fee',
        'service_fee_percent', 'total_cost', 'start_date', 'end_date',
        'target_country', 'target_device', 'approval_mode', 'screenshot_required',
        'max_daily_participants', 'rejection_reason', 'low_budget_notified',
    ];

    protected $casts = [
        'expiry_date' => 'datetime',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'reward' => 'float',
        'budget' => 'float',
        'budget_spent' => 'float',
        'service_fee' => 'float',
        'service_fee_percent' => 'float',
        'total_cost' => 'float',
        'featured' => 'boolean',
        'screenshot_required' => 'boolean',
        'low_budget_notified' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function category()
    {
        return $this->belongsTo(TaskCategory::class, 'category_id');
    }

    public function submissions()
    {
        return $this->hasMany(TaskSubmission::class);
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function isCustomerTask(): bool
    {
        return $this->user_id !== null;
    }

    public function remainingBudget(): float
    {
        return round(max(0, (float) $this->budget - (float) $this->budget_spent), 2);
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'active' => 'success',
            'pending' => 'warning',
            'paused' => 'info',
            'rejected' => 'danger',
            'completed' => 'secondary',
            default => 'secondary',
        };
    }

    public function scopeCustomerTasks($query)
    {
        return $query->whereNotNull('user_id');
    }

    public function scopePlatformTasks($query)
    {
        return $query->whereNull('user_id');
    }

    public function isExpired(): bool
    {
        return $this->expiry_date !== null && $this->expiry_date->isPast();
    }

    public function isAvailable(): bool
    {
        if ($this->status !== 'active' || $this->isExpired()) {
            return false;
        }
        if ($this->total_slots > 0 && $this->completed_slots >= $this->total_slots) {
            return false;
        }
        return true;
    }

    public function difficultyColor(): string
    {
        return match ($this->difficulty) {
            'easy' => 'success',
            'medium' => 'warning',
            default => 'danger',
        };
    }
}
