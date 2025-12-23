<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Services\DeviceService;
use App\Traits\HandlesGoogleTwoFactorTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;
use App\Mail\VerifyEmailLinkMail;
use Inertia\Response;
use App\Models\Invitation;
use PragmaRX\Google2FA\Google2FA;

class AuthenticatedSessionController extends Controller
{
    use HandlesGoogleTwoFactorTrait;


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

            // Check if email is verified
            if (!$foundUser->hasVerifiedEmail()) {
                // Generate verification URL
                $verificationUrl = URL::temporarySignedRoute(
                    'email.verify',
                    now()->addMinutes(60),
                    ['id' => $foundUser->id, 'hash' => sha1($foundUser->email)]
                );

                // Determine locale
                $allowedLanguages = ['en', 'et', 'ru', 'lv', 'lt'];
                $chosenLocale = in_array($request->language, $allowedLanguages, true)
                    ? $request->language
                    : ($foundUser->locale ?? 'en');

                // Send verification email
                try {
                    Mail::to($foundUser->email)->send(new VerifyEmailLinkMail($foundUser, $verificationUrl, $chosenLocale));
                } catch (\Exception $e) {
                    \Log::error('Failed to send verification email during login: ' . $e->getMessage());
                }

                // Return response to show verification message
                if ($request->expectsJson()) {
                    return response()->json([
                        'status' => 'verification-link-sent',
                        'email' => $foundUser->email,
                        'message' => 'Please verify your email before logging in. A verification link has been sent to your email.'
                    ], 403);
                }

                return Inertia::render('Auth/Login', [
                    'status' => 'verification-link-sent',
                    'email' => $foundUser->email,
                    'activeTab' => 'signup'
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
        if ($response = $this->checkTwoFactorRedirect($user, $request)) {

            return $response;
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
        if (!session('login_2fa_user_id')) {
            return redirect()->route('login');
        }

        return Inertia::render('Auth/Google2FactorVerification', [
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
            'code'     => ['required', 'string', 'size:6'],
            'language' => ['sometimes', 'string', 'in:en,et,ru,lv,lt'],
        ]);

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

        $google2fa = new Google2FA();

        $secret = $user->google2fa?->google2fa_secret;

        if (!$secret) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'invalid secret key.'
                ], 419);
            }

            return back()->withErrors([
                'code' => 'invalid secret key.',
            ]);
        }

        $valid = $google2fa->verifyKey($secret, $request->code);


        if (!$valid) {

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Invalid verification code. Please try again.'
                ], 422);
            }

            return back()->withErrors([
                'code' => 'Invalid verification code. Please try again.',
            ]);
        }

        // Login the user
        Auth::login($user);

        // Update user's language preference if provided (for 2FA flow)
        if ($request->has('language') && in_array($request->language, ['en', 'et', 'ru', 'lv', 'lt'])) {
            $user->update(['locale' => $request->language]);
            app()->setLocale($request->language);
            session()->put('locale', $request->language);
        }

        // Clear the 2FA session data
        session()->forget(['login_2fa_user_id', 'login_2fa_email']);

        // Track user device
        $deviceService = app(DeviceService::class);
        $deviceService->trackUserDevice($user, $request);

        \Log::info('Login 2FA successful', [
            'user_id' => $user->id,
            'email'   => $user->email
        ]);

        // If it's an AJAX request, return JSON with redirect URL
        if ($request->expectsJson()) {
            $redirectUrl = session('url.intended') ?: RouteServiceProvider::HOME;
            return response()->json([
                'success'  => true,
                'redirect' => $redirectUrl
            ]);
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }
}
