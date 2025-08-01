<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Services\DeviceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
            'intended' => session('url.intended'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request, DeviceService $deviceService): RedirectResponse|JsonResponse
    {
        if(
            !User::where('email', $request->email)->exists()
        ) {
            if ($request->expectsJson()) {
                return response()->json([
                    'errors' => ['email' => ['Email is not registered.']]
                ], 422);
            }
            return back()->withErrors([
                'email' => 'Email is not registered.',
            ]);
        }

        if(
            $foundUser = User::where('email', $request->email)->first()
        ) {
            if (!\Hash::check($request->password, $foundUser->password)) {
                if ($request->expectsJson()) {
                    return response()->json([
                        'errors' => ['password' => ['Password is incorrect. Please try again.']]
                    ], 422);
                }
                return back()->withErrors([
                    'password' => 'Password is incorrect. Please try again.',
                ]);
            }
        }

        $request->authenticate();

        // Store old session ID before regeneration
        $oldSessionId = $request->session()->getId();

        $request->session()->regenerate();

        // Track user device after successful login
        $deviceService->trackUserDevice(Auth::user(), $request);

        if (session()->has('saved_form_data'))
        {
            return redirect()->route('transaction.create')
                            ->with('form_data', session()->pull('saved_form_data'));
        }

        // Clear any problematic intended URLs (like API endpoints)
        $intendedUrl = session('url.intended');
        if ($intendedUrl && (str_contains($intendedUrl, '/api/') || str_contains($intendedUrl, '/auth/'))) {
            \Log::info('Clearing problematic intended URL', ['url' => $intendedUrl]);
            session()->forget('url.intended');
        }

        // If it's an AJAX request, return JSON with redirect URL
        if ($request->expectsJson()) {
            $redirectUrl = session('url.intended') ?: RouteServiceProvider::HOME;
            return response()->json([
                'success' => true,
                'redirect' => $redirectUrl
            ]);
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse|JsonResponse
    {
        \Log::info('Logout requested', [
            'user_id' => Auth::id(),
            'session_id' => $request->session()->getId()
        ]);

        // Logout the user if they are authenticated
        if (Auth::check()) {
            Auth::guard('web')->logout();
        }

        // Always invalidate and regenerate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        \Log::info('Logout completed, redirecting to login');

        // If it's an AJAX request, return JSON with redirect URL
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'redirect' => route('login')
            ]);
        }

        // Use a regular redirect instead of Inertia::location for logout
        return redirect()->route('login');
    }
}
