<?php


namespace App\Traits;

use Illuminate\Support\Facades\Auth;

trait HandlesGoogleTwoFactorTrait
{
    protected function checkTwoFactorRedirect($user, $request = null): \Illuminate\Http\JsonResponse|\Illuminate\Http\RedirectResponse|null
    {
        if (method_exists($user, 'google2faEnabled') && $user->google2faEnabled()) {
            session([
                'login_2fa_user_id' => $user->id,
                'login_2fa_email'   => $user->email,
            ]);

            // Logout the user temporarily
            Auth::logout();

            // Redirect to 2FA verification page
            if ($request && $request->expectsJson()) {
                return response()->json([
                    'success'  => true,
                    'redirect' => route('login.2fa'),
                ]);
            }

            return redirect()->route('login.2fa');
        }

        return null;
    }
}
