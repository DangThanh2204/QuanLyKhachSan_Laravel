<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;

class SessionTimeout
{
    // Thời gian timeout (phút)
    protected $timeout = 15; // 15 phút

    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $lastActivity = Session::get('lastActivityTime');
            $now = Carbon::now()->timestamp;

            if ($lastActivity && ($now - $lastActivity) > ($this->timeout * 60)) {
                Auth::logout();
                Session::flush();
                return redirect('/login')->withErrors(['login' => 'Phiên làm việc đã hết hạn, vui lòng đăng nhập lại.']);
            }

            Session::put('lastActivityTime', $now);
        }

        return $next($request);
    }
}
