<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\DeviceService;
use App\Traits\HandlesGoogleTwoFactorTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Mail;
use App\Mail\SocialLoginNotificationMail;
use App\Models\Invitation;

class SocialiteController extends Controller
{
    use HandlesGoogleTwoFactorTrait;

    /**
     * Redirect the user to the Google authentication page.
     *
     * @return \Illuminate\Http\Response
     */
    public function redirectToGoogle()
    {
        Log::info('Redirecting to Google OAuth');
        try {
            // Store intended URL if provided
            if (request()->has('intended')) {
                session()->put('url.intended', request('intended'));
            }

            // Store language preference if provided
            if (request()->has('language') && in_array(request('language'), ['en', 'et', 'ru', 'lv', 'lt'])) {
                session()->put('social_login_language', request('language'));
            }

            return Socialite::driver('google')->redirect();
        } catch (\Exception $e) {
            Log::error('Error redirecting to Google: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Error redirecting to Google: ' . $e->getMessage());
        }
    }

    /**
     * Obtain the user information from Google.
     *
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse
     */
    public function handleGoogleCallback(DeviceService $deviceService)
    {
        Log::info('Handling Google callback');
        try {
            $googleUser = Socialite::driver('google')->user();
            Log::info('Google user retrieved', ['email' => $googleUser->getEmail()]);

            // Check if user already exists with this Google ID
            $user = User::where('google_id', $googleUser->getId())->first();
            $isFirstLogin = false;

            // If not found with Google ID, try to find by email
            if (!$user) {
                $user = User::where('email', $googleUser->getEmail())->first();

                if ($user) {
                    Log::info('Updating existing user with Google info', ['user_id' => $user->id]);
                    // Update existing user with Google info
                    $user->update([
                        'google_id' => $googleUser->getId(),
                        'avatar' => $googleUser->getAvatar(),
                        'social_provider' => 'google',
                        'email_verified_at' => now(), // Google accounts are already verified
                        'name' => $googleUser->getName(),
                    ]);

                    // This is a first-time Google login for existing email user
                    $isFirstLogin = true;
                } else {
                    Log::info('Creating new user from Google info', ['email' => $googleUser->getEmail()]);
                    // Generate a username from the email
                    $username = explode('@', $googleUser->getEmail())[0];
                    // Make sure username is unique
                    $baseUsername = $username;
                    $i = 1;
                    while (User::where('username', $username)->exists()) {
                        $username = $baseUsername . $i;
                        $i++;
                    }

                    // Create a new user
                    $user = User::create([
                        'name' => $googleUser->getName(),
                        'username' => $username,
                        'email' => $googleUser->getEmail(),
                        'password' => Hash::make(Str::random(24)),
                        'email_verified_at' => now(), // Google accounts are already verified
                        'google_id' => $googleUser->getId(),
                        'avatar' => $googleUser->getAvatar(),
                        'social_provider' => 'google',
                        'level' => 'starter',
                    ]);

                    // This is a brand new user created via Google
                    $isFirstLogin = true;
                }
            } else {
                Log::info('Found existing user with Google ID', ['user_id' => $user->id]);
                Log::info('Updating existing user with Google info', ['user_id' => $user->id]);
                // Update existing user with Google info
                $user->update([
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'social_provider' => 'google',
                    'email_verified_at' => now(), // Google accounts are already verified
                    'name' => $googleUser->getName(),
                ]);

                Log::info($user);

                Log::info('User updated successfully', ['user_id' => $user->id]);
                // This is a returning Google user, not a first login
                $isFirstLogin = false;
            }

            // Check if user is suspended
            // if ($user->isSuspended()) {
            //     Log::warning('Suspended user attempted Google login', [
            //         'user_id' => $user->id,
            //         'email' => $user->email
            //     ]);
            //     return redirect()->route('login')->with('status', 'account-suspended');
            // }

            // Login the user
            Auth::login($user);
            Log::info('User logged in successfully', ['user_id' => $user->id]);

            // Check if user has 2FA enabled
            if ($response = $this->checkTwoFactorRedirect($user)) {

                return $response;
            }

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
                    Log::info('Referral applied for Google login', [
                        'user_id' => $user->id,
                        'referrer_id' => $invitation->inviter_user_id,
                        'invitation_id' => $invitation->id
                    ]);
                }
                session()->forget('referral_token');
            }

