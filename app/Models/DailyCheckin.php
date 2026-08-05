<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyCheckin extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'checkin_date', 'reward', 'streak'];

    protected $casts = ['checkin_date' => 'date', 'reward' => 'float'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
