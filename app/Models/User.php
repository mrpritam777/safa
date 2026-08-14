<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name', 'company', 'username', 'email', 'mobile', 'email_verified_at', 'mobile_verified_at',
        'password', 'avatar', 'role', 'status',
        'balance', 'pending_balance', 'bonus_balance', 'referral_balance',
        'total_earned', 'total_withdrawn', 'total_deposited', 'tasks_completed',
        'referral_code', 'referred_by', 'kyc_status', 'checkin_streak',
        'last_checkin_at', 'last_login_at',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'mobile_verified_at' => 'datetime',
        'last_checkin_at' => 'datetime',
        'last_login_at' => 'datetime',
        'balance' => 'float',
        'pending_balance' => 'float',
        'bonus_balance' => 'float',
        'referral_balance' => 'float',
        'total_earned' => 'float',
        'total_withdrawn' => 'float',
        'total_deposited' => 'float',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'customer';
    }

    public function isWorker(): bool
    {
        return $this->role === 'user';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isEmailVerified(): bool
    {
        return $this->email_verified_at !== null;
    }

    public function walletAddresses()
    {
        return $this->hasMany(WalletAddress::class);
    }

    public function availableBalance(): float
    {
        return round($this->balance + $this->bonus_balance + $this->referral_balance, 2);
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar && file_exists(public_path('storage/' . $this->avatar))) {
            return asset('storage/' . $this->avatar);
        }
        return 'https://api.dicebear.com/7.x/initials/svg?seed=' . urlencode($this->name);
    }

    public function taskSubmissions()
    {
        return $this->hasMany(TaskSubmission::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function deposits()
    {
        return $this->hasMany(Deposit::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function referrals()
    {
        return $this->hasMany(Referral::class, 'user_id');
    }

    public function referredUsers()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public function kycs()
    {
        return $this->hasMany(Kyc::class);
    }

    public function checkins()
    {
        return $this->hasMany(DailyCheckin::class);
    }
}
