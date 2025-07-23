<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckVerificationLevel
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $requiredLevel = 'starter'): Response
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Authentication required'
            ], 401);
        }

        $user = Auth::user();
        $userLevel = $user->user_level;

        // Define level hierarchy
        $levels = [
            'starter' => 1,
            'intermediate' => 2,
            'advanced' => 3,
            'trusted_merchant' => 4
        ];

        $userLevelValue = $levels[$userLevel] ?? 0;
        $requiredLevelValue = $levels[$requiredLevel] ?? 0;

        if ($userLevelValue < $requiredLevelValue) {
            return response()->json([
                'success' => false,
                'message' => "This action requires {$requiredLevel} verification level. Your current level: {$userLevel}"
            ], 403);
        }

        return $next($request);
    }
}
