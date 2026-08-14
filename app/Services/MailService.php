<?php

namespace App\Services;

use App\Mail\SafMail;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

/**
 * Centralized transactional email dispatcher. Every notification email in the
 * app routes through here. Swapping the SMTP driver (config/mail.php + .env)
 * needs no change to this class.
 */
class MailService
{
    public function sendOtp(User $user, string $code, string $purpose): void
    {
        $purposeLabel = [
            'register' => 'Registration',
            'login' => 'Sign in',
            'password_reset' => 'Password Reset',
            'withdraw' => 'Withdrawal',
            'email_change' => 'Email Change',
            'wallet_change' => 'Wallet Address Change',
            'delete_account' => 'Account Deletion',
            'security' => 'Security',
        ][$purpose] ?? ucwords(str_replace('_', ' ', $purpose));

        $expiresMin = (int) setting('otp_lifetime', 10);

        $mail = new SafMail(
            "Your $purposeLabel verification code",
            $user->name,
            [
                "We received a request to <strong>$purposeLabel</strong> your account.",
                'Use the following one-time password (OTP) to complete the verification. It is valid for <strong>' . $expiresMin . ' minutes</strong>.',
                '###OTP###',
            ]
        );

        $this->send($mail, $user, ['otpCode' => $code]);
    }

    public function sendNotification(User $user, string $subject, string $message, ?string $actionText = null, ?string $actionUrl = null): void
    {
        $mail = new SafMail($subject, $user->name, [$message], $actionText, $actionUrl);
        $this->send($mail, $user, ['otpCode' => '']);
    }

    protected function send(SafMail $mail, User $user, array $with): void
    {
        try {
            Mail::to($user->email)->send($mail->with($with));
        } catch (\Throwable $e) {
            // Never let a mail delivery failure break the user-facing flow
            // (e.g. registration OTP). The code is still available in the
            // application log for development.
            logger()->warning('Email delivery failed for ' . $user->email . ': ' . $e->getMessage());
        }
    }
}