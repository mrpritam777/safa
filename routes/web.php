<?php

use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CmsController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DepositController as AdminDepositController;
use App\Http\Controllers\Admin\KycController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SecurityLogController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubmissionController;
use App\Http\Controllers\Admin\TaskController as AdminTaskController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WithdrawalController as AdminWithdrawalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Customer\AnalyticsController as CustomerAnalyticsController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\NotificationController as CustomerNotificationController;
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\Customer\SubmissionController as CustomerSubmissionController;
use App\Http\Controllers\Customer\TaskController as CustomerTaskController;
use App\Http\Controllers\Customer\WalletController as CustomerWalletController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LeaderboardController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\RewardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\WalletAddressController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/page/{page:slug}', [HomeController::class, 'page'])->name('cms.page');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::get('/tasks/my', [TaskController::class, 'mySubmissions'])->middleware('auth')->name('tasks.my');
Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
Route::get('/leaderboard', [LeaderboardController::class, 'index'])->name('leaderboard');

/*
|--------------------------------------------------------------------------
| Guest Routes (Auth)
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login')->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
    Route::get('/register/customer', [AuthController::class, 'showRegisterCustomer'])->name('register.customer');
    Route::post('/register/customer', [AuthController::class, 'registerCustomer'])->name('register.customer.submit');
    Route::post('/otp/send', [AuthController::class, 'sendOtp'])->middleware('throttle:otp')->name('otp.send');
    Route::get('/verify/otp', [AuthController::class, 'showOtpPage'])->name('verify.otp');
    Route::post('/verify/otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:otp')->name('verify.otp.submit');
    Route::get('/forgot-password', [AuthController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
    Route::get('/reset-password', [AuthController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'session.timeout:60'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('user.dashboard');

    Route::post('/task/{task}/submit', [TaskController::class, 'submit'])->name('tasks.submit');

    Route::get('/wallet', [WalletController::class, 'index'])->name('user.wallet');
    Route::post('/deposit', [WalletController::class, 'deposit'])->name('user.deposit');
    Route::post('/withdraw', [WalletController::class, 'withdraw'])->name('user.withdraw');
    Route::post('/withdraw/otp', [WalletController::class, 'sendWithdrawOtp'])->name('user.withdraw.otp');

    Route::get('/wallet/addresses', [WalletAddressController::class, 'index'])->name('user.wallet.addresses');
    Route::post('/wallet/addresses', [WalletAddressController::class, 'store'])->name('user.wallet.addresses.store');
    Route::post('/wallet/addresses/otp', [WalletAddressController::class, 'sendOtp'])->name('user.wallet.addresses.otp');
    Route::post('/wallet/addresses/{address}/default', [WalletAddressController::class, 'makeDefault'])->name('user.wallet.addresses.default');
    Route::delete('/wallet/addresses/{address}', [WalletAddressController::class, 'destroy'])->name('user.wallet.addresses.destroy');

    Route::get('/referrals', [ReferralController::class, 'index'])->name('user.referrals');

    Route::get('/rewards', [RewardController::class, 'index'])->name('user.rewards');
    Route::post('/rewards/checkin', [RewardController::class, 'checkin'])->name('user.checkin');
    Route::post('/rewards/spin', [RewardController::class, 'spin'])->name('user.spin');
    Route::post('/rewards/lucky-box', [RewardController::class, 'luckyBox'])->name('user.lucky-box');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('user.notifications');
    Route::get('/notifications/unread', [NotificationController::class, 'unreadCount'])->name('user.notifications.unread');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('user.notifications.read-all');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('user.notifications.read');

    Route::get('/profile', [ProfileController::class, 'show'])->name('user.profile');
    Route::post('/profile', [ProfileController::class, 'update'])->name('user.profile.update');
    Route::post('/profile/password', [ProfileController::class, 'changePassword'])->name('user.profile.password');
    Route::get('/kyc', [ProfileController::class, 'kyc'])->name('user.kyc');
    Route::post('/kyc', [ProfileController::class, 'submitKyc'])->name('user.kyc.submit');
});

/*
|--------------------------------------------------------------------------
| Customer (Advertiser) Routes
|--------------------------------------------------------------------------
*/

