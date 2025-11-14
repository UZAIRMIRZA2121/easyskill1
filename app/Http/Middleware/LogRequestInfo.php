<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class LogRequestInfo
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $ip     = $request->ip();
        $agent  = $request->header('User-Agent');
        $url    = $request->fullUrl();
        $method = $request->method();
        $userId = Auth::check() ? Auth::id() : null; // ✅ Logged-in user ID

        // Prepare log data
        $logData = [
            'user_id'    => $userId,
            'ip'         => $ip,
            'user_agent' => $agent,
            'url'        => $url,
            'method'     => $method,
            'time'       => now()->toDateTimeString(),
        ];

        // --- Log into custom file: storage/logs/req_log.log ---
        Log::channel('req_log')->info(json_encode($logData));

        // --- No DB insert here, will be handled by nightly cron job ---

        return $next($request);
    }
}
