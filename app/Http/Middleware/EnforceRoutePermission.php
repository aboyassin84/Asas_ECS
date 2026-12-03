<?php

namespace App\Http\Middleware;

use App\Support\Permissions\PermissionRegistry;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnforceRoutePermission
{
    public function __construct(private PermissionRegistry $registry)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $route = $request->route();

        if (! $user || ! $route instanceof Route || ! $this->requiresAuth($route)) {
            return $next($request);
        }

        $resolution = $this->registry->resolveRoute($route);

        if ($resolution['type'] === 'public') {
            return $next($request);
        }

        if ($resolution['type'] === 'unmapped') {
            Log::warning('Route without permission mapping', [
                'route' => $route->getName(),
                'uri' => $route->uri(),
                'action' => $route->getActionName(),
                'user_id' => $user->id,
            ]);

            if (PermissionRegistry::isSuperAdmin($user) || ! config('permissions.deny_unmapped', true)) {
                return $next($request);
            }

            return $this->deny($request, 'هذه الصفحة غير مربوطة بأي صلاحية. تواصل مع مدير النظام.');
        }

        $module = $this->registry->module($resolution['module']);
        $actionLabel = $this->registry->actionLabels()[$resolution['effective'] ?? $resolution['action']] ?? $resolution['action'];

        if (! $this->registry->allows($user, $resolution['module'], $resolution['action'])) {
            return $this->deny($request, "ليس لديك صلاحية ({$actionLabel}) في شاشة ({$module['label']}).");
        }

        return $next($request);
    }

    private function requiresAuth(Route $route): bool
    {
        foreach ($route->gatherMiddleware() as $middleware) {
            if (is_string($middleware) && ($middleware === 'auth' || str_starts_with($middleware, 'auth:') || str_contains($middleware, 'Authenticate'))) {
                return true;
            }
        }

        return false;
    }

    private function deny(Request $request, string $message): Response
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['success' => false, 'message' => $message], 403);
        }

        abort(403, $message);
    }
}