Route::get('/customer/pending', [CustomerDashboardController::class, 'pending'])->middleware('auth')->name('customer.pending');

Route::prefix('customer')->name('customer.')->middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/', [CustomerDashboardController::class, 'index'])->name('dashboard');

    Route::get('/tasks', [CustomerTaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [CustomerTaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [CustomerTaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [CustomerTaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [CustomerTaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [CustomerTaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/tasks/{task}/pause', [CustomerTaskController::class, 'pause'])->name('tasks.pause');
    Route::post('/tasks/{task}/resume', [CustomerTaskController::class, 'resume'])->name('tasks.resume');
    Route::post('/tasks/{task}/duplicate', [CustomerTaskController::class, 'duplicate'])->name('tasks.duplicate');
    Route::post('/tasks/{task}/budget', [CustomerTaskController::class, 'increaseBudget'])->name('tasks.budget');
    Route::post('/tasks/{task}/workers', [CustomerTaskController::class, 'increaseWorkers'])->name('tasks.workers');
    Route::get('/tasks/{task}/invoice', [CustomerTaskController::class, 'invoice'])->name('tasks.invoice');
    Route::get('/tasks/{task}', [CustomerTaskController::class, 'show'])->name('tasks.show');

    Route::get('/submissions', [CustomerSubmissionController::class, 'index'])->name('submissions.index');
    Route::post('/submissions/{submission}/approve', [CustomerSubmissionController::class, 'approve'])->name('submissions.approve');
    Route::post('/submissions/{submission}/reject', [CustomerSubmissionController::class, 'reject'])->name('submissions.reject');
    Route::post('/submissions/{submission}/resubmit', [CustomerSubmissionController::class, 'resubmit'])->name('submissions.resubmit');

    Route::get('/wallet', [CustomerWalletController::class, 'index'])->name('wallet');
    Route::post('/wallet/deposit', [CustomerWalletController::class, 'deposit'])->name('deposit');
    Route::get('/wallet/invoice/{deposit}', [CustomerWalletController::class, 'invoice'])->name('deposit.invoice');

    Route::get('/analytics', [CustomerAnalyticsController::class, 'index'])->name('analytics');

    Route::get('/notifications', [CustomerNotificationController::class, 'index'])->name('notifications');
    Route::get('/notifications/unread', [CustomerNotificationController::class, 'unreadCount'])->name('notifications.unread');
    Route::post('/notifications/read-all', [CustomerNotificationController::class, 'markAllRead'])->name('notifications.read-all');
    Route::post('/notifications/{id}/read', [CustomerNotificationController::class, 'markRead'])->name('notifications.read');

    Route::get('/profile', [CustomerProfileController::class, 'show'])->name('profile');
    Route::post('/profile', [CustomerProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [CustomerProfileController::class, 'changePassword'])->name('profile.password');
    Route::get('/kyc', [CustomerProfileController::class, 'kyc'])->name('kyc');
    Route::post('/kyc', [CustomerProfileController::class, 'submitKyc'])->name('kyc.submit');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users/create', [UserController::class, 'create'])->name('users.store');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/status', [UserController::class, 'toggleStatus'])->name('users.status');
    Route::post('/users/{user}/balance', [UserController::class, 'adjustBalance'])->name('users.balance');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::post('/customers/{customer}/approve', [CustomerController::class, 'approve'])->name('customers.approve');
    Route::post('/customers/{customer}/suspend', [CustomerController::class, 'suspend'])->name('customers.suspend');
    Route::post('/customers/{customer}/activate', [CustomerController::class, 'activate'])->name('customers.activate');

    Route::get('/tasks', [AdminTaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/create', [AdminTaskController::class, 'create'])->name('tasks.create');
    Route::post('/tasks', [AdminTaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks/{task}/edit', [AdminTaskController::class, 'edit'])->name('tasks.edit');
    Route::put('/tasks/{task}', [AdminTaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}', [AdminTaskController::class, 'destroy'])->name('tasks.destroy');
    Route::post('/tasks/{task}/approve', [AdminTaskController::class, 'approve'])->name('tasks.approve');
    Route::post('/tasks/{task}/reject', [AdminTaskController::class, 'reject'])->name('tasks.reject');
    Route::post('/tasks/{task}/refund', [CustomerController::class, 'refundTask'])->name('tasks.refund');

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::post('/categories/{category}/toggle', [CategoryController::class, 'toggleStatus'])->name('categories.toggle');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/submissions', [SubmissionController::class, 'index'])->name('submissions.index');
    Route::post('/submissions/{submission}/approve', [SubmissionController::class, 'approve'])->name('submissions.approve');
    Route::post('/submissions/{submission}/reject', [SubmissionController::class, 'reject'])->name('submissions.reject');

    Route::get('/deposits', [AdminDepositController::class, 'index'])->name('deposits.index');
    Route::post('/deposits/{deposit}/approve', [AdminDepositController::class, 'approve'])->name('deposits.approve');
    Route::post('/deposits/{deposit}/reject', [AdminDepositController::class, 'reject'])->name('deposits.reject');

    Route::get('/withdrawals', [AdminWithdrawalController::class, 'index'])->name('withdrawals.index');
    Route::post('/withdrawals/{withdrawal}/approve', [AdminWithdrawalController::class, 'approve'])->name('withdrawals.approve');
    Route::post('/withdrawals/{withdrawal}/process', [AdminWithdrawalController::class, 'process'])->name('withdrawals.process');
    Route::post('/withdrawals/{withdrawal}/complete', [AdminWithdrawalController::class, 'complete'])->name('withdrawals.complete');
    Route::post('/withdrawals/{withdrawal}/reject', [AdminWithdrawalController::class, 'reject'])->name('withdrawals.reject');

    Route::get('/kyc', [KycController::class, 'index'])->name('kyc.index');
    Route::post('/kyc/{kyc}/approve', [KycController::class, 'approve'])->name('kyc.approve');
    Route::post('/kyc/{kyc}/reject', [KycController::class, 'reject'])->name('kyc.reject');

    Route::get('/coupons', [CouponController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [CouponController::class, 'store'])->name('coupons.store');
    Route::put('/coupons/{coupon}', [CouponController::class, 'update'])->name('coupons.update');
    Route::post('/coupons/{coupon}/toggle', [CouponController::class, 'toggleStatus'])->name('coupons.toggle');
    Route::delete('/coupons/{coupon}', [CouponController::class, 'destroy'])->name('coupons.destroy');

    Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');
    Route::post('/banners', [BannerController::class, 'store'])->name('banners.store');
    Route::post('/banners/{banner}', [BannerController::class, 'update'])->name('banners.update');
    Route::post('/banners/{banner}/toggle', [BannerController::class, 'toggleStatus'])->name('banners.toggle');
    Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->name('banners.destroy');

    Route::get('/cms', [CmsController::class, 'index'])->name('cms.index');
    Route::post('/cms', [CmsController::class, 'store'])->name('cms.store');
    Route::put('/cms/{page}', [CmsController::class, 'update'])->name('cms.update');
    Route::delete('/cms/{page}', [CmsController::class, 'destroy'])->name('cms.destroy');

    Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/send', [AdminNotificationController::class, 'send'])->name('notifications.send');
    Route::delete('/notifications/{notification}', [AdminNotificationController::class, 'destroy'])->name('notifications.destroy');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/{group}', [SettingController::class, 'save'])->name('settings.save');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

    Route::get('/security-logs', [SecurityLogController::class, 'index'])->name('security-logs');
});
