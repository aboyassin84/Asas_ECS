<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->status === 'inactive' && ! \App\Support\Impersonation::active()) {
            Auth::logout();

            return redirect()->route('login')->with('error', 'حسابك غير نشط، تواصل مع الإدارة.');
        }

        return $next($request);
    }
}
