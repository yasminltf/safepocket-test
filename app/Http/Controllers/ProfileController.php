<?php

namespace App\Http\Controllers;

use App\CountryCodes;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Models\UserVerification;
use App\Models\Country;
use App\Models\Address;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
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
        $user = Auth::user();

        $verification = $user->verification;
        $addressConfirmed = $user->addresses->where('status', 'confirmed')->count() > 0;

        if (!$verification) {
            $verification = UserVerification::create([
                'user_id' => $user->id,
                'stage' => 1,
                'max_transactions' => 3
            ]);
        }

        $phoneVerification = $user->phoneVerification()->where('verified', true)->exists();

        return Inertia::render('Profile/Index', [
            'user' => [
                'id' => $user->id,
                'name' => $user->first_name ? $user->first_name . ' ' . $user->middle_name . ' ' . $user->last_name : $user->name,
                'email' => $user->email,
                'avatar' => $user->profile_image ? '/storage/' . $user->profile_image : $user->avatar,
                'user_level' => $user->user_level,
                'phone_verified' => $phoneVerification,
                'address_verified' => $addressConfirmed,
                'biometric_verified' => $verification->biometric_verified,
            ]
        ]);
    }

    public function personalInformation()
    {
        $user = Auth::user();
        $phoneVerification = $user->phoneVerification()->where('verified', true)->first();

        return Inertia::render('Profile/PersonalInformation', [
            'userData' => [
                'email' => $user->email,
                'firstName' => $user->first_name,
                'middleName' => $user->middle_name,
                'lastName' => $user->last_name,
                'phoneNumber' => $phoneVerification ? $phoneVerification->phone_number : null,
                'countryCode' => $phoneVerification ? 372 : null,
                'dateOfBirth' => $user->date_of_birth ? [
                    'day' => $user->date_of_birth->format('d'),
                    'month' => $user->date_of_birth->format('m'),
                    'year' => $user->date_of_birth->format('Y'),
                ] : null,
                'gender' => $user->gender,
                'profileImage' => $user->profile_image ? '/storage/' . $user->profile_image : $user->avatar ?? 'https://ui-avatars.com/api/?name=' . $user->name . '&background=22D15E',
            ]
        ]);
    }

    public function updatePersonalInfo(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'firstName' => 'nullable|string|max:255',
            'middleName' => 'nullable|string|max:255',
            'lastName' => 'nullable|string|max:255',
            'phoneNumber' => 'nullable|string|max:20',
            'dateOfBirth' => 'nullable|array',
            'dateOfBirth.day' => 'required_with:dateOfBirth|numeric|min:1|max:31',
            'dateOfBirth.month' => 'required_with:dateOfBirth|numeric|min:1|max:12',
            'dateOfBirth.year' => 'required_with:dateOfBirth|numeric|min:1900|max:' . date('Y'),
            'gender' => 'nullable|in:male,female',
        ]);

        $updateData = [
            'first_name' => $validated['firstName'] ?? $user->first_name,
            'middle_name' => $validated['middleName'] ?? $user->middle_name,
            'last_name' => $validated['lastName'] ?? $user->last_name,
            // 'phone_number' => $validated['phoneNumber'] ?? $user->phone_number,
            'gender' => $validated['gender'] ?? $user->gender,
        ];

        // Format date of birth if provided
        if (isset($validated['dateOfBirth'])) {
            $dob = $validated['dateOfBirth'];
            $updateData['date_of_birth'] = "{$dob['year']}-{$dob['month']}-{$dob['day']}";
        }

        // Update user data
        User::where('id', $user->id)->update($updateData);

        // Update phone verification status if phone number is provided
        if (isset($validated['phoneNumber']) && $validated['phoneNumber']) {
            $verification = $user->verification;
            if ($verification) {
                $verification->update([
                    'phone_number' => $validated['phoneNumber'],
                    'phone_verified' => true
                ]);
                $verification->updateUserLevel();
            }
        }

        return back()->with('success', 'Personal information updated successfully');
    }

    public function updateProfileImage(Request $request)
    {
        $request->validate([
            'profile_image' => 'required|image|max:5120', // 5MB max
        ]);

        $user = Auth::user();

        // Delete old profile image if it exists
        if ($user->profile_image && Storage::disk('public')->exists($user->profile_image)) {
            Storage::disk('public')->delete($user->profile_image);
        }

        // Store new profile image
        $imagePath = $request->file('profile_image')->store('profile-images', 'public');

        // Update user data
        User::where('id', $user->id)->update([
            'profile_image' => $imagePath
        ]);

        return back()->with('success', 'Profile image updated successfully');
    }

    public function level()
    {
        $user = Auth::user();
        $verification = $user->verification;

        if (!$verification) {
            $verification = UserVerification::create([
                'user_id' => $user->id,
                'stage' => 1,
                'max_transactions' => 3
            ]);
        }

        return Inertia::render('Profile/Level', [
            'userLevel' => $user->user_level,
            'verificationStatus' => [
                'phone' => $verification->phone_verified,
                'biometric' => $verification->biometric_verified,
                'address' => $verification->address_verified,
            ]
        ]);
    }

    public function verification(Request $request)
    {
        $user = Auth::user();
        $verification = $user->verification;

        if (!$verification) {
            $verification = UserVerification::create([
                'user_id' => $user->id,
                'stage' => 1,
                'max_transactions' => 3
            ]);
        }

        $verificationData = [
            'passport_verified' => false,
            'passport_pending' => false,
            'passport_rejected' => false,
            'national_id_verified' => false,
            'national_id_pending' => false,
            'national_id_rejected' => false,
            'driving_license_verified' => false,
            'driving_license_pending' => false,
            'driving_license_rejected' => false,
        ];

        // Update verification method status if it exists
        if ($verification->verification_method && $verification->verification_status) {
            $method = $verification->verification_method;
            $status = $verification->verification_status;

            if ($method === 'passport') {
                if ($status === 'approved') {
                    $verificationData['passport_verified'] = true;
                } elseif ($status === 'pending') {
                    $verificationData['passport_pending'] = true;
                } elseif ($status === 'rejected') {
                    $verificationData['passport_rejected'] = true;
                }
            } elseif ($method === 'national_id') {
                if ($status === 'approved') {
                    $verificationData['national_id_verified'] = true;
                } elseif ($status === 'pending') {
                    $verificationData['national_id_pending'] = true;
                } elseif ($status === 'rejected') {
                    $verificationData['national_id_rejected'] = true;
                }
            } elseif ($method === 'driver_license') {
                if ($status === 'approved') {
                    $verificationData['driving_license_verified'] = true;
                } elseif ($status === 'pending') {
                    $verificationData['driving_license_pending'] = true;
                } elseif ($status === 'rejected') {
                    $verificationData['driving_license_rejected'] = true;
                }
            }
        }

        return Inertia::render('Profile/Verification', [
            'verificationMethod' => $request->verificationMethod ?? $verification->verification_method,
            'status' => $request->status ?? $verification->verification_status,
            'verificationMethods' => $verificationData,
            'biometricVerified' => $verification->biometric_verified,
        ]);
    }

    public function address()
    {
        $user = Auth::user();

        $addresses = $user->addresses;

        $formattedAddresses = $addresses->map(function ($address) {
            return [
                'id' => $address->id,
                'title' => $address->title,
                'city' => $address->city,
                'state' => $address->state,
                'zip' => $address->zip,
                'country' => $address->country->name,
                'status' => $address->status,
                'recipient' => $address->recipient,
                'phone' => $address->phone,
                'street_line' => $address->street_line,
            ];
        });

        $countries = Country::all()->map(function ($country) {
            return [
                'value' => $country->id,
                'label' => $country->name,
            ];
        });

        return Inertia::render('Profile/Address', [
            'addresses' => $formattedAddresses,
            'countries' => $countries,
        ]);
    }

    public function storeAddress(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'recipient' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'streetLine' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string|max:255',
            'zipCode' => 'required|string|max:255',
            'country' => 'required|string|max:255',
        ]);

        logger($request->all());

        $user = Auth::user();
        $address = new Address();
        $address->user_id = $user->id;
        $address->title = $request->title;
        $address->recipient = $request->recipient;
        $address->phone = $request->phone;
        $address->street_line = $request->streetLine;
        $address->city = $request->city;
        $address->state = $request->state;
        $address->zip = $request->zipCode;
        $address->country_id = $request->country;
        $address->save();

        return response()->json([
            'success' => true,
            'message' => 'Address created successfully',
            'address' => $address
        ]);
    }

    public function updateAddress(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $verification = $user->verification;

        if (!$verification) {
            $verification = UserVerification::create([
                'user_id' => $user->id,
                'stage' => 1,
                'max_transactions' => 3
            ]);
        }

        $verification->update([
            'address' => $request->address,
            'address_verified' => true
        ]);

        $verification->updateUserLevel();

        return back()->with('success', 'Address updated successfully');
    }

    public function addressDetail($id)
    {
        $address = Address::find($id);

        $formattedAddress = [
            'id' => $address->id,
            'title' => $address->title,
            'city' => $address->city,
            'state' => $address->state,
            'zipCode' => $address->zip,
            'country' => $address->country->name,
            'status' => $address->status,
            'recipient' => $address->recipient,
            'phone' => $address->phone,
            'streetLine' => $address->street_line,
        ];

        $countries = Country::all()->map(function ($country) {
            return [
                'value' => $country->id,
                'label' => $country->name,
            ];
        });
        return Inertia::render('Profile/AddressDetail', [
            'address' => $formattedAddress,
            'countries' => $countries
        ]);
    }

    public function bank()
    {
        return Inertia::render('Profile/Bank');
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
