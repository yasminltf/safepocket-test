<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class UserVerificationController extends Controller
{
    public function showUserLevel()
    {
        $user = Auth::user();
        $verification = $user->verification;
        
        if (!$verification) {
            $verification = UserVerification::create([
                'user_id' => Auth::id(),
                'stage' => 1,
                'max_transactions' => 3
            ]);
        }

        return Inertia::render('Profile/Components/UserLevel', [
            'stageOneStatus' => [
                'phone' => $verification->phone_verified,
                'biometric' => $verification->biometric_verified,
                'address' => $verification->address_verified,
                'maxTransactions' => $verification->max_transactions
            ],
            'stageTwoStatus' => [
                'phone' => false,
                'biometric' => false,
                'address' => false,
                'maxTransactions' => 3
            ],
            'currentStage' => $verification->stage
        ]);
    }

    public function updatePhoneNumber(Request $request)
    {
        $request->validate([
            'phone_number' => 'required|string|max:20'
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
            'phone_number' => $request->phone_number,
            'phone_verified' => true
        ]);
        
        // Update user's phone number as well
        User::where('id', $user->id)->update([
            'phone_number' => $request->phone_number
        ]);
        
        // Update user level
        $verification->updateUserLevel();

        return back()->with('success', 'Phone number verified successfully');
    }

    public function updateAddress(Request $request)
    {
        $request->validate([
            'address' => 'required|string|max:255'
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
        
        // Update user level
        $verification->updateUserLevel();

        return back()->with('success', 'Address verified successfully');
    }

    public function submitPassportVerification(Request $request)
    {
        $request->validate([
            'id_front' => 'required|image|max:5120', // 5MB max
            'selfie_video' => 'required|file|mimes:mp4,mov,avi|max:20480', // 20MB max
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

        // Store passport image
        $frontPath = $request->file('id_front')->store('id-documents', 'private');
        
        // Store selfie video
        $videoPath = $request->file('selfie_video')->store('selfie-videos', 'private');

        $verification->update([
            'id_type' => 'passport',
            'verification_method' => 'passport',
            'id_front_path' => $frontPath,
            'selfie_video_path' => $videoPath,
            'verification_status' => 'pending',
            'biometric_verified' => false // Will be set to true after admin approval
        ]);

        return redirect()->route('profile.verification', [
            'verificationMethod' => 'passport',
            'status' => 'pending'
        ])->with('success', 'Passport verification submitted successfully. Waiting for admin approval.');
    }

    public function submitNationalIdVerification(Request $request)
    {
        $request->validate([
            'id_front' => 'required|image|max:5120', // 5MB max
            'id_back' => 'required|image|max:5120', // 5MB max
            'selfie_video' => 'required|file|mimes:mp4,mov,avi|max:20480', // 20MB max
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

        // Store ID images
        $frontPath = $request->file('id_front')->store('id-documents', 'private');
        $backPath = $request->file('id_back')->store('id-documents', 'private');
        
        // Store selfie video
        $videoPath = $request->file('selfie_video')->store('selfie-videos', 'private');

        $verification->update([
            'id_type' => 'national_id',
            'verification_method' => 'national_id',
            'id_front_path' => $frontPath,
            'id_back_path' => $backPath,
            'selfie_video_path' => $videoPath,
            'verification_status' => 'pending',
            'biometric_verified' => false // Will be set to true after admin approval
        ]);

        return redirect()->route('profile.verification', [
            'verificationMethod' => 'national_id',
            'status' => 'pending'
        ])->with('success', 'National ID verification submitted successfully. Waiting for admin approval.');
    }

    public function submitDriverLicenseVerification(Request $request)
    {
        $request->validate([
            'id_front' => 'required|image|max:5120', // 5MB max
            'id_back' => 'required|image|max:5120', // 5MB max
            'selfie_video' => 'required|file|mimes:mp4,mov,avi|max:20480', // 20MB max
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

        // Store license images
        $frontPath = $request->file('id_front')->store('id-documents', 'private');
        $backPath = $request->file('id_back')->store('id-documents', 'private');
        
        // Store selfie video
        $videoPath = $request->file('selfie_video')->store('selfie-videos', 'private');

        $verification->update([
            'id_type' => 'driver_license',
            'verification_method' => 'driver_license',
            'id_front_path' => $frontPath,
            'id_back_path' => $backPath,
            'selfie_video_path' => $videoPath,
            'verification_status' => 'pending',
            'biometric_verified' => false // Will be set to true after admin approval
        ]);

        return redirect()->route('profile.verification', [
            'verificationMethod' => 'driver_license',
            'status' => 'pending'
        ])->with('success', 'Driver License verification submitted successfully. Waiting for admin approval.');
    }

    public function getVerificationStatus()
    {
        $user = Auth::user();
        $verification = $user->verification;
        
        if (!$verification) {
            return response()->json([
                'verified' => false,
                'status' => null,
                'method' => null
            ]);
        }
        
        return response()->json([
            'verified' => $verification->biometric_verified,
            'status' => $verification->verification_status,
            'method' => $verification->verification_method,
            'user_level' => $user->user_level
        ]);
    }
} 