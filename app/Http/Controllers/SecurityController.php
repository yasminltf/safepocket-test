<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Mail;
use Inertia\Inertia;

class SecurityController extends Controller
{
    public function showPassword()
    {
        return Inertia::render('Profile/Password');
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
        $request->validate([
            'old_password' => ['required', 'current_password'],
            'new_password' => ['required', Password::defaults(), 'confirmed'],
            'new_password_confirmation' => ['required'],
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => 'Password updated successfully']);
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

        return redirect()->route('profile.security')->with('message', 'PIN set successfully');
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