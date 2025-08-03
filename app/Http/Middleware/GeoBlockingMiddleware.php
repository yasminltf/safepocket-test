<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\GeoBlockingSetting;
use Stevebauman\Location\Facades\Location;
use Inertia\Inertia;

class GeoBlockingMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Never block admin routes
        if ($request->is('admin*') || $request->is('filament*')) {
            return $next($request);
        }

        $settings = GeoBlockingSetting::getSettings();

        // If geo-blocking is disabled, allow access
        if (!$settings->isEnabled()) {
            return $next($request);
        }

        $clientIp = $request->ip();

        // Check if IP is whitelisted
        if ($settings->isIpAllowed($clientIp)) {
            return $next($request);
        }

        // Get user's location
        $location = Location::get($clientIp);

        // If we can't determine location, allow access (fail open for development)
        if (!$location || !$location->countryCode) {
            return $next($request);
        }

        // Check if country is allowed
        if ($settings->isCountryAllowed($location->countryCode)) {
            return $next($request);
        }

        // Access denied - show blocked page
        return $this->showBlockedPage($settings);
    }

    /**
     * Show the blocked access page
     */
    private function showBlockedPage(GeoBlockingSetting $settings): Response
    {
        if (request()->expectsJson()) {
            return response()->json([
                'error' => 'Access Denied',
                'message' => $settings->getBlockedMessage(),
            ], 403);
        }

        $response = Inertia::render('BlockedAccess', [
            'message' => $settings->getBlockedMessage(),
        ]);

        return $response->toResponse(request());
    }
}
