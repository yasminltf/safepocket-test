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
            // Only store intended URL if it's not an API endpoint or auth route
            $fullUrl = $request->fullUrl();
            if (!$this->isExcludedUrl($fullUrl)) {
                session()->put('url.intended', $fullUrl);
            }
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

        // List of routes to exclude from intended URL capture (API endpoints, etc.)
        $excludedRoutes = [
            '/api/',
            '/auth/',
            '/login',
            '/register',
            '/signup',
            '/forgot-password',
            '/reset-password',
            '/email/verify',
            '/logout',
        ];

        $currentPath = $request->path();

        // First check if this is an excluded route
        foreach ($excludedRoutes as $route) {
            if (str_starts_with($currentPath, trim($route, '/'))) {
                return false;
            }
        }

        // Then check if the current path starts with any protected route
        foreach ($protectedRoutes as $route) {
            if (str_starts_with($currentPath, trim($route, '/'))) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if the URL should be excluded from intended URL storage
     */
    private function isExcludedUrl(string $url): bool
    {
        $excludedPatterns = [
            '/api/',
            '/auth/',
            '/login',
            '/register',
            '/signup',
            '/forgot-password',
            '/reset-password',
            '/email/verify',
        ];

        foreach ($excludedPatterns as $pattern) {
            if (str_contains($url, $pattern)) {
                return true;
            }
        }

        return false;
    }
} 