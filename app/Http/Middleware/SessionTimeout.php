<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionTimeout
{
    /**
     * Handle an incoming request and expire the session after inactivity.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  int  $timeoutMinutes
     * @return mixed
     */
    public function handle(Request $request, Closure $next, $timeoutMinutes = 60)
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $lastActivity = session('last_activity');

        if ($lastActivity && (time() - $lastActivity > ($timeoutMinutes * 60))) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('error', 'Your session has expired. Please log in again.');
        }

        session(['last_activity' => time()]);

        return $next($request);
    }
}
