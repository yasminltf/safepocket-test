<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Traits\MessageHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordChanged;
use Inertia\Inertia;

class SecurityController extends Controller
{
    use MessageHelper;
    public function showPassword()
    {
        $user = Auth::user();
        
        // Check if user has a password (either native password or social user who set a password)
        // A user has a password if they have a password hash, regardless of social provider
        $hasPassword = !empty($user->password);
        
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
        // Check if user has a password (either native password or social user who set a password)
        $hasPassword = !empty($user->password);
        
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
            'message' => $this->getMessage(Auth::user(), $hasPassword ? 'passwordUpdatedSuccessfully' : 'passwordCreatedSuccessfully')
        ]);
    }



    public function enable2FA(Request $request)
    {
        $user = Auth::user();
        
        // Generate verification code
        $code = (string) mt_rand(100000, 999999);
        
        // Store code in session with expiration (10 minutes)
        session([
            '2fa_code' => $code,
            '2fa_code_expires' => now()->addMinutes(10),
            '2fa_user_id' => $user->id
        ]);
        
        // Debug logging
        \Log::info('2FA Code generated', [
            'user_id' => $user->id,
            'code' => $code,
            'code_type' => gettype($code),
            'expires_at' => now()->addMinutes(10)
        ]);
        
        // Send verification code via email
        try {
            Mail::raw("Your 2-step verification code is: {$code}\n\nThis code will expire in 10 minutes.", function($message) use ($user) {
                $message->to($user->email)
                       ->subject('2-Step Verification Code - SafePocket');
            });
            
            \Log::info('2FA verification email sent', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to send 2FA verification email: ' . $e->getMessage());
            return response()->json([
                'message' => $this->getMessage(Auth::user(), 'failedToSendVerificationCode')
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => $this->getMessage(Auth::user(), 'verificationCodeSentSuccessfully')
        ]);
    }

    public function verify2FA(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $user = Auth::user();
        
        // Debug logging
        \Log::info('2FA Verification attempt', [
            'user_id' => $user->id,
            'provided_code' => $request->code,
            'session_code' => session('2fa_code'),
            'session_expires' => session('2fa_code_expires'),
            'session_user_id' => session('2fa_user_id'),
            'current_time' => now(),
            'code_expired' => session('2fa_code_expires') ? now()->isAfter(session('2fa_code_expires')) : true
        ]);
        
        // Check if code exists and hasn't expired
        if (!session('2fa_code') || 
            !session('2fa_code_expires') || 
            now()->isAfter(session('2fa_code_expires')) ||
            session('2fa_user_id') !== $user->id) {
            return response()->json([
                'message' => $this->getMessage(Auth::user(), 'verificationCodeExpiredOrInvalid')
            ], 422);
        }

        // Verify the code - convert both to strings for comparison
        $providedCode = (string) $request->code;
        $sessionCode = (string) session('2fa_code');
        
        if ($providedCode !== $sessionCode) {
            \Log::warning('2FA Code mismatch', [
                'provided_code' => $providedCode,
                'session_code' => $sessionCode,
                'provided_type' => gettype($request->code),
                'session_type' => gettype(session('2fa_code'))
            ]);
            
            return response()->json([
                'message' => $this->getMessage(Auth::user(), 'invalidVerificationCodeTryAgain')
            ], 422);
        }

        // Enable 2FA for the user
        $user->two_factor_enabled = true;
        $user->save();

        // Clear the session data
        session()->forget(['2fa_code', '2fa_code_expires', '2fa_user_id']);

        \Log::info('2FA enabled successfully for user', ['user_id' => $user->id]);

        return response()->json([
            'success' => true,
            'message' => $this->getMessage(Auth::user(), 'twoStepVerificationEnabledSuccessfully')
        ]);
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
            'message' => $this->getMessage(Auth::user(), 'pinSetSuccessfully')
        ]);
    }

    public function validatePin(Request $request)
    {
        $request->validate([
            'pin' => ['required', 'string', 'size:4', 'regex:/^[0-9]+$/'],
        ]);

        $user = Auth::user();
        if (Hash::check($request->pin, $user->pin)) {
            return response()->json(['message' => $this->getMessage(Auth::user(), 'pinValidatedSuccessfully')]);
        }

        return response()->json(['message' => $this->getMessage(Auth::user(), 'invalidPin')], 422);
    }

    public function createForgotPinTicket(Request $request)
    {
        // TODO: Implement actual ticket creation logic
        // For now, just return success response
        return response()->json(['message' => $this->getMessage(Auth::user(), 'supportTicketCreatedSuccessfully')]);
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