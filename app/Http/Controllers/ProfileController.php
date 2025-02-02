<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    public function index()
    {
        return Inertia::render('Profile/Index', [
            'user' => Auth::user()
        ]);
    }

    public function personalInformation()
    {
        return Inertia::render('Profile/PersonalInformation');
    }

    public function level()
    {
        return Inertia::render('Profile/Level');
    }

    public function verification(Request $request)
    {
        return Inertia::render('Profile/Verification', [
            'verificationMethod' => $request->verificationMethod,
            'status' => $request->status
        ]);
    }

    public function address()
    {
        return Inertia::render('Profile/Address');
    }

    public function addressDetail($id)
    {
        return Inertia::render('Profile/AddressDetail', [
            'id' => $id
        ]);
    }

    public function bank()
    {
        return Inertia::render('Profile/Bank');
    }

    public function support()
    {
        return Inertia::render('Profile/Support');
    }

    public function passportVerification()
    {
        return Inertia::render('Profile/PassportVerification');
    }

    public function nationalIdVerification()
    {
        return Inertia::render('Profile/NationalIDVerification');
    }

    public function driverLicenseVerification()
    {
        return Inertia::render('Profile/DrivingLicenseVerification');
    }

    public function settings()
    {
        return Inertia::render('Profile/Settings');
    }

    public function security()
    {
        return Inertia::render('Profile/Security');
    }

    public function devices()
    {
        return Inertia::render('Profile/Devices');
    }

    public function updateLanguage(Request $request)
    {
        $request->validate([
            'language' => ['required', 'string', 'in:en,et,ru'],
        ]);

        $user = $request->user();
        $user->update([
            'locale' => $request->language,
        ]);

        app()->setLocale($request->language);
        session()->put('locale', $request->language);
        
        return Inertia::location(url()->previous());
    }
}
