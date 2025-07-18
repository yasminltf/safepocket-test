<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\BrevoMailService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class EmailVerificationNotificationController extends Controller
{
    /**
     * Send a new email verification notification.
     */
    public function store(Request $request, BrevoMailService $brevoMailService): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('dashboard', absolute: false));
        }

        // Generate verification URL
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $request->user()->id, 'hash' => sha1($request->user()->email)]
        );

        // Send verification email using Brevo API
        $result = $brevoMailService->sendVerificationEmail(
            $request->user()->email,
            $request->user()->name,
            $verificationUrl
        );

        if (!$result['success']) {
            return back()->withErrors(['email' => 'Failed to send verification email. Please try again.']);
        }

        return back()->with('status', 'verification-link-sent');
    }
}
