<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Please log in to access this page.');
        }

        $user = Auth::user();

        if ($user->status === 'banned' || $user->status === 'suspended') {
            Auth::logout();
            return redirect()->route('login')->with('error', "Your account is {$user->status}. Please contact support.");
        }

        if (!empty($roles) && !in_array($user->role, $roles)) {
            abort(403, 'Unauthorized access: You do not have permission to view this section.');
        }

        if ($user->status === 'pending') {
            return redirect()->route('customer.pending')
                ->with('error', 'Your advertiser account is awaiting admin approval.');
        }

        return $next($request);
    }
}
