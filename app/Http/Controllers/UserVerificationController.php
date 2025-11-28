<?php

namespace App\Http\Controllers;

use App\Models\Country;
use App\Models\OtpSendLog;
use App\Models\PhoneVerification;
use App\Models\User;
use App\Models\UserVerification;
use App\Services\SmsService;
use App\Mail\VerificationSubmittedMail;
use App\Traits\MessageHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class UserVerificationController extends Controller
{
    use MessageHelper;
    public function showUserLevel()
    {
        $user = Auth::user();
        $verification = $user->verification;

        if (! $verification) {
            $verification = UserVerification::create([
                'user_id' => Auth::id(),
                'stage' => 1,
                'max_transactions' => 3,
            ]);
        }

        return Inertia::render('Profile/Components/UserLevel', [
            'stageOneStatus' => [
                'phone' => $verification->phone_verified,
                'biometric' => $verification->biometric_verified,
                'address' => $verification->address_verified,
                'maxTransactions' => $verification->max_transactions,
            ],
            'stageTwoStatus' => [
                'phone' => false,
                'biometric' => false,
                'address' => false,
                'maxTransactions' => 3,
            ],
            'currentStage' => $verification->stage,
        ]);
    }

    public function updatePhoneNumber(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string|max:20',
        ]);

        $user = Auth::user();
        $verification = $user->verification;

        if (! $verification) {
            $verification = UserVerification::create([
                'user_id' => $user->id,
                'stage' => 1,
                'max_transactions' => 3,
            ]);
        }

        $verification->update([
            'phone_number' => $request->phone_number,
            'phone_verified' => true,
        ]);

        // Update user's phone number as well
        User::where('id', $user->id)->update([
            'phone_number' => $request->phone_number,
        ]);

        // Update user level
        $verification->updateUserLevel();

        return back()->with('success', $this->getMessage(Auth::user(), 'phoneNumberUpdatedSuccessfully'));
    }

    public function updateAddress(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255',
        ]);

        $user = Auth::user();
        $verification = $user->verification;

        if (! $verification) {
            $verification = UserVerification::create([
                'user_id' => $user->id,
                'stage' => 1,
                'max_transactions' => 3,
            ]);
        }

        $verification->update([
            'address' => $request->address,
            'address_verified' => true,
        ]);

        // Update user level
        $verification->updateUserLevel();

        return back()->with('success', $this->getMessage(Auth::user(), 'addressUpdatedSuccessfully'));
    }

    public function submitPassportVerification(Request $request)
    {
        try {
            Log::info('Passport verification submission started', [
                'user_id' => Auth::id(),
                'files' => $request->allFiles(),
            ]);

            $request->validate([
                'id_front' => 'required|image|max:5120', // 5MB max
                'selfie_video' => 'required|file|mimes:mp4,mov,avi,webm|max:20480', // 20MB max
                'shoutout_text' => 'nullable|string|max:255',
            ]);

            $user = Auth::user();
            $verification = $user->verification;

            if (! $verification) {
                $verification = UserVerification::create([
                    'user_id' => $user->id,
                    'stage' => 1,
                    'max_transactions' => 3,
                ]);
            }

            // Store passport image
            $frontPath = $request->file('id_front')->store('id-documents', 'hetzner');

            // Store selfie video
            $videoPath = $request->file('selfie_video')->store('selfie-videos', 'hetzner');

            $verification->update([
                'id_type' => 'passport',
                'verification_method' => 'passport',
                'id_front_path' => $frontPath,
                'selfie_video_path' => $videoPath,
                'shoutout_text' => $request->input('shoutout_text'),
                'verification_status' => 'pending',
                'biometric_verified' => false, // Will be set to true after admin approval
            ]);

            Log::info('Passport verification submission successful', [
                'user_id' => Auth::id(),
                'verification_id' => $verification->id,
            ]);

            Mail::to(config('mail.support_email'))->send(new VerificationSubmittedMail($user, 'passport'));

            return Inertia::location(route('profile.index'));
        } catch (\Exception $e) {
            Log::error('Passport verification submission failed', [
                'user_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors(['error' => $this->getMessage(Auth::user(), 'errorOccurred')]);
        }
    }

    public function submitNationalIdVerification(Request $request)
    {
        $request->validate([
            'id_front' => 'required|image|max:5120', // 5MB max
            'id_back' => 'required|image|max:5120', // 5MB max
            'selfie_video' => 'required|file|mimes:mp4,mov,avi|max:20480', // 20MB max
            'shoutout_text' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $verification = $user->verification;

        if (! $verification) {
            $verification = UserVerification::create([
                'user_id' => $user->id,
                'stage' => 1,
                'max_transactions' => 3,
            ]);
        }

        // Store ID images
        $frontPath = $request->file('id_front')->store('id-documents', 'hetzner');
        $backPath = $request->file('id_back')->store('id-documents', 'hetzner');

        // Store selfie video
        $videoPath = $request->file('selfie_video')->store('selfie-videos', 'hetzner');

        $verification->update([
            'id_type' => 'national_id',
            'verification_method' => 'national_id',
            'id_front_path' => $frontPath,
            'id_back_path' => $backPath,
            'selfie_video_path' => $videoPath,
            'shoutout_text' => $request->input('shoutout_text'),
            'verification_status' => 'pending',
            'biometric_verified' => false, // Will be set to true after admin approval
        ]);

        Mail::to(config('mail.support_email'))->send(new VerificationSubmittedMail($user, 'national_id'));

        return redirect()->route('profile.index')
            ->with('success', $this->getMessage(Auth::user(), 'nationalIdVerificationSubmittedSuccessfully'));
    }

    public function submitDriverLicenseVerification(Request $request)
    {
        $request->validate([
            'id_front' => 'required|image|max:5120', // 5MB max
            'id_back' => 'required|image|max:5120', // 5MB max
            'selfie_video' => 'required|file|mimes:mp4,mov,avi|max:20480', // 20MB max
            'shoutout_text' => 'nullable|string|max:255',
        ]);

        $user = Auth::user();
        $verification = $user->verification;

        if (! $verification) {
            $verification = UserVerification::create([
                'user_id' => $user->id,
                'stage' => 1,
                'max_transactions' => 3,
            ]);
        }

        // Store license images
        $frontPath = $request->file('id_front')->store('id-documents', 'hetzner');
        $backPath = $request->file('id_back')->store('id-documents', 'hetzner');

        // Store selfie video
        $videoPath = $request->file('selfie_video')->store('selfie-videos', 'hetzner');

        $verification->update([
            'id_type' => 'driver_license',
            'verification_method' => 'driver_license',
            'id_front_path' => $frontPath,
            'id_back_path' => $backPath,
            'selfie_video_path' => $videoPath,
            'shoutout_text' => $request->input('shoutout_text'),
            'verification_status' => 'pending',
            'biometric_verified' => false, // Will be set to true after admin approval
        ]);

        Mail::to(config('mail.support_email'))->send(new VerificationSubmittedMail($user, 'driver_license'));

        return redirect()->route('profile.index')
            ->with('success', $this->getMessage(Auth::user(), 'driverLicenseVerificationSubmittedSuccessfully'));
    }

    public function getVerificationStatus()
    {
        $user = Auth::user();
        $verification = $user->verification;

        if (! $verification) {
            return response()->json([
                'verified' => false,
                'status' => null,
                'method' => null,
            ]);
        }

        return response()->json([
            'verified' => $verification->biometric_verified,
            'status' => $verification->verification_status,
            'method' => $verification->verification_method,
            'user_level' => $user->user_level,
        ]);
    }

    /**
     * Send a verification code to the user's phone number
     */
    public function sendPhoneVerificationCode(Request $request, SmsService $smsService)
    {
        // Get active countries for validation
        $activeCountryCodes = Country::active()->pluck('country_code')->toArray();

        $validator = Validator::make($request->all(), [
            'phoneNumber' => 'required|string|max:20',
            'countryCode' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($activeCountryCodes) {
                    if (! in_array($value, $activeCountryCodes)) {
                        $fail('The selected country is not available for phone verification.');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        $phoneNumber = $request->phoneNumber;
        $countryCode = str_replace('+', '', $request->countryCode); // Remove + prefix

        // Check if user has exceeded daily OTP limit (3 per day)
        if (OtpSendLog::hasExceededDailyLimit($user->id, 3)) {
            $todayCount = OtpSendLog::getTodayCount($user->id);

            return response()->json([
                'errors' => ['phoneNumber' => ['You have reached the maximum number of verification codes (3) for today. Please try again tomorrow.']],
            ], 429);
        }

        // Generate a random 6-digit code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store the code in the database
        PhoneVerification::updateOrCreate(
            ['user_id' => $user->id, 'phone_type' => 'personal'],
            [
                'phone_number' => $phoneNumber,
                'country_code' => $countryCode,
                'verification_code' => $code,
                'expires_at' => now()->addMinutes(10), // Code expires in 10 minutes
                'verified' => false,
                'phone_type' => 'personal', // Add phone_type to distinguish from company
            ]
        );

        // Format full phone number with country code
        $fullPhoneNumber = '+'.$countryCode.$phoneNumber;

        // Send SMS using SmsService
        $result = $smsService->sendVerificationCode($fullPhoneNumber, $code);

        if (! $result['success']) {
            Log::error('SMS Sending Failed: '.$result['message']);

            return response()->json([
                'errors' => ['phoneNumber' => ['Failed to send verification code. Please try again later.']],
            ], 500);
        }

        // Record the OTP send in the log
        OtpSendLog::create([
            'user_id' => $user->id,
            'phone_number' => $phoneNumber,
            'country_code' => $countryCode,
            'ip_address' => $request->ip(),
            'sent_at' => now(),
        ]);

        return response()->json(['message' => $this->getMessage(Auth::user(), 'phoneVerificationCodeSentSuccessfully')]);
    }

    /**
     * Verify the phone number with the provided OTP code
     */
    public function verifyPhoneNumber(Request $request)
    {
        // Get active countries for validation
        $activeCountryCodes = Country::active()->pluck('country_code')->toArray();

        $validator = Validator::make($request->all(), [
            'phoneNumber' => 'required|string|max:20',
            'countryCode' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($activeCountryCodes) {
                    if (! in_array($value, $activeCountryCodes)) {
                        $fail('The selected country is not available for phone verification.');
                    }
                },
            ],
            'otp' => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        $phoneNumber = $request->phoneNumber;
        $countryCode = str_replace('+', '', $request->countryCode); // Remove + prefix
        $otp = $request->otp;

        // Find the verification record for personal phone
        $verification = PhoneVerification::where('user_id', $user->id)
            ->where('phone_number', $phoneNumber)
            ->where('country_code', $countryCode)
            ->where('phone_type', 'personal')
            ->first();

        if (! $verification) {
            throw ValidationException::withMessages([
                'otp' => ['No verification code found for this phone number.'],
            ]);
        }

        // Check if the code has expired
        if (now()->isAfter($verification->expires_at)) {
            throw ValidationException::withMessages([
                'otp' => ['Verification code has expired. Please request a new one.'],
            ]);
        }

        // Check if the code matches
        if ($verification->verification_code !== $otp) {
            throw ValidationException::withMessages([
                'otp' => ['Invalid verification code.'],
            ]);
        }

        // Mark the phone as verified
        $verification->update([
            'verified' => true,
        ]);

        // Update user verification status
        $userVerification = $user->verification;

        if (! $userVerification) {
            $userVerification = UserVerification::create([
                'user_id' => $user->id,
                'stage' => 1,
                'max_transactions' => 3,
            ]);
        }

        $userVerification->update([
            'phone_number' => $phoneNumber,
            'phone_verified' => true,
        ]);

        // Update user level
        $userVerification->updateUserLevel();

        return response()->json([
            'message' => 'Phone number verified successfully',
            'user' => [
                'phoneNumber' => $phoneNumber,
                'countryCode' => $countryCode,
                'phoneVerified' => true,
            ],
        ]);
    }

    /**
     * Send verification code for company phone number
     */
    public function sendCompanyPhoneVerificationCode(Request $request, SmsService $smsService)
    {
        // Get active countries for validation
        $activeCountryCodes = Country::active()->pluck('country_code')->toArray();

        $validator = Validator::make($request->all(), [
            'phoneNumber' => 'required|string|max:20',
            'countryCode' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($activeCountryCodes) {
                    if (! in_array($value, $activeCountryCodes)) {
                        $fail('The selected country is not available for phone verification.');
                    }
                },
            ],
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        $phoneNumber = $request->phoneNumber;
        $countryCode = str_replace('+', '', $request->countryCode); // Remove + prefix

        // Check if user has exceeded daily OTP limit (3 per day)
        if (OtpSendLog::hasExceededDailyLimit($user->id, 3)) {
            $todayCount = OtpSendLog::getTodayCount($user->id);

            return response()->json([
                'errors' => ['phoneNumber' => ['You have reached the maximum number of verification codes (3) for today. Please try again tomorrow.']],
            ], 429);
        }

        // Generate a random 6-digit code
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store the code in the database with a special identifier for company phone
        PhoneVerification::updateOrCreate(
            ['user_id' => $user->id, 'phone_type' => 'company'],
            [
                'phone_number' => $phoneNumber,
                'country_code' => $countryCode,
                'verification_code' => $code,
                'expires_at' => now()->addMinutes(10), // Code expires in 10 minutes
                'verified' => false,
                'phone_type' => 'company', // Add phone_type to distinguish from personal
            ]
        );

        // Format full phone number with country code
        $fullPhoneNumber = '+'.$countryCode.$phoneNumber;

        // Send SMS using SmsService
        $result = $smsService->sendVerificationCode($fullPhoneNumber, $code);

        if (! $result['success']) {
            Log::error('SMS Sending Failed: '.$result['message']);

            return response()->json([
                'errors' => ['phoneNumber' => ['Failed to send verification code. Please try again later.']],
            ], 500);
        }

        // Record the OTP send in the log
        OtpSendLog::create([
            'user_id' => $user->id,
            'phone_number' => $phoneNumber,
            'country_code' => $countryCode,
            'ip_address' => $request->ip(),
            'sent_at' => now(),
        ]);

        return response()->json(['message' => $this->getMessage(Auth::user(), 'companyPhoneVerificationCodeSentSuccessfully')]);
    }

    /**
     * Verify the company phone number with the provided OTP code
     */
    public function verifyCompanyPhoneNumber(Request $request)
    {
        // Get active countries for validation
        $activeCountryCodes = Country::active()->pluck('country_code')->toArray();

        $validator = Validator::make($request->all(), [
            'phoneNumber' => 'required|string|max:20',
            'countryCode' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($activeCountryCodes) {
                    if (! in_array($value, $activeCountryCodes)) {
                        $fail('The selected country is not available for phone verification.');
                    }
                },
            ],
            'otp' => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = Auth::user();
        $phoneNumber = $request->phoneNumber;
        $countryCode = str_replace('+', '', $request->countryCode); // Remove + prefix
        $otp = $request->otp;

        // Find the verification record for company phone
        $verification = PhoneVerification::where('user_id', $user->id)
            ->where('phone_number', $phoneNumber)
            ->where('country_code', $countryCode)
            ->where('phone_type', 'company')
            ->first();

        if (! $verification) {
            throw ValidationException::withMessages([
                'otp' => ['No verification code found for this phone number.'],
            ]);
        }

        // Check if the code has expired
        if (now()->isAfter($verification->expires_at)) {
            throw ValidationException::withMessages([
                'otp' => ['Verification code has expired. Please request a new one.'],
            ]);
        }

        // Check if the code matches
        if ($verification->verification_code !== $otp) {
            throw ValidationException::withMessages([
                'otp' => ['Invalid verification code.'],
            ]);
        }

        // Mark the company phone as verified
        $verification->update([
            'verified' => true,
        ]);

        // Update user verification status with company phone
        $userVerification = $user->verification;

        if (! $userVerification) {
            $userVerification = UserVerification::create([
                'user_id' => $user->id,
                'stage' => 1,
                'max_transactions' => 3,
            ]);
        }

        $userVerification->update([
            'company_phone' => $phoneNumber,
            'company_phone_country_code' => $countryCode,
        ]);

        // Update user level
        $userVerification->updateUserLevel();

        return response()->json([
            'message' => 'Company phone number verified successfully',
            'user' => [
                'companyPhone' => $phoneNumber,
                'companyPhoneCountryCode' => $countryCode,
                'companyPhoneVerified' => true,
            ],
        ]);
    }
}
