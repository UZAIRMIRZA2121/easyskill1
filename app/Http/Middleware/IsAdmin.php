<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle($request, Closure $next)
    {
        // $allowedIps = [
        //     '39.36.212.190', // Replace with your allowed IPs
        //     '127.0.0.1',
        //     '::1' // localhost (IPv6)
        // ];

        // $userIp = $request->ip();

        // // Block if IP not in the allowed list
        // if (!in_array($userIp, $allowedIps)) {
        //     Auth::logout(); // Log out the user
        //     return redirect()->route('login.page');
        // }


        if (Auth::user() && in_array(Auth::user()->role, [1, 2, 3, 4])) {
            return $next($request);
        } else {
            return redirect()->route('login.page');
        }
    }
}
