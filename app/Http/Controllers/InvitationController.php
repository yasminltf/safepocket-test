<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\InviteUserRequest;
use App\Models\Invitation;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\InviteUserMail;
use Inertia\Inertia;
use Illuminate\Http\RedirectResponse;

class InvitationController extends Controller
{
    public function store(InviteUserRequest $request): RedirectResponse
    {
        $user = Auth::user();

        $token = Str::uuid()->toString();

        // check for existing invitation
        $existingInvitation = Invitation::where('email', $request->validated('email'))->where('expires_at', '<', now())->first();
        if ($existingInvitation) {
            return back()->with('status', 'invitation-already-sent');
        }

        $invitation = Invitation::create([
            'inviter_user_id' => $user->id,
            'email' => $request->validated('email'),
            'token' => $token,
            'sent_at' => now(),
            'expires_at' => now()->addDays(14),
        ]);

        Mail::to($invitation->email)->send(new InviteUserMail($invitation));

        return back()->with('status', 'invitation-sent');
    }

    public function accept(Request $request, string $token): RedirectResponse
    {
        $invitation = Invitation::where('token', $token)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->first();

        if (!$invitation) {
            return redirect()->route('login')->with('status', 'invalid-invitation');
        }

        // Save token in session to apply after login/registration
        session(['referral_token' => $invitation->token]);

        return redirect()->route('login');
    }
}
