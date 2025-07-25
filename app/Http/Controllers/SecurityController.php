<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordChanged;
use Inertia\Inertia;

class SecurityController extends Controller
{
    public function showPassword()
    {
        $user = Auth::user();
        
        // Check if user has a password (not a social login user)
        // Social users have random passwords that they don't know
        $hasPassword = $user->password && !$user->social_provider;
        
        return Inertia::render('Profile/Password', [
            'hasPassword' => $hasPassword,
            'socialProvider' => $user->social_provider,
        ]);
    }

    public function showPinCode()
    {
        $user = Auth::user();
        
        if ($user->pin_enabled) {
            return redirect()->route('profile.security.forgot-pin');
        }

        return Inertia::render('Profile/PinCode');
    }

    public function showForgotPin()
    {
        return Inertia::render('Profile/ForgotPin');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        // Social users have random passwords that they don't know
        $hasPassword = $user->password && !$user->social_provider;
        
        // Different validation rules based on whether user has password or not
        if ($hasPassword) {
            $request->validate([
                'old_password' => ['required', 'current_password'],
                'new_password' => ['required', Password::defaults(), 'confirmed'],
                'new_password_confirmation' => ['required'],
            ]);
        } else {
            $request->validate([
                'new_password' => ['required', Password::defaults(), 'confirmed'],
                'new_password_confirmation' => ['required'],
            ]);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        // Send email notification
        try {
            $isCreating = !$hasPassword;
            Mail::to($user->email)->send(new PasswordChanged($user, $isCreating));
        } catch (\Exception $e) {
            // Log the error but don't fail the password update
            \Log::error('Failed to send password notification email: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => $hasPassword ? 'Password updated successfully' : 'Password created successfully'
        ]);
    }



    public function enable2FA(Request $request)
    {
        $user = Auth::user();
        
        // Generate verification code
        $code = mt_rand(100000, 999999);
        
        // Store code in session
        session(['2fa_code' => $code]);
        
        // TODO: Implement email sending
        // Temporarily disabled until email setup is complete
        /*
        Mail::raw("Your verification code is: {$code}", function($message) use ($user) {
            $message->to($user->email)
                   ->subject('2FA Verification Code');
        });
        */

        $user->two_factor_enabled = true;
        $user->save();

        return redirect()->route('profile.security')->with('message', '2FA enabled successfully');
    }

    public function verify2FA(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string'],
        ]);

        if ($request->code !== session('2fa_code')) {
            return response()->json(['message' => 'Invalid verification code'], 422);
        }

        $user = Auth::user();
        $user->two_factor_enabled = true;
        $user->save();

        session()->forget('2fa_code');

        return response()->json(['message' => '2FA enabled successfully']);
    }

    public function disable2FA(Request $request)
    {
        $user = Auth::user();
        $user->two_factor_enabled = false;
        $user->save();

        return redirect()->route('profile.security')->with('message', '2FA disabled successfully');
    }

    public function setPin(Request $request)
    {
        $request->validate([
            'pin' => ['required', 'string', 'size:4', 'regex:/^[0-9]+$/'],
        ]);

        $user = Auth::user();
        $user->pin = Hash::make($request->pin);
        $user->pin_enabled = true;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'PIN set successfully'
        ]);
    }

    public function validatePin(Request $request)
    {
        $request->validate([
            'pin' => ['required', 'string', 'size:4', 'regex:/^[0-9]+$/'],
        ]);

        $user = Auth::user();
        if (Hash::check($request->pin, $user->pin)) {
            return response()->json(['message' => 'PIN validated successfully']);
        }

        return response()->json(['message' => 'Invalid PIN'], 422);
    }

    public function createForgotPinTicket(Request $request)
    {
        // TODO: Implement actual ticket creation logic
        // For now, just return success response
        return response()->json(['message' => 'Support ticket created successfully']);
    }

    public function index()
    {
        $user = Auth::user();
        
        return Inertia::render('Profile/Security', [
            'twoFactorEnabled' => $user->two_factor_enabled,
            'pinEnabled' => $user->pin_enabled,
            'userEmail' => $user->email,
        ]);
    }
}