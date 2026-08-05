<?php

namespace App\Http\Controllers;

use App\Models\LoginLog;
use App\Models\OtpVerification;
use App\Models\User;
use App\Services\OtpService;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectUserRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Please enter your email or mobile number.',
        ]);

        $login = trim($credentials['login']);
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';

        $user = User::where($field, $login)->first();

        $this->logAttempt($login, $user ? $user->id : null, 'failed');

        if ($user && Hash::check($credentials['password'], $user->password)) {
            if ($user->status === 'banned' || $user->status === 'suspended') {
                return back()->withErrors(['login' => "Your account is {$user->status}. Please contact support."])->onlyInput('login');
            }

            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();
            $user->last_login_at = now();
            $user->save();

            $this->logAttempt($login, $user->id, 'success');

            return $this->redirectUserRole($user)->with('success', 'Welcome back, ' . $user->name . '!');
        }

        return back()->withErrors(['login' => 'The provided credentials do not match our records.'])
            ->onlyInput('login');
    }

    public function showRegister(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectUserRole(Auth::user());
        }
        return view('auth.register', ['ref' => $request->query('ref')]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users'],
            'mobile' => ['nullable', 'string', 'regex:/^[0-9+\- ]{8,15}$/', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'referral_code' => ['nullable', 'string', 'max:12'],
        ], [
            'email.unique' => 'This email is already registered.',
            'mobile.unique' => 'This mobile number is already registered.',
            'email.required' => 'Provide an email or mobile number.',
        ]);

        if (!$request->filled('email') && !$request->filled('mobile')) {
            return back()->withErrors(['email' => 'Please provide an email or mobile number to register.'])
                ->withInput($request->except('password'));
        }

        $referredBy = null;
        if ($request->filled('referral_code')) {
            $referrer = User::where('referral_code', Str::upper($request->referral_code))->first();
            if (!$referrer) {
                return back()->withErrors(['referral_code' => 'Invalid referral code.'])->withInput($request->except('password'));
            }
            $referredBy = $referrer->id;
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'status' => 'active',
            'referral_code' => $this->uniqueReferralCode(),
            'referred_by' => $referredBy,
        ]);

        if ($referredBy) {
            app(WalletService::class)->paySignupBonus($user);
        }

        // OTP verification step before allowing login.
        $identifier = $request->filled('email') ? $user->email : $user->mobile;
        $otpService = app(OtpService::class);
        $otp = $otpService->send($identifier, 'register');

        session(['pending_verify' => ['user_id' => $user->id, 'identifier' => $identifier]]);

        return redirect()->route('verify.otp')
            ->with('success', 'Account created! Verify your ' . (filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile') . ' to continue.')
            ->with('demo_otp', $otp['code']);
    }

    public function showRegisterCustomer(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectUserRole(Auth::user());
        }
        return view('auth.register-customer');
    }

    public function registerCustomer(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'company' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', 'unique:users'],
            'mobile' => ['nullable', 'string', 'regex:/^[0-9+\- ]{8,15}$/', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (!$request->filled('email') && !$request->filled('mobile')) {
            return back()->withErrors(['email' => 'Please provide an email or mobile number to register.'])
                ->withInput($request->except('password'));
        }

        $user = User::create([
            'name' => $request->name,
            'company' => $request->company,
            'email' => $request->email,
            'mobile' => $request->mobile,
            'password' => Hash::make($request->password),
            'role' => 'customer',
            'status' => 'pending',
            'referral_code' => $this->uniqueReferralCode(),
        ]);

        $identifier = $request->filled('email') ? $user->email : $user->mobile;
        $otp = app(OtpService::class)->send($identifier, 'register');

        session(['pending_verify' => ['user_id' => $user->id, 'identifier' => $identifier, 'customer_pending' => true]]);

        return redirect()->route('verify.otp')
            ->with('success', 'Advertiser account created! Verify your ' . (filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile') . ' to continue.')
            ->with('demo_otp', $otp['code']);
    }

    public function showOtpPage(Request $request)
    {
        if (!session('pending_verify')) {
            return redirect()->route('login');
        }
        return view('auth.verify-otp', ['demo_otp' => session('demo_otp')]);
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'identifier' => ['required', 'string'],
            'purpose' => ['required', 'in:login,password_reset'],
        ]);

        $identifier = trim($request->identifier);
        $otpService = app(OtpService::class);

        try {
            $otp = $otpService->send($identifier, $request->purpose);
        } catch (\Exception $e) {
            return back()->withErrors(['identifier' => $e->getMessage()]);
        }

        session(['pending_verify' => ['identifier' => $identifier, 'purpose' => $request->purpose]]);

        return redirect()->route('verify.otp')
            ->with('success', 'Verification code sent to ' . $identifier . '.')
            ->with('demo_otp', $otp['code']);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'max:6'],
        ]);

        $pending = session('pending_verify');
        if (!$pending) {
            return back()->withErrors(['code' => 'Session expired. Please request a new code.']);
        }

        $otpService = app(OtpService::class);
        $identifier = $pending['identifier'];
        $purpose = $pending['purpose'] ?? 'register';

        if (!$otpService->verify($identifier, $purpose, $request->code)) {
            return back()->withErrors(['code' => 'Invalid or expired verification code.']);
        }

        // Handle register flow
        if (!empty($pending['user_id'])) {
            $user = User::find($pending['user_id']);
            if ($user) {
                if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
                    $user->email_verified_at = now();
                } else {
                    $user->mobile_verified_at = now();
                }
                $user->save();

                Auth::login($user);
                $request->session()->forget('pending_verify');
                return $this->redirectUserRole($user)->with('success', 'Account verified! Welcome to SAFA.');
            }
        }

        // Handle forgot password flow
        if ($purpose === 'password_reset') {
            return redirect()->route('password.reset')->with('success', 'Code verified. Set a new password.');
        }

        // Handle login flow: find user by identifier and log in
        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
        $user = User::where($field, $identifier)->first();
        if (!$user) {
            return back()->withErrors(['code' => 'No account found for this ' . ($field === 'email' ? 'email' : 'mobile') . '.']);
        }

        Auth::login($user);
        $request->session()->forget('pending_verify');

        return $this->redirectUserRole($user)->with('success', 'Logged in successfully!');
    }

    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate([
            'identifier' => ['required', 'string'],
        ]);

        $identifier = trim($request->identifier);
        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
        $user = User::where($field, $identifier)->first();

        if (!$user) {
            return back()->withErrors(['identifier' => 'No account found for this ' . $field . '.']);
        }

        $otp = app(OtpService::class)->send($identifier, 'password_reset');
        session(['pending_verify' => ['identifier' => $identifier, 'purpose' => 'password_reset']]);

        return redirect()->route('verify.otp')
            ->with('success', 'A password reset code has been sent to ' . $identifier . '.')
            ->with('demo_otp', $otp['code']);
    }

    public function showReset()
    {
        if (!session('pending_verify') || (session('pending_verify.purpose') ?? null) !== 'password_reset') {
            return redirect()->route('login');
        }
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $pending = session('pending_verify');
        $identifier = $pending['identifier'] ?? null;

        if (!$identifier) {
            return redirect()->route('login')->withErrors(['password' => 'Session expired.']);
        }

        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'mobile';
        $user = User::where($field, $identifier)->first();

        if (!$user) {
            return redirect()->route('login')->withErrors(['password' => 'Account not found.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        $request->session()->forget('pending_verify');

        return redirect()->route('login')->with('success', 'Password reset successfully. Please log in.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been logged out.');
    }

    private function redirectUserRole(User $user)
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        if ($user->isCustomer()) {
            return redirect()->route('customer.dashboard');
        }
        return redirect()->route('user.dashboard');
    }

    private function uniqueReferralCode(): string
    {
        do {
            $code = strtoupper(Str::random(7));
        } while (User::where('referral_code', $code)->exists());
        return $code;
    }

    private function logAttempt(?string $login, ?int $userId, string $status): void
    {
        LoginLog::create([
            'user_id' => $userId,
            'email' => $login,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'status' => $status,
            'login_at' => now(),
        ]);
    }
}
