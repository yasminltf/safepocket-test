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
        $user = Auth::user();
        
        return Inertia::render('Profile/Security', [
            'twoFactorEnabled' => $user->two_factor_enabled,
            'pinEnabled' => $user->pin_enabled,
            'userEmail' => $user->email,
        ]);
    }

    public function devices()
    {
        $devices = [
            [
                'id' => 1,
                'name' => 'Iphone 15 Pro Max',
                'type' => 'mobile',
                'date' => '09-09-20 - 20:30',
                'location' => 'Düsseldorf, Germany',
                'isCurrentDevice' => true,
                'details' => [
                    'os' => 'iOS 17.2',
                    'location' => 'Düsseldorf, Germany',
                    'lastActive' => 'Today At 16:50'
                ]
            ],
            [
                'id' => 2,
                'name' => 'ASUS H6MXE',
                'type' => 'desktop',
                'date' => '09-09-20 - 20:30',
                'location' => 'Helsinki, Finland',
                'isCurrentDevice' => false,
                'details' => [
                    'os' => 'Windows 11',
                    'location' => 'Helsinki, Finland',
                    'lastActive' => 'Today At 16:50'
                ]
            ],
            [
                'id' => 3,
                'name' => 'Huawei Y9 Prime 2019',
                'type' => 'mobile',
                'date' => '09-09-20 - 20:30',
                'location' => 'Düsseldorf, Germany',
                'isCurrentDevice' => false,
                'details' => [
                    'os' => 'Android 11.4.2',
                    'location' => 'Helsinki, Finland',
                    'lastActive' => 'Today At 16:50'
                ]
            ]
        ];

        return Inertia::render('Profile/Devices', [
            'devices' => $devices
        ]);
    }

    public function terminateSession(Request $request, $deviceId)
    {
        // TODO: Implement actual session termination logic
        // This could involve revoking tokens, updating session status, etc.
        
        return back()->with('message', 'Session terminated successfully');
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
