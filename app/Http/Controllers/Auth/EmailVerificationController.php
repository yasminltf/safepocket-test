<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;

class EmailVerificationController extends Controller
{
    /**
     * Verify the user's email address
     */
    public function verify(Request $request, $id, $hash)
    {
        $user = User::findOrFail($id);

        // Check if the hash matches
        if (!hash_equals(sha1($user->email), $hash)) {
            return Inertia::render('Auth/EmailVerification', [
                'status' => 'error',
                'message' => 'Invalid verification link.'
            ]);
        }

        // Check if email is already verified
        if ($user->email_verified_at) {
            return Inertia::render('Auth/EmailVerification', [
                'status' => 'already_verified',
                'message' => 'Your email is already verified.'
            ]);
        }

        // Mark email as verified
        $user->email_verified_at = now();
        $user->save();

        return Inertia::render('Auth/EmailVerification', [
            'status' => 'success',
            'message' => 'Your email has been verified successfully!',
            'email' => $user->email
        ]);
    }

    public function sendCode(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
        ]);

        $user = $request->user();
        $code = rand(100000, 999999);

        // Store code in cache for 10 minutes
        Cache::put("email_verification:{$user->id}", [
            'code' => $code,
            'email' => $request->email,
        ], now()->addMinutes(10));

        // Send mail
        Mail::raw("Your login verification code is: {$code}\n\nThis code will expire in 10 minutes.", function($message) use ($request) {
            $message->to($request->email)->subject('Login Verification Code - SafePocket');
        });

        return back()->with('success', 'Verification code sent to your email.');
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $user = $request->user();
        $data = Cache::get("email_verification:{$user->id}");

        if (!$data || $data['code'] != $request->code) {
            return back()->withErrors(['code' => 'Invalid or expired verification code.']);
        }

        // Update user email and mark verified
        $user->update([
            'email' => $data['email'],
            'email_verified_at' => now(),
        ]);

        // Clear cache
        Cache::forget("email_verification:{$user->id}");

        return redirect('/profile')->with('success', 'Email verified successfully.');
    }
}
