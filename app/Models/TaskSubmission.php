<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id', 'user_id', 'proof_text', 'screenshot_path',
        'username', 'status', 'admin_note', 'worker_note', 'resubmission_count', 'reviewed_at',
    ];

    protected $casts = ['reviewed_at' => 'datetime'];

    public function task()
    {
        return $this->belongsTo(Task::class);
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
            'resubmit' => 'info',
            default => 'warning',
        };
    }
}
