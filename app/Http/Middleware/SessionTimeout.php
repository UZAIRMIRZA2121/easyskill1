<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class SessionTimeout
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Determine timeout based on role
            if ($user->role == 1) {
                $timeout = 1800; // 30 minutes for admin
            } else {
                $timeout = 7200; // 2 hours for user
            }

            $lastActivity = Session::get('lastActivityTime');
            $currentTime = now()->timestamp;

            if ($lastActivity && ($currentTime - $lastActivity > $timeout)) {
                // Timeout exceeded
                $user->google2fa_secret = null;
                $user->google2fa_enabled = 0;
                $user->save();

                Auth::logout();
                Session::flush();
                return redirect('/login')->withErrors(['Session expired due to inactivity.']);
            }


            // Update activity timestamp
            Session::put('lastActivityTime', $currentTime);
        }

        return $next($request);
    }
}
