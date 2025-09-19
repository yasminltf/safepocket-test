<?php

namespace App\Http\Middleware;

use App\Models\UserDevice;
use App\Services\DeviceService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

class CheckDeviceStatus
{
    protected DeviceService $deviceService;

    public function __construct(DeviceService $deviceService)
    {
        $this->deviceService = $deviceService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only check for authenticated users
        if (Auth::check()) {
            $user = Auth::user();
            $cookieName = "device_id_{$user->id}";
            $deviceId = $request->cookie($cookieName);

            if ($deviceId) {
                // Check if the current device exists and is active
                $device = UserDevice::where('user_id', $user->id)
                    ->where('device_id', $deviceId)
                    ->first();

                // Only log out if device exists but is explicitly marked as inactive
                // (meaning it was terminated by the user)
                // Don't log out if device doesn't exist (might be a new login)
                if ($device && $device->is_active === false) {
                    // Device has been terminated, log out the user
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    // Clear the device cookie
                    Cookie::queue(Cookie::forget($cookieName));

                    // Redirect to login with a message
                    if ($request->expectsJson()) {
                        return response()->json([
                            'message' => 'Your device session has been terminated. Please log in again.',
                            'logout' => true
                        ], 401);
                    }

                    return redirect()->route('login')->with('status', 'device-terminated');
                }
            }
        }

        return $next($request);
    }
}
