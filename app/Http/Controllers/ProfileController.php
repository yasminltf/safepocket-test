<?php

namespace App\Http\Controllers;

use App\Helpers\LanguageHelper;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Language;
use App\Models\User;
use App\Models\UserVerification;
use App\Models\Country;
use App\Models\Address;
use App\Models\Transaction;
use App\Models\VerificationConfig;
use App\TransactionStatus;
use App\Traits\MessageHelper;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;
use App\Services\DeviceService;

class ProfileController extends Controller
{
    use MessageHelper;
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

        return Redirect::route('profile.personal-information');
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

        // Get address status - check if user has any addresses and their status
        $userAddresses = $user->addresses;
        $addressStatus = 'not_set';
        if ($userAddresses->count() > 0) {
            if ($userAddresses->where('status', 'verified')->count() > 0) {
                $addressStatus = 'verified';
            } else {
                $addressStatus = 'waiting';
            }
        }

        // Get bank account status - check if user has any bank accounts
        $bankStatus = $user->bankAccounts()->count() > 0 ? 'set' : 'not_set';

        if (!$verification) {
            $verification = UserVerification::create([
                'user_id' => $user->id,
                'stage' => 1,
                'max_transactions' => 3
            ]);
        }

        $phoneVerification = $user->phoneVerification()->where('verified', true)->exists();

        // Get verification methods data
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

        // Calculate transaction statistics

        $productTransactions = $user->buyerTransactions()->where('transaction_type', '!=', 'service');
        $serviceTransactions = $user->buyerTransactions()->where('transaction_type', 'service');
        $transactionStats = [
                'total' => $user->buyerTransactions()->count() + $user->sellerTransactions()->count(),
                'completed' => $productTransactions->whereIn('status', [
                    \App\TransactionStatus::DELIVERED->value
                ])->count() + $serviceTransactions->whereIn('status', [
                    \App\ServiceTransactionStatus::SUCCESSFUL->value
                ])->count(),
                'pending' => $productTransactions->whereIn('status', [
                    \App\TransactionStatus::PENDING->value,
                    \App\TransactionStatus::WAITING_CONFIRMATION->value,
                    \App\TransactionStatus::ACCEPTED->value,
                    \App\TransactionStatus::COMPLETED->value,
                    \App\TransactionStatus::SHIPPED->value
                ])->count() + $serviceTransactions->whereIn('status', [
                    \App\ServiceTransactionStatus::PENDING->value,
                    \App\ServiceTransactionStatus::WAITING_CONFIRMATION->value,
                    \App\ServiceTransactionStatus::ACCEPTED->value,
                    \App\ServiceTransactionStatus::IN_PROGRESS->value,
                    \App\ServiceTransactionStatus::COMPLETED->value
                ])->count(),
                'canceled' => $productTransactions->whereIn('status', [
                    \App\TransactionStatus::CANCELLED->value,
                    \App\TransactionStatus::CANCELLED_BY_BUYER->value,
                    \App\TransactionStatus::CANCELLED_BY_SELLER->value,
                    \App\TransactionStatus::CANCELLED_BY_ADMIN->value,
                    \App\TransactionStatus::CANCELLED_BY_SYSTEM->value,
                    \App\TransactionStatus::REJECTED->value,
                    \App\TransactionStatus::EXPIRED->value,
                    \App\TransactionStatus::REFUNDED->value
                ])->count() + $serviceTransactions->whereIn('status', [
                    \App\ServiceTransactionStatus::CANCELLED->value,
                    \App\ServiceTransactionStatus::CANCELLED_BY_CLIENT->value,
                    \App\ServiceTransactionStatus::CANCELLED_BY_PROVIDER->value,
                    \App\ServiceTransactionStatus::CANCELLED_BY_ADMIN->value,
                    \App\ServiceTransactionStatus::CANCELLED_BY_SYSTEM->value,
                    \App\ServiceTransactionStatus::REJECTED->value,
                    \App\ServiceTransactionStatus::EXPIRED->value,
                    \App\ServiceTransactionStatus::REFUNDED->value
                ])->count(),
            ];

        $name = $user->user_type === 'company' ? $user->company_name : $user->first_name . ' ' . $user->middle_name . ' ' . $user->last_name;

        return Inertia::render('Profile/Index', [
            'user' => [
                'id' => $user->id,
                'name' => $name,
                'email' => $user->email,
                'avatar' => $user->profile_image ? '/storage/' . $user->profile_image : $user->avatar,
                'user_level' => $user->calculateUserLevel(),
                'user_type' => $user->user_type,
                'phone_verified' => $phoneVerification,
                'address_status' => $addressStatus,
                'bank_status' => $bankStatus,
                'biometric_verified' => $verification->biometric_verified,
                'average_rating' => $user->average_rating,
                'verificationMethods' => $verificationData,
                'personalInfoStatus' => $user->personalInfoStatus(),
                'companyInfoStatus' => $user->isCompanyInfoComplete(),
            ],
            'transactionStats' => $transactionStats
        ]);
    }

    public function switchUserType(Request $request)
    {
        $user = Auth::user();

        if ($user->verification && $user->verification->verification_status === 'approved') {
            return back()->with('error', $this->getMessage($user, 'userTypeSwitchBlocked'));
        }

        if ($user->user_type === 'company') {
            $user->user_type = 'personal';
        } else {
            $user->user_type = 'company';
        }
        $user->save();

        return redirect()->route('profile.personal-information');
    }

    public function personalInformation()
    {
        $user = Auth::user();
        $phoneVerification = $user->phoneVerification()->where('verified', true)->first();
        $companyPhoneVerification = $user->companyPhoneVerification()->where('verified', true)->first();

        $isVerified = $user->isVerificationApproved();

        return Inertia::render('Profile/PersonalInformation', [
            'userData' => [
                'email' => $user->email,
                'firstName' => $user->first_name,
                'middleName' => $user->middle_name,
                'lastName' => $user->last_name,
                'phoneNumber' => $phoneVerification ? $phoneVerification->phone_number : null,
                'countryCode' => $phoneVerification ? $phoneVerification->country_code : null,
                'dateOfBirth' => $user->date_of_birth ? [
                    'day' => $user->date_of_birth->format('d'),
                    'month' => $user->date_of_birth->format('m'),
                    'year' => $user->date_of_birth->format('Y'),
                ] : null,
                'gender' => $user->gender,
                'nationality' => $user->nationality,
                'residencyCountry' => $user->residencyCountry,
                'biometricVerification' => $user->verification && in_array($user->verification->verification_status, ['pending', 'rejected', 'approved']),
                'profileImage' => $user->profile_image ? '/storage/' . $user->profile_image : $user->avatar ?? 'https://ui-avatars.com/api/?name=' . $user->name . '&background=22D15E',
                // Company data
                'userType' => $user->user_type ?? 'personal',
                'companyName' => $user->company_name,
                'registrationNumber' => $user->registration_number,
                'vatNumber' => $user->vat_number,
                'legalAddress' => $user->legal_address,
                'operationalAddress' => $user->operational_address,
                'countryOfIncorporation' => $user->country_of_incorporation,
                'officialEmail' => $user->official_email,
                'contactPhone' => $user->contact_phone,
                'companyPhone' => $companyPhoneVerification ? $companyPhoneVerification->phone_number : null,
                'companyPhoneCountryCode' => $companyPhoneVerification ? $companyPhoneVerification->country_code : null,
                'websiteUrl' => $user->website_url,
                'companyLogo' => $user->company_logo ? '/storage/' . $user->company_logo : null,
            ],
            'nationalities' => \App\Models\Nationality::all(),
            'countries' => \App\Models\Country::active()->get(['id', 'name', 'country_code', 'flag_path']),
            'isVerified' => $isVerified,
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
            'nationality_id' => 'nullable|exists:nationalities,id',
            'residency_country_id' => [
                'nullable',
                'exists:countries,id',
                function ($attribute, $value, $fail) {
                    if ($value && !Country::where('id', $value)->where('is_active', true)->exists()) {
                        $fail('The selected country is not available for residency.');
                    }
                },
            ],
            // Company fields
            'company_name' => 'nullable|string|max:255',
            'registration_number' => 'nullable|string|max:255',
            'vat_number' => 'nullable|string|max:255',
            'legal_address' => 'nullable|string|max:1000',
            'operational_address' => 'nullable|string|max:1000',
            'country_of_incorporation' => 'nullable|string|max:255',
            'official_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'website_url' => 'nullable|url|max:500',
            'company_logo' => 'nullable|string|max:500',
        ]);

        $updateData = [
            'first_name' => $validated['firstName'] ?? $user->first_name,
            'middle_name' => $validated['middleName'] ?? $user->middle_name,
            'last_name' => $validated['lastName'] ?? $user->last_name,
            // 'phone_number' => $validated['phoneNumber'] ?? $user->phone_number,
            'gender' => $validated['gender'] ?? $user->gender,
            'nationality_id' => $validated['nationality_id'] ?? $user->nationality_id,
            'residency_country_id' => $validated['residency_country_id'] ?? $user->residency_country_id,
            // Company fields
            'company_name' => $validated['company_name'] ?? $user->company_name,
            'registration_number' => $validated['registration_number'] ?? $user->registration_number,
            'vat_number' => $validated['vat_number'] ?? $user->vat_number,
            'legal_address' => $validated['legal_address'] ?? $user->legal_address,
            'operational_address' => $validated['operational_address'] ?? $user->operational_address,
            'country_of_incorporation' => $validated['country_of_incorporation'] ?? $user->country_of_incorporation,
            'official_email' => $validated['official_email'] ?? $user->official_email,
            'contact_phone' => $validated['contact_phone'] ?? $user->contact_phone,
            'website_url' => $validated['website_url'] ?? $user->website_url,
            'company_logo' => $validated['company_logo'] ?? $user->company_logo,
        ];

        // Format date of birth if provided
        if (isset($validated['dateOfBirth'])) {
            $dob = $validated['dateOfBirth'];
            $updateData['date_of_birth'] = "{$dob['year']}-{$dob['month']}-{$dob['day']}";
        }

        // check to see if dob is already set
        if ($user->date_of_birth) {
            unset($updateData['date_of_birth']);
        }

        // check to see if gender is already set
        if ($user->gender) {
            unset($updateData['gender']);
        }

        // check to see if nationality is already set
        if ($user->nationality_id) {
            unset($updateData['nationality_id']);
        }

        // check to see if biometric is already set (pending or rejected or approved) then don't allow to update name
        if ($user->verification && in_array($user->verification->verification_status, ['pending', 'rejected', 'approved'])) {
            unset($updateData['first_name']);
            unset($updateData['middle_name']);
            unset($updateData['last_name']);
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

        return back()->with('success', $this->getMessage(Auth::user(), 'personalInformationUpdatedSuccessfully'));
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

        return back()->with([
            'success' => $this->getMessage(Auth::user(), 'profileImageUpdatedSuccessfully'),
            'profileImage' => '/storage/' . $imagePath
        ]);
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

        $countries = Country::active()->get()->map(function ($country) {
            return [
                'value' => $country->id,
                'label' => $country->name,
                'flag_path' => $country->flag_path,
            ];
        });

        // Get user's addresses
        $addresses = $user->addresses()->with('country')->get()->map(function ($address) {
            return [
                'id' => $address->id,
                'title' => $address->title,
                'recipient' => $address->recipient,
                'phone' => $address->phone,
                'street_line' => $address->street_line,
                'city' => $address->city,
                'state' => $address->state,
                'zip' => $address->zip,
                'country_id' => $address->country_id,
                'country' => $address->country ? $address->country->name : '',
                'status' => $address->status,
            ];
        });

        // Get verification levels with localized abilities
        $userLocale = $user->locale ?? app()->getLocale();
        $verificationLevels = VerificationConfig::getActiveConfigs()->map(function ($config) use ($userLocale) {
            return [
                'level' => $config->level,
                'name' => $config->name,
                'description' => $config->description,
                'max_transaction_amount' => $config->max_transaction_amount,
                'max_open_transactions' => $config->max_open_transactions,
                'can_create_transactions' => $config->can_create_transactions,
                'can_join_transactions' => $config->can_join_transactions,
                'can_withdraw_funds' => $config->can_withdraw_funds,
                'abilities' => $config->getLocalizedAbilities($userLocale),
            ];
        });

        return Inertia::render('Profile/Level', [
            'userLevel' => $user->calculateUserLevel(),
            'verificationStatus' => [
                'email' => $user->email_verified_at !== null,
                'phone' => $verification->phone_verified,
                'biometric' => $verification->verification_status === 'approved',
                'address' => $user->verificationAddress && $user->verificationAddress->isApproved(),
                'id_verification' => $verification->verification_status === 'approved',
            ],
            'countries' => $countries,
            'addresses' => $addresses,
            'verificationLevels' => $verificationLevels,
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
        // If both verification_method and verification_status are null,
        // it means no verification has been submitted yet - all methods should be available

        // Only pass verification method and status if they actually exist in the database
        // This prevents showing "pending" status when verification was reset
        $verificationMethod = null;
        $status = null;

        if ($verification->verification_method && $verification->verification_status) {
            $verificationMethod = $request->verificationMethod ?? $verification->verification_method;
            $status = $request->status ?? $verification->verification_status;
        }

        return Inertia::render('Profile/Verification', [
            'verificationMethod' => $verificationMethod,
            'status' => $status,
            'verificationMethods' => $verificationData,
            'biometricVerified' => $verification->biometric_verified,
            'userType' => $user->user_type,
            'availableVerificationMethods' => $user->getAvailableVerificationMethods(),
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
                'recipient' => $address->recipient,
                'phone' => $address->phone,
                'street_line' => $address->street_line,
            ];
        });

        $countries = Country::active()->get()->map(function ($country) {
            return [
                'value' => $country->id,
                'label' => $country->name,
                'flag_path' => $country->flag_path,
            ];
        });

        return Inertia::render('Profile/Address', [
            'addresses' => $formattedAddresses,
            'countries' => $countries,
            'userFullName' => $user->full_name,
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
            'country' => [
                'required',
                'exists:countries,id',
                function ($attribute, $value, $fail) {
                    if (!Country::where('id', $value)->where('is_active', true)->exists()) {
                        $fail('The selected country is not available for delivery.');
                    }
                },
            ],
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
            'message' => $this->getMessage(Auth::user(), 'addressCreatedSuccessfully'),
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

        return back()->with('success', $this->getMessage(Auth::user(), 'addressUpdatedSuccessfully'));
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
            'recipient' => $address->recipient,
            'phone' => $address->phone,
            'streetLine' => $address->street_line,
        ];

        $countries = Country::active()->get()->map(function ($country) {
            return [
                'value' => $country->id,
                'label' => $country->name,
                'flag_path' => $country->flag_path,
            ];
        });
        return Inertia::render('Profile/AddressDetail', [
            'address' => $formattedAddress,
            'countries' => $countries
        ]);
    }

    public function getAddressesApi()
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
                'recipient' => $address->recipient,
                'phone' => $address->phone,
                'street_line' => $address->street_line,
            ];
        });

        return response()->json([
            'addresses' => $formattedAddresses
        ]);
    }

    public function storeVerificationAddress(Request $request)
    {
        $request->validate([
            'street_line' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'nullable|string|max:255',
            'zip' => 'required|string|max:255',
            'country_id' => 'required|exists:countries,id',
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5MB max per image
        ]);

        $user = Auth::user();

        // Delete existing verification address if any
        $user->verificationAddress()?->delete();

        $imagePaths = [];

        // Store uploaded images
        foreach ($request->file('images') as $index => $image) {
            $path = $image->store('verification-addresses/' . $user->id, 'hetzner');
            $imagePaths[] = $path;
        }

        // Create new verification address
        $verificationAddress = $user->verificationAddress()->create([
            'street_line' => $request->street_line,
            'city' => $request->city,
            'state' => $request->state,
            'zip' => $request->zip,
            'country_id' => $request->country_id,
            'image_paths' => $imagePaths,
            'status' => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => $this->getMessage(Auth::user(), 'verificationAddressSubmittedSuccessfully'),
            'data' => $verificationAddress
        ]);
    }

    public function getVerificationAddressApi()
    {
        $user = Auth::user();
        $verificationAddress = $user->verificationAddress;

        if (!$verificationAddress) {
            return response()->json([
                'verification_address' => null
            ]);
        }

        return response()->json([
            'verification_address' => [
                'id' => $verificationAddress->id,
                'street_line' => $verificationAddress->street_line,
                'city' => $verificationAddress->city,
                'state' => $verificationAddress->state,
                'zip' => $verificationAddress->zip,
                'country' => $verificationAddress->country->name,
                'country_id' => $verificationAddress->country_id,
                'status' => $verificationAddress->status,
                'admin_comment' => $verificationAddress->admin_comment,
                'full_address' => $verificationAddress->full_address,
                'image_urls' => $verificationAddress->image_urls,
                'created_at' => $verificationAddress->created_at,
                'verified_at' => $verificationAddress->verified_at,
            ]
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
        return Inertia::render('Profile/Settings', ['languages' => Language::isActive()->orderBy('order')->get()]);
    }

    public function security()
    {
        $user = Auth::user();

        return Inertia::render('Profile/Security', [
            'twoFactorEnabled' => $user->two_factor_enabled,
            'pinEnabled' => $user->pin_enabled,
            'userEmail' => $user->email,
            'googleTwoFactorEnabled' => $user->google2faEnabled()
        ]);
    }

    public function devices(DeviceService $deviceService)
    {
        $user = Auth::user();
        $devices = $deviceService->getUserDevices($user);

        return Inertia::render('Profile/Devices', [
            'devices' => $devices
        ]);
    }

    public function discountCodes()
    {
        $user = Auth::user();

        return Inertia::render('Profile/DiscountCodes', [
            'user' => $user
        ]);
    }

    public function terminateSession(Request $request, $deviceId, DeviceService $deviceService)
    {
        $user = Auth::user();
        $success = $deviceService->terminateDevice($user, $deviceId);

        if ($success) {
            return response()->json([
                'success' => true,
                'message' => $this->getMessage(Auth::user(), 'deviceSessionTerminatedSuccessfully')
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'deviceSessionTerminationFailed')
            ], 400);
        }
    }

    public function terminateAllOtherDevices(Request $request, DeviceService $deviceService)
    {
        $user = Auth::user();
        $terminatedCount = $deviceService->terminateAllOtherDevices($user, $request);

        return response()->json([
            'success' => true,
            'message' => $this->getMessage(Auth::user(), 'deviceSessionsTerminatedSuccessfully', ['count' => $terminatedCount])
        ]);
    }

    public function updateLanguage(Request $request)
    {
        $choices = 'in:'.LanguageHelper::getAllAsString();

        $request->validate([
            'language' => ['required', 'string', $choices],
        ]);

        $user = $request->user();
        $user->update([
            'locale' => $request->language,
        ]);

        app()->setLocale($request->language);
        session()->put('locale', $request->language);

        return Inertia::location(url()->previous());
    }

    /**
     * Show the delete account page
     */
    public function deleteAccount()
    {
        return Inertia::render('Profile/DeleteAccount');
    }

    /**
     * Check account status for deletion
     */
    public function checkDeleteAccountStatus(Request $request)
    {
        $user = $request->user();

        // Check for open transactions - only count transactions that are actually open/active
        // Use a more explicit query to avoid the OR operator precedence issue
        $openTransactions = Transaction::where(function($query) use ($user) {
            $query->where('buyer_id', $user->id)
                  ->orWhere('seller_id', $user->id);
        })
        ->whereIn('status', [
            \App\TransactionStatus::PENDING->value,
            \App\TransactionStatus::WAITING_CONFIRMATION->value,
            \App\TransactionStatus::ACCEPTED->value,
        ])
        ->count();

        $hasOpenTransactions = $openTransactions > 0;
        $walletBalance = $user->balance ?? 0;

        return response()->json([
            'hasOpenTransactions' => $hasOpenTransactions,
            'openTransactionsCount' => $openTransactions,
            'walletBalance' => $walletBalance,
            'deletionRequestedAt' => $user->deletion_requested_at,
        ]);
    }

    /**
     * Send verification code for account deletion
     */
    public function sendDeleteAccountCode(Request $request)
    {
        $user = $request->user();

        // Check if user has open transactions - only count transactions that are actually open/active
        $openTransactions = Transaction::where(function($query) use ($user) {
            $query->where('buyer_id', $user->id)
                  ->orWhere('seller_id', $user->id);
        })
        ->whereIn('status', [
            TransactionStatus::PENDING->value,
            TransactionStatus::WAITING_CONFIRMATION->value,
            TransactionStatus::ACCEPTED->value,
        ])
        ->count();

        if ($openTransactions > 0) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'openTransactionsMustBeCompleted')
            ], 400);
        }

        // Check if wallet balance is zero
        if (($user->balance ?? 0) > 0) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'withdrawAllFundsBeforeDeletion')
            ], 400);
        }

        // Generate and send verification code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store the code in session for verification
        $request->session()->put('delete_account_code', $code);
        $request->session()->put('delete_account_code_expires', now()->addMinutes(10));

        // Send email with verification code
        try {
            Mail::to($user->email)->send(new \App\Mail\AccountDeletionVerificationMail($user, $code));
        } catch (\Exception $e) {
            Log::error('Failed to send account deletion verification email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'failedToSendVerificationEmail')
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => $this->getMessage(Auth::user(), 'verificationCodeSentToEmail')
        ]);
    }

    /**
     * Submit account deletion request
     */
    public function submitDeleteAccount(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ]);

        $user = $request->user();

        // Verify the code
        $storedCode = $request->session()->get('delete_account_code');
        $codeExpires = $request->session()->get('delete_account_code_expires');

        if (!$storedCode || !$codeExpires || now()->isAfter($codeExpires)) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'verificationCodeExpired')
            ], 400);
        }

        if ($request->code !== $storedCode) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'invalidVerificationCode')
            ], 400);
        }

        // Check again for open transactions and wallet balance
        $openTransactions = Transaction::where(function($query) use ($user) {
            $query->where('buyer_id', $user->id)
                  ->orWhere('seller_id', $user->id);
        })
        ->whereIn('status', [
            TransactionStatus::PENDING->value,
            TransactionStatus::WAITING_CONFIRMATION->value,
            TransactionStatus::ACCEPTED->value,
        ])
        ->count();

        if ($openTransactions > 0) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'openTransactionsMustBeCompleted')
            ], 400);
        }

        if (($user->balance ?? 0) > 0) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'withdrawAllFundsBeforeDeletion')
            ], 400);
        }

        // Schedule account for deletion
        $user->deletion_requested_at = now();
        $user->save();

        // Clear the verification code from session
        $request->session()->forget(['delete_account_code', 'delete_account_code_expires']);

        return response()->json([
            'success' => true,
            'message' => $this->getMessage(Auth::user(), 'accountDeletionRequestSubmittedSuccessfully')
        ]);
    }

    /**
     * Cancel account deletion request
     */
    public function cancelDeleteAccount(Request $request)
    {
        $user = $request->user();

        if (!$user->deletion_requested_at) {
            return response()->json([
                'success' => false,
                'message' => $this->getMessage(Auth::user(), 'noDeletionRequestFound')
            ], 400);
        }

        // Cancel the deletion request
        $user->deletion_requested_at = null;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => $this->getMessage(Auth::user(), 'accountDeletionRequestCancelledSuccessfully')
        ]);
    }
}
