<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PragmaRX\Google2FA\Exceptions\IncompatibleWithGoogleAuthenticatorException;
use PragmaRX\Google2FA\Exceptions\InvalidCharactersException;
use PragmaRX\Google2FA\Exceptions\SecretKeyTooShortException;
use PragmaRX\Google2FAQRCode\Exceptions\MissingQrCodeServiceException;
use PragmaRX\Google2FAQRCode\Google2FA;

class GoogleTwoFactorController extends Controller
{


    /**
     * @throws IncompatibleWithGoogleAuthenticatorException
     * @throws SecretKeyTooShortException
     * @throws InvalidCharactersException|MissingQrCodeServiceException
     */
    public function setup(Request $request)
    {

        $user = $request->user();

        $google2fa = new Google2FA();

        $secretKey = $google2fa->generateSecretKey();

        $user->google2fa()->updateOrCreate([], [
            'google2fa_secret' => $secretKey,
            'is_enabled'       => false,
        ]);

        $QR_Image = $google2fa->getQRCodeInline(
            config('app.name'),
            $user->email,
            $secretKey
        );

        return response()->json([
            'success' => true,
            'qr'      => $QR_Image,
            'secret'  => $secretKey,
        ]);
    }


    /**
     * @throws IncompatibleWithGoogleAuthenticatorException
     * @throws SecretKeyTooShortException
     * @throws InvalidCharactersException
     */
    public function verify(Request $request)
    {

        $request->validate(['code' => 'required|digits:6']);

        $user      = $request->user();
        $google2fa = new Google2FA();

        $secret = $user->google2fa?->google2fa_secret;

        if (!$secret) {
            return response()->json([
                'success' => false,
                'message' => "2FA setup not started",
            ]);
        }

        $valid = $google2fa->verifyKey($secret, $request->code);

        if (!$valid) {

            return response()->json([
                'success' => false,
                'message' => "'Invalid verification code'",
            ]);
        }

        $user->google2fa->update([
            'is_enabled'   => true,
            'activated_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Two-factor authentication enabled.",
        ]);
    }

    public function disable(Request $request): \Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        $google2fa = $user->google2fa;

        if (!$google2fa || !$google2fa->is_enabled) {
            return response()->json([
                'success' => false,
                'message' => 'Two-factor authentication is not enabled.',
            ]);
        }

        $google2fa->update([
            'is_enabled'       => false,
            'google2fa_secret' => null
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Two-factor authentication disabled successfully.',
        ]);
    }
}
