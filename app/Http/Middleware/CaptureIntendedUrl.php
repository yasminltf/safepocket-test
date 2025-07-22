<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CaptureIntendedUrl
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // If user is not authenticated and trying to access a protected route
        if (!Auth::check() && $this->isProtectedRoute($request)) {
            // Store the intended URL in the session
            session()->put('url.intended', $request->fullUrl());
        }

        return $next($request);
    }

    /**
     * Check if the current route requires authentication
     */
    private function isProtectedRoute(Request $request): bool
    {
        // List of routes that require authentication
        $protectedRoutes = [
            '/dashboard',
            '/wallet',
            '/transaction',
            '/profile',
            '/chat',
            '/support',
        ];

        $currentPath = $request->path();

        // Check if the current path starts with any protected route
        foreach ($protectedRoutes as $route) {
            if (str_starts_with($currentPath, trim($route, '/'))) {
                return true;
            }
        }

        return false;
    }
} 