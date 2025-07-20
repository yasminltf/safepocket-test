<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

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
} 