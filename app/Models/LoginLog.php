<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoginLog extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'email', 'ip', 'user_agent', 'status', 'login_at'];

    protected $casts = ['login_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
