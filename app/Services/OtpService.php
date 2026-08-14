<?php

namespace App\Services;

use App\Models\OtpVerification;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\RateLimiter;

class OtpService
{
    /** Resend cooldown in seconds. */
    protected int $resendAfter = 60;

    public function __construct(private array $config = [])
    {
        $this->config = [
            'digits' => (int) setting('otp_digits', 6),
            'lifetime_minutes' => (int) setting('otp_lifetime', 10),
            'max_attempts' => 5,
        ];
    }

    /**
     * Generate and store an OTP for an email, then email it to the user.
     */
    public function send(string $identifier, string $purpose, ?User $user = null): array
    {
        $throttleKey = 'otp:' . $purpose . ':' . $identifier;
        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            throw new Exception("Too many OTP requests. Please try again in " . ceil($seconds / 60) . " minute(s).");
        }
        RateLimiter::hit($throttleKey, 120);

        // Enforce 60-second resend cooldown against the most recent active OTP.
        $last = OtpVerification::where('identifier', $identifier)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->orderByDesc('id')
            ->first();

        if ($last && $last->created_at->addSeconds($this->resendAfter)->isFuture()) {
            $wait = $last->created_at->addSeconds($this->resendAfter)->diffInSeconds(now());
            throw new Exception("Please wait " . max(1, $wait) . " second(s) before requesting a new code.");
        }

        OtpVerification::where('identifier', $identifier)
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        $code = str_pad((string) random_int(0, (int) str_repeat('9', $this->config['digits'])), $this->config['digits'], '0', STR_PAD_LEFT);

        OtpVerification::create([
            'identifier' => $identifier,
            'purpose' => $purpose,
            'code' => $code,
            'expires_at' => now()->addMinutes($this->config['lifetime_minutes']),
        ]);

        logger("OTP for {$identifier} ({$purpose}): {$code}");

        if ($user) {
            app(MailService::class)->sendOtp($user, $code, $purpose);
        }

        return ['code' => $code, 'expires_in' => $this->config['lifetime_minutes'] * 60];
    }

    /**
     * Verify a submitted OTP. Invalidates the code on success.
     */
    public function verify(string $identifier, string $purpose, string $code): bool
    {
        $record = OtpVerification::where('identifier', $identifier)
            ->where('purpose', $purpose)
            ->where('code', $code)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (!$record) {
            return false;
        }

        $record->used_at = now();
        $record->save();

        return true;
    }
}