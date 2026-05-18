<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class SessionTimeout
{
    protected $timeout = 900;

    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $lastActivity = session('last_activity_time');

            if ($lastActivity && (time() - $lastActivity) > $this->timeout) {
                Auth::logout();
                return redirect('/login')->with('loginError', 'Sesi telah berakhir. Silakan login kembali.');
            }

            session(['last_activity_time' => time()]);
        }

        return $next($request);
    }
}
