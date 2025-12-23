<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Mail\VerifyEmailLinkMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'activeTab' => 'signup'
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|string|lowercase|email|max:255|unique:' . User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'accept_terms' => 'required|accepted',
            'language' => 'sometimes|string|in:en,et,ru,lv,lt',
        ]);

        // Generate a unique username from the email
        $baseUsername = strstr($request->email, '@', true);
        $username = $baseUsername;
        $counter = 1;
        while (User::where('username', $username)->exists()) {
            $username = $baseUsername . $counter;
            $counter++;
        }

        $user = User::create([
            'name' => $request->email, // Use email as name for now
            'email' => $request->email,
            'username' => $username,
            'password' => Hash::make($request->password),
            'user_level' => 'starter', // Set default user level
            'terms_accepted_at' => now(),
            'terms_version' => User::getCurrentTermsVersion(),
            'locale' => $request->language ?? 'en', // Set user's preferred language
        ]);

        // Generate verification URL
        $verificationUrl = URL::temporarySignedRoute(
            'email.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        // Determine locale (request language → session → user → 'en')
        $allowedLanguages = ['en', 'et', 'ru', 'lv', 'lt'];
        $chosenLocale = in_array($request->language, $allowedLanguages, true)
            ? $request->language
            : ($request->session()->get('locale') ?? ($user->locale ?? 'en'));

        // Send verification email using Laravel Mail (SMTP)
        try {
            Mail::to($user->email)->send(new VerifyEmailLinkMail($user, $verificationUrl, $chosenLocale));
        } catch (\Exception $e) {
            // If email sending fails, delete the user and return error
            $user->delete();
            return back()->withErrors(['email' => 'Failed to send verification email. Please try again.']);
        }

        // For Inertia requests, return an Inertia response
        return Inertia::render('Auth/Login', [
            'status' => 'verification-link-sent',
            'email' => $user->email,
            'activeTab' => 'signup'
        ]);
    }

    /**
     * Resend verification email for unauthenticated users.
     */
    public function resendVerification(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email|max:255',
            'language' => 'sometimes|string|in:en,et,ru,lv,lt',
        ]);

        $user = User::where('email', $request->email)->first();

        // If user doesn't exist or is already verified, return generic success
        // (to prevent email enumeration)
        if (! $user || $user->hasVerifiedEmail()) {
            return response()->json([
                'success' => true,
                'message' => 'If the email exists and is unverified, a verification link has been sent.',
            ]);
        }

        // Generate verification URL
        $verificationUrl = URL::temporarySignedRoute(
            'email.verify',
            now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        // Determine locale
        $allowedLanguages = ['en', 'et', 'ru', 'lv', 'lt'];
        $chosenLocale = in_array($request->language, $allowedLanguages, true)
            ? $request->language
            : ($user->locale ?? 'en');

        // Send verification email
        try {
            Mail::to($user->email)->send(new VerifyEmailLinkMail($user, $verificationUrl, $chosenLocale));
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send verification email. Please try again.',
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Verification email sent successfully.',
        ]);
    }
}
