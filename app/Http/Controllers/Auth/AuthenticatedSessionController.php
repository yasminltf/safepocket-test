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
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\Invitation;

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
            // Check if user is suspended
            // if ($foundUser->isSuspended()) {
            //     if ($request->expectsJson()) {
            //         return response()->json([
            //             'errors' => ['email' => ['Your account has been suspended. Please contact support for assistance.']]
            //         ], 422);
            //     }
            //     return redirect()->route('login')->with('status', 'account-suspended');
            // }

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

        $user = Auth::user();

        // Apply referral if a valid session token exists and user has no referrer yet
        if (!$user->referred_by_user_id && session()->has('referral_token')) {
            $token = session('referral_token');
            $invitation = Invitation::where('token', $token)->first();
            if ($invitation && (!$invitation->expires_at || $invitation->expires_at->isFuture())) {
                $user->referred_by_user_id = $invitation->inviter_user_id;
                $user->save();
                $invitation->accepted_at = now();
                $invitation->accepted_user_id = $user->id;
                $invitation->save();
            }
            session()->forget('referral_token');
        }

        // Update user's language preference if provided
        if ($request->has('language') && in_array($request->language, ['en', 'et', 'ru', 'lv', 'lt'])) {
            $user->update(['locale' => $request->language]);
            app()->setLocale($request->language);
            session()->put('locale', $request->language);
        }

        // Check if user has 2FA enabled
        if ($user->two_factor_enabled) {
            // Generate verification code
            $code = (string) mt_rand(100000, 999999);

            // Store code in session with expiration (10 minutes)
            if (session('login_2fa_code') &&
                session('login_2fa_expires') &&
                now()->isBefore(session('login_2fa_expires')))
            {
                session([
                    'login_2fa_code_2' => $code,
                    'login_2fa_expires_2' => now()->addMinutes(10),
                    'login_2fa_user_id_2' => $user->id,
                    'login_2fa_email_2' => $user->email
                ]);

                // Debug logging
                \Log::info('User had a 2fa code and a new Login 2FA Code generated', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'new_code' => $code,
                    'old_code' => session('login_2fa_code'),
                    'code_type' => gettype($code),
                    'new_expires_at' => now()->addMinutes(10),
                    'old_expires_at' => session('login_2fa_expires')
                ]);
            }

            else
            {
                session([
                    'login_2fa_code' => $code,
                    'login_2fa_expires' => now()->addMinutes(10),
                    'login_2fa_user_id' => $user->id,
                    'login_2fa_email' => $user->email
                ]);

                // Debug logging
                \Log::info('Login 2FA Code generated', [
                    'user_id' => $user->id,
                    'email' => $user->email,
                    'code' => $code,
                    'code_type' => gettype($code),
                    'expires_at' => now()->addMinutes(10)
                ]);
            }

            // Send verification code via email
            try {
                Mail::raw("Your login verification code is: {$code}\n\nThis code will expire in 10 minutes.", function($message) use ($user) {
                    $message->to($user->email)
                           ->subject('Login Verification Code - SafePocket');
                });

                \Log::info('Login 2FA verification email sent', [
                    'user_id' => $user->id,
                    'email' => $user->email
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to send login 2FA verification email: ' . $e->getMessage());
                // Continue with login even if email fails
            }

            // Logout the user temporarily
            Auth::logout();

            // Redirect to 2FA verification page
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'redirect' => route('login.2fa')
                ]);
            }

            return redirect()->route('login.2fa');
        }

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

        // Update user's language preference if provided (for 2FA flow)
        if ($request->has('language') && in_array($request->language, ['en', 'et', 'ru', 'lv', 'lt'])) {
            $user->update(['locale' => $request->language]);
            app()->setLocale($request->language);
            session()->put('locale', $request->language);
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

    /**
     * Display the 2FA verification view.
     */
    public function show2FA(): Response
    {
        // Check if we have 2FA session data
        if (!session('login_2fa_code') || !session('login_2fa_email')) {
            return redirect()->route('login');
        }

        return Inertia::render('Auth/TwoFactorVerification', [
            'email' => session('login_2fa_email'),
        ]);
    }

    public function regenerate2FA(Request $request)
    {
        if (!session('login_2fa_user_id'))
        {
            \Log::error('user id does not exist in session while regenerating 2fa code');

            return \response()->json(status: 404);
        }

        \Log::info('regenerating 2fa code');

        // Generate verification code
        $code = (string) mt_rand(100000, 999999);
        $user = User::find(session('login_2fa_user_id'));

        \Log::info('regenerating 2fa code for user id '.$user->id);

        // Store code in session with expiration (10 minutes)
        if (session('login_2fa_code') &&
            session('login_2fa_expires') &&
            now()->isBefore(session('login_2fa_expires')))
        {
            session([
                'login_2fa_code_2' => $code,
                'login_2fa_expires_2' => now()->addMinutes(10),
                'login_2fa_user_id_2' => $user->id,
                'login_2fa_email_2' => $user->email
            ]);

            // Debug logging
            \Log::info('User had a 2fa code and a new Login 2FA Code generated', [
                'user_id' => $user->id,
                'email' => $user->email,
                'new_code' => $code,
                'old_code' => session('login_2fa_code'),
                'code_type' => gettype($code),
                'new_expires_at' => now()->addMinutes(10),
                'old_expires_at' => session('login_2fa_expires')
            ]);
        }

        else
        {
            session([
                'login_2fa_code' => $code,
                'login_2fa_expires' => now()->addMinutes(10),
                'login_2fa_user_id' => $user->id,
                'login_2fa_email' => $user->email
            ]);

            // Debug logging
            \Log::info('Login 2FA Code generated', [
                'user_id' => $user->id,
                'email' => $user->email,
                'code' => $code,
                'code_type' => gettype($code),
                'expires_at' => now()->addMinutes(10)
            ]);
        }

        // Send verification code via email
        try {
            Mail::raw("Your login verification code is: {$code}\n\nThis code will expire in 10 minutes.", function($message) use ($user) {
                $message->to($user->email)
                    ->subject('Login Verification Code - SafePocket');
            });

            \Log::info('Login 2FA verification email sent', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to send login 2FA verification email: ' . $e->getMessage());
            // Continue with login even if email fails
        }

        return response()->json();
    }

    /**
     * Handle 2FA verification during login.
     */
    public function verify2FA(Request $request): RedirectResponse|JsonResponse
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
            'language' => ['sometimes', 'string', 'in:en,et,ru,lv,lt'],
        ]);

        // Debug logging
        \Log::info('Login 2FA Verification attempt', [
            'provided_code' => $request->code,
            'session_code' => session('login_2fa_code'),
            'session_expires' => session('login_2fa_expires'),
            'session_user_id' => session('login_2fa_user_id'),
            'session_email' => session('login_2fa_email'),
            'current_time' => now(),
            'code_expired' => session('login_2fa_expires') ? now()->isAfter(session('login_2fa_expires')) : true
        ]);

        $validCodes = [];

        // Check code 1
        if (session('login_2fa_code') &&
            session('login_2fa_expires') &&
            now()->isBefore(session('login_2fa_expires')))
        {
            $validCodes[1] = (string) session('login_2fa_code');
        } else {
            \Log::warning('Login 2FA code 1 expired or missing', [
                'has_code_1'   => !empty(session('login_2fa_code')),
                'has_expires_1'=> !empty(session('login_2fa_expires')),
                'is_expired_1' => session('login_2fa_expires') ? now()->isAfter(session('login_2fa_expires')) : true,
            ]);
        }

        // Check code 2
        if (session('login_2fa_code_2') &&
            session('login_2fa_expires_2') &&
            now()->isBefore(session('login_2fa_expires_2')))
        {
            $validCodes[2] = (string) session('login_2fa_code_2');
        } else {
            \Log::warning('Login 2FA code 2 expired or missing', [
                'has_code_2'   => !empty(session('login_2fa_code_2')),
                'has_expires_2'=> !empty(session('login_2fa_expires_2')),
                'is_expired_2' => session('login_2fa_expires_2') ? now()->isAfter(session('login_2fa_expires_2')) : true,
            ]);
        }

        // If no codes are valid at all
        if (empty($validCodes)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Verification code has expired. Please login again.'
                ], 422);
            }

            return back()->withErrors([
                'code' => 'Verification code has expired. Please login again.',
            ]);
        }

        // Verify the code - convert both to strings for comparison
        $providedCode = (string) $request->code;

        if (!in_array($providedCode, $validCodes)) {
            \Log::warning('Login 2FA Code mismatch', [
                'provided_code' => $providedCode,
                'session_code_1' => $validCodes[1] ?? 'undefined',
                'session_code_2' => $validCodes[2] ?? 'undefined',
                'provided_type' => gettype($request->code),
                'session_type' => gettype(session('login_2fa_code'))
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Invalid verification code. Please try again.'
                ], 422);
            }

            return back()->withErrors([
                'code' => 'Invalid verification code. Please try again.',
            ]);
        }

        // Get user and login
        $user = User::find(session('login_2fa_user_id'));
        if (!$user) {
            \Log::error('Login 2FA user not found', [
                'session_user_id' => session('login_2fa_user_id')
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'User not found. Please login again.'
                ], 422);
            }

            return redirect()->route('login')->withErrors([
                'email' => 'User not found. Please login again.',
            ]);
        }

        // Check if user is suspended
        // if ($user->isSuspended()) {
        //     \Log::warning('Suspended user attempted 2FA login', [
        //         'user_id' => $user->id,
        //         'email' => $user->email
        //     ]);

        //     if ($request->expectsJson()) {
        //         return response()->json([
        //             'message' => 'Your account has been suspended. Please contact support for assistance.'
        //         ], 422);
        //     }

        //     return redirect()->route('login')->with('status', 'account-suspended');
        // }

        // Login the user
        Auth::login($user);

        // Update user's language preference if provided (for 2FA flow)
        if ($request->has('language') && in_array($request->language, ['en', 'et', 'ru', 'lv', 'lt'])) {
            $user->update(['locale' => $request->language]);
            app()->setLocale($request->language);
            session()->put('locale', $request->language);
        }

        // Clear the 2FA session data
        session()->forget(['login_2fa_code', 'login_2fa_expires', 'login_2fa_user_id', 'login_2fa_email']);

        // Track user device
        $deviceService = app(DeviceService::class);
        $deviceService->trackUserDevice($user, $request);

        \Log::info('Login 2FA successful', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);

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
}
