<?php

namespace App\Http\Controllers;

use App\Traits\MessageHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class TermsController extends Controller
{
    use MessageHelper;
    /**
     * Show the terms and conditions page
     */
    public function show()
    {
        $user = Auth::user();
        $currentTermsVersion = '2025-07-31';

        return Inertia::render('Terms/Accept', [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'termsVersion' => $currentTermsVersion,
            'hasAccepted' => $user->terms_accepted_at && $user->terms_version === $currentTermsVersion,
        ]);
    }

    /**
     * Accept the terms and conditions
     */
    public function accept(Request $request)
    {
        $request->validate([
            'scrolled_to_bottom' => 'required|boolean|accepted',
        ], [
            'scrolled_to_bottom.accepted' => $this->getMessage(Auth::user(), 'mustScrollToBottom'),
        ]);

        $user = Auth::user();
        $currentTermsVersion = '2025-07-31';

        $user->update([
            'terms_accepted_at' => now(),
            'terms_version' => $currentTermsVersion,
        ]);

        // Return JSON response for AJAX requests
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $this->getMessage(Auth::user(), 'termsAcceptedSuccessfully')
            ]);
        }

        // Return redirect for non-AJAX requests
        return redirect()->intended('/dashboard')->with('success', $this->getMessage(Auth::user(), 'termsAcceptedSuccessfully'));
    }
}
