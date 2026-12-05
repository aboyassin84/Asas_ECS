<?php

namespace App\Http\Middleware;

use App\Support\Impersonation;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        $route = optional($request->route())->getName();
        if (in_array($route, ['impersonation.start', 'impersonation.stop'], true)) {
            return $next($request);
        }

        if (Impersonation::active()) {
            return $next($request);
        }

        if (Auth::check() && Auth::user()->status === 'inactive') {
            Auth::logout();

            return redirect()->route('login')->with('error', 'حسابك غير نشط، تواصل مع الإدارة.');
        }

        return $next($request);
    }
}