            // Apply language preference if stored during redirect
            $storedLanguage = session('social_login_language');
            if ($storedLanguage && in_array($storedLanguage, ['en', 'et', 'ru', 'lv', 'lt'])) {
                $user->update(['locale' => $storedLanguage]);
                app()->setLocale($storedLanguage);
                session()->put('locale', $storedLanguage);
                session()->forget('social_login_language'); // Clear after use
                Log::info('Applied stored language preference for Google login', ['user_id' => $user->id, 'language' => $storedLanguage]);
            }

            // Send email notification for first-time Google login
            if ($isFirstLogin) {
                try {
                    Mail::to($user->email)->send(new SocialLoginNotificationMail($user, 'google', true));
                    Log::info('Google login notification email sent', ['user_id' => $user->id, 'email' => $user->email]);
                } catch (\Exception $e) {
                    Log::error('Failed to send Google login notification email', [
                        'user_id' => $user->id,
                        'email' => $user->email,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Track user device after successful login
            $deviceService->trackUserDevice($user, request());

            // Clear any problematic intended URLs (like API endpoints)
            $intendedUrl = session('url.intended');
            if ($intendedUrl && (str_contains($intendedUrl, '/api/') || str_contains($intendedUrl, '/auth/'))) {
                Log::info('Clearing problematic intended URL', ['url' => $intendedUrl]);
                session()->forget('url.intended');
            }

            // Redirect to intended URL or dashboard
            return redirect()->intended(route('dashboard'));

        } catch (\Exception $e) {
            Log::error('Error in Google callback: ' . $e->getMessage());
            // If there's an error, redirect back with error message
            return redirect()->route('login')->with('error', 'Google authentication failed: ' . $e->getMessage());
        }
    }


    /**
     * Redirect the user to Facebook authentication page.
     */
    public function redirectToFacebook()
    {
        Log::info('Redirecting to Facebook OAuth');
        try {
            // Store language preference if provided
            if (request()->has('language') && in_array(request('language'), ['en', 'et', 'ru', 'lv', 'lt'])) {
                session()->put('social_login_language', request('language'));
            }

            return Socialite::driver('facebook')->fields([
                'name',
                'first_name',
                'last_name',
                'email',
                'gender',
                'verified'
            ])->scopes(['email'])->redirect();

        } catch (\Exception $e) {
            Log::error('Error redirecting to Facebook: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Error redirecting to Facebook: ' . $e->getMessage());
        }
    }

    /**
     * Handle Facebook callback.
     */
    public function handleFacebookCallback(DeviceService $deviceService)
    {
        Log::info('Handling Facebook callback');
        try {
            $facebookUser = Socialite::driver('facebook')
                ->fields(['name', 'email', 'picture'])
                ->user();

            Log::info('Facebook user retrieved', ['data' => $facebookUser]);

            $email = $facebookUser->getEmail();

            // Case 1: Existing Facebook user by ID
            $user = User::where('facebook_id', $facebookUser->getId())->first();
            $isFirstLoginFacebook = false;

            $facebookData = [
                'facebook_id' => $facebookUser->getId(),
                'avatar' => $facebookUser->getAvatar(),
                'social_provider' => 'facebook',
                'name' => $facebookUser->getName(),
                'facebook_token' => $facebookUser->token,
                'facebook_refresh_token' => $facebookUser->refreshToken ?? null,
            ];

            if (!$user) {
                // Case 2: User exists by email already
                if ($email && $existingUser = User::where('email', $email)->first()) {
                    Log::info('Updating existing user with Facebook info', ['user_id' => $existingUser->id]);
                    $existingUser->update($facebookData);
                    $user = $existingUser;
                    $isFirstLoginFacebook = true;

                } else {
                    // Case 3: No existing user → register
                    if (!$email) {
                        // No email from Facebook → generate temporary placeholder
                        $email = $facebookUser->getId() . '@facebook.local';
                    }

                    Log::info('User registered via facebook without providing email',
                        ['email' => $email, 'facebook_id' => $facebookUser->getId()]);
                    Log::info('Creating new user from Facebook info', ['email' => $email]);

                    $username = $email ? explode('@', $email)[0] : 'fbuser' . $facebookUser->getId();
                    $baseUsername = $username;
                    $i = 1;
                    while (User::where('username', $username)->exists()) {
                        $username = $baseUsername . $i;
                        $i++;
                    }

                    $user = User::create(array_merge($facebookData, [
                        'username' => $username,
                        'email' => $email,
                        'email_verified_at' => now(),
                        'password' => Hash::make(Str::random(24)),
                        'level' => 'starter',
                    ]));

                    $isFirstLoginFacebook = true;

                    // If email is placeholder, mark flag so frontend can notify user
                    if (str_ends_with($email, '@facebook.local')) {
                        session()->flash('missing_email', true);
                    }
                }
            } else {
                Log::info('Found existing user with Facebook ID', ['user_id' => $user->id]);
                $user->update($facebookData);
                $isFirstLoginFacebook = false;
            }

            // Check if user is suspended
            // if ($user->isSuspended()) {
            //     Log::warning('Suspended user attempted Facebook login', [
            //         'user_id' => $user->id,
            //         'email' => $user->email
            //     ]);
            //     return redirect()->route('login')->with('status', 'account-suspended');
            // }

            Auth::login($user);
            Log::info('User logged in successfully via Facebook', ['user_id' => $user->id]);

            // Check if user has 2FA enabled
            if ($response = $this->checkTwoFactorRedirect($user)) {

                return $response;
            }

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
                    Log::info('Referral applied for Facebook login', [
                        'user_id' => $user->id,
                        'referrer_id' => $invitation->inviter_user_id,
                        'invitation_id' => $invitation->id
                    ]);
                }
                session()->forget('referral_token');
            }

            // Send email notification for first-time Facebook login
            if ($isFirstLoginFacebook) {
                try {
                    Mail::to($user->email)->send(new SocialLoginNotificationMail($user, 'facebook', true));
                    Log::info('Facebook login notification email sent', ['user_id' => $user->id, 'email' => $user->email]);
                } catch (\Exception $e) {
                    Log::error('Failed to send Facebook login notification email', [
                        'user_id' => $user->id,
                        'email' => $user->email,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Apply language preference if stored during redirect
            $storedLanguage = session('social_login_language');
            if ($storedLanguage && in_array($storedLanguage, ['en', 'et', 'ru', 'lv', 'lt'])) {
                $user->update(['locale' => $storedLanguage]);
                app()->setLocale($storedLanguage);
                session()->put('locale', $storedLanguage);
                session()->forget('social_login_language'); // Clear after use
                Log::info('Applied stored language preference for Facebook login', ['user_id' => $user->id, 'language' => $storedLanguage]);
            }

            $deviceService->trackUserDevice($user, request());

            // Clear any problematic intended URLs (like API endpoints)
            $intendedUrl = session('url.intended');
            if ($intendedUrl && (str_contains($intendedUrl, '/api/') || str_contains($intendedUrl, '/auth/'))) {
                Log::info('Clearing problematic intended URL', ['url' => $intendedUrl]);
                session()->forget('url.intended');
            }

            return redirect()->intended(route('dashboard'));

        } catch (\Exception $e) {
            Log::error('Error in Facebook callback: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Facebook authentication failed: ' . $e->getMessage());
        }
    }
}
