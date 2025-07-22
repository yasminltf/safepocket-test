<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\DeviceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class SocialiteController extends Controller
{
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
            
            return Socialite::driver('google')->redirect();
        } catch (\Exception $e) {
            Log::error('Error redirecting to Google: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Error redirecting to Google: ' . $e->getMessage());
        }
    }

    /**
     * Obtain the user information from Google.
     *
     * @return \Illuminate\Http\Response
     */
    public function handleGoogleCallback(DeviceService $deviceService)
    {
        Log::info('Handling Google callback');
        try {
            $googleUser = Socialite::driver('google')->user();
            Log::info('Google user retrieved', ['email' => $googleUser->getEmail()]);

            // Check if user already exists with this Google ID
            $user = User::where('google_id', $googleUser->getId())->first();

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
            }

            // Login the user
            Auth::login($user);
            Log::info('User logged in successfully', ['user_id' => $user->id]);

            // Track user device after successful login
            $deviceService->trackUserDevice($user, request());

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
            // Store intended URL if provided
            if (request()->has('intended')) {
                session()->put('url.intended', request('intended'));
            }
            
            return Socialite::driver('facebook')->redirect();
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

            Log::info('Facebook user retrieved', ['email' => $facebookUser->getEmail()]);

            $user = User::where('facebook_id', $facebookUser->getId())->first();

            $facebookData = [
                'facebook_id' => $facebookUser->getId(),
                'avatar' => $facebookUser->getAvatar(),
                'social_provider' => 'facebook',
                'email_verified_at' => now(),
                'name' => $facebookUser->getName(),
                'facebook_token' => $facebookUser->token,
                'facebook_refresh_token' => $facebookUser->refreshToken ?? null,
            ];

            if (!$user) {
                $user = User::where('email', $facebookUser->getEmail())->first();

                if ($user) {
                    Log::info('Updating existing user with Facebook info', ['user_id' => $user->id]);
                    $user->update($facebookData);
                } else {
                    Log::info('Creating new user from Facebook info', ['email' => $facebookUser->getEmail()]);

                    $username = explode('@', $facebookUser->getEmail())[0];
                    $baseUsername = $username;
                    $i = 1;
                    while (User::where('username', $username)->exists()) {
                        $username = $baseUsername . $i;
                        $i++;
                    }

                    $user = User::create(array_merge($facebookData, [
                        'username' => $username,
                        'email' => $facebookUser->getEmail(),
                        'password' => Hash::make(Str::random(24)),
                        'level' => 'starter',
                    ]));
                }
            } else {
                Log::info('Found existing user with Facebook ID', ['user_id' => $user->id]);
                $user->update($facebookData);
            }

            Auth::login($user);
            Log::info('User logged in successfully via Facebook', ['user_id' => $user->id]);

            $deviceService->trackUserDevice($user, request());

            return redirect()->intended(route('dashboard'));

        } catch (\Exception $e) {
            Log::error('Error in Facebook callback: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Facebook authentication failed: ' . $e->getMessage());
        }
    }
}
