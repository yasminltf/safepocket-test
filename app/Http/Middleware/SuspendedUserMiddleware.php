<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuspendedUserMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return $next($request);
        }

        // Check if user is suspended
        if (!$user->isSuspended()) {
            return $next($request);
        }

        // Allowlist: support routes (index, create, store, show, update, reply), and API support messages
        $routeName = $request->route()?->getName();
        $path = '/'.ltrim($request->path(), '/');

        $allowedRouteNamePrefixes = [
            'support.',           // web support routes
            'api.support.',       // api support endpoints
        ];

        $allowedExactRouteNames = [
            'forgot-pin-ticket',  // existing support-related ticket route
            'logout',             // allow logging out
        ];

        $allowedPathPrefixes = [
            '/support',           // any support pages
            '/api/support',       // api support endpoints
        ];

        $isAllowedByName = false;
        if ($routeName) {
            foreach ($allowedRouteNamePrefixes as $prefix) {
                if (str_starts_with($routeName, $prefix)) {
                    $isAllowedByName = true;
                    break;
                }
            }
            if (in_array($routeName, $allowedExactRouteNames, true)) {
                $isAllowedByName = true;
            }
        }

        $isAllowedByPath = false;
        foreach ($allowedPathPrefixes as $prefix) {
            if (str_starts_with($path, $prefix)) {
                $isAllowedByPath = true;
                break;
            }
        }

        if ($isAllowedByName || $isAllowedByPath) {
            return $next($request);
        }

        // Block and redirect suspended users to support index with a message
        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Your account is suspended. You can only access Support.'
            ], 403);
        }

        return redirect()->route('support.index')
            ->with('message', 'Your account is suspended. You can only access Support pages.');
    }
}


