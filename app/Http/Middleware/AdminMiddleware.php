<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check if user has admin role or is super admin
        $user = Auth::user();

        // Check if user can access admin panel (same logic as canAccessPanel method)
        if (!in_array($user->email, [
            'skhammari@safepocket.eu',
            'admin@safepocket.eu',
            'support@safepocket.eu'
        ])) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        return $next($request);
    }
}
