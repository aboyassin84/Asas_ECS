<?php

namespace App\Http\Middleware;

use App\Support\Impersonation;
use Closure;
use Illuminate\Http\Request;

class ImpersonationReadOnly
{
    public function handle(Request $request, Closure $next)
    {
        $route = optional($request->route())->getName();
        if (in_array($route, ['impersonation.stop', 'impersonation.start'], true)) {
            return $next($request);
        }

        if (! Impersonation::active()) {
            return $next($request);
        }

        if (in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true)) {
            return $next($request);
        }

        if ($request->has('draw') && $request->has('columns')) {
            return $next($request);
        }

        return $this->deny($request);
    }

    private function deny(Request $request)
    {
        $message = 'وضع التقمص للعرض فقط. التنقل متاح، والحفظ والتعديل والإرسال غير مسموح.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => false,
                'success' => false,
                'message' => $message,
            ], 403);
        }

        return redirect()->back()->with('error', $message);
    }
}
