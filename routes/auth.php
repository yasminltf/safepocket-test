<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SignUpController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\EmailVerificationController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('signup', [SignUpController::class, 'create'])
        ->name('signup');

    Route::post('signup', [SignUpController::class, 'store'])
        ->name('signup.store');

    Route::get('signup/verify/{token}', [SignUpController::class, 'verify'])
        ->middleware('signed')
        ->name('signup.verify');

    Route::post('signup/complete', [SignUpController::class, 'complete'])
        ->name('signup.complete');

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    // 2FA verification routes
    Route::get('login/2fa', [AuthenticatedSessionController::class, 'show2FA'])
        ->name('login.2fa');
    Route::post('login/2fa', [AuthenticatedSessionController::class, 'verify2FA'])
        ->name('login.2fa.verify');
//    Route::post('login/2fa/regenerate', [AuthenticatedSessionController::class, 'regenerate2FA'])
//        ->name('login.2fa.regenerate');

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');

    // Google OAuth Routes
    Route::get('auth/google', [SocialiteController::class, 'redirectToGoogle'])
        ->name('auth.google');
    Route::get('auth/google/callback', [SocialiteController::class, 'handleGoogleCallback'])
        ->name('auth.google.callback');

    Route::get('/auth/facebook/redirect', [SocialiteController::class, 'redirectToFacebook'])
        ->name('auth.facebook');
    Route::get('/auth/facebook/callback', [SocialiteController::class, 'handleFacebookCallback'])
        ->name('auth.facebook.callback');

    // Email verification route (no auth required)
    Route::get('email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware('signed')
        ->name('email.verify');

    // Resend verification email (for unauthenticated users after registration)
    Route::post('email/resend-verification', [RegisteredUserController::class, 'resendVerification'])
        ->middleware('throttle:3,1')
        ->name('verification.resend');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('/email/send-code', [EmailVerificationController::class, 'sendCode']);
    Route::post('/email/verify-code', [EmailVerificationController::class, 'verifyCode']);
});

// Logout route - no auth middleware to prevent redirect loops
Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
    ->name('logout');
