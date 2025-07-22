<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\BrevoMailService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class SignUpController extends Controller
{
    /**
     * Display the signup view.
     */
    public function create()
    {
        return Inertia::render('Auth/Login', [
            'activeTab' => 'signup'
        ]);
    }

    /**
     * Handle an incoming signup request.
     */
    public function store(Request $request, BrevoMailService $brevoMailService)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'accept_terms' => 'required|accepted',
        ]);

        // Generate a unique token for this signup
        $token = Str::random(64);

        // Store the signup data in cache for 1 hour
        Cache::put("signup_{$token}", [
            'full_name' => $request->full_name,
            'email' => $request->email,
        ], now()->addHour());

        // Generate a signed URL for verification
        $verificationUrl = URL::temporarySignedRoute(
            'signup.verify',
            now()->addMinutes(30),
            ['token' => $token]
        );

        // Send verification email
        $result = $brevoMailService->sendVerificationEmail(
            $request->email,
            $request->full_name,
            $verificationUrl
        );

        if (!$result['success']) {
            return back()->withErrors(['email' => 'Failed to send verification email. Please try again.']);
        }

        // For Inertia requests, return an Inertia response
        return Inertia::render('Auth/Login', [
            'status' => 'verification-link-sent',
            'email' => $request->email,
            'activeTab' => 'signup'
        ]);
    }

    /**
     * Verify the signup token and show the complete signup form.
     */
    public function verify(Request $request, $token)
    {
        $signupData = Cache::get("signup_{$token}");

        if (!$signupData) {
            return redirect()->route('signup')->with('error', 'Invalid or expired verification link.');
        }

        return Inertia::render('Auth/CompleteSignUp', [
            'email' => $signupData['email'],
            'token' => $token,
        ]);
    }

    /**
     * Complete the signup process and create the user.
     */
    public function complete(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'token' => 'required|string',
        ]);

        $signupData = Cache::get("signup_{$request->token}");

        if (!$signupData) {
            return redirect()->route('signup')->with('error', 'Invalid or expired token.');
        }

        // Create the user
        $user = User::create([
            'name' => $signupData['full_name'],
            'email' => $signupData['email'],
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'level' => 'starter',
        ]);

        // Remove the signup data from cache
        Cache::forget("signup_{$request->token}");

        // Log the user in
        Auth::login($user);

        return redirect()->intended(route('dashboard'));
    }
} 