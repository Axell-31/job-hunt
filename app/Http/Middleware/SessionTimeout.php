<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class SessionTimeout
{
    public function handle($request, Closure $next)
    {
        $timeout = 600; // 10 minutes
        $lastActivity = Session::get('last_activity');

        if ($lastActivity && (now()->timestamp - strtotime($lastActivity)) > $timeout) {
            Auth::logout(); // ✅ clear and more explicit
            Session::flush();

            return redirect('/login')->withErrors([
                'session' => 'Session expired, please log in again.'
            ]);
        }

        Session::put('last_activity', now());
        return $next($request);
    }
}
