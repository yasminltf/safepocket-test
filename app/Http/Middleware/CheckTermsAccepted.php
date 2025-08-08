<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckTermsAccepted
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only check for authenticated users
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();
        $currentTermsVersion = '2025-07-31'; // Current terms version

        // Check if user has accepted the current version of terms
        if (!$user->terms_accepted_at || $user->terms_version !== $currentTermsVersion) {
            // Allow access to terms page and logout
            if ($request->routeIs('terms.show') || $request->routeIs('terms.accept') || $request->routeIs('logout')) {
                return $next($request);
            }

            // Redirect to terms acceptance page
            return redirect()->route('terms.show');
        }

        return $next($request);
    }
}
