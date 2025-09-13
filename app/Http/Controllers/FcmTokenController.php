<?php

namespace App\Http\Controllers;

use App\Models\FcmToken;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class FcmTokenController extends Controller
{
    /**
     * Register or update FCM token for the authenticated user
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string|max:500',
            'device_type' => 'nullable|string|in:web,android,ios',
            'device_info' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();

        // Check if token already exists for this user
        $existingToken = FcmToken::where('user_id', $user->id)
            ->where('token', $request->token)
            ->first();

        if ($existingToken) {
            // Update existing token
            $existingToken->update([
                'is_active' => true,
                'last_used_at' => now(),
                'device_type' => $request->device_type ?? 'web',
                'device_info' => $request->device_info,
            ]);

            Log::info('Fcm token updated to ' . $existingToken->token . 'user_id : ' . $existingToken->user_id);

            return response()->json([
                'success' => true,
                'message' => 'FCM token updated successfully',
                'token_id' => $existingToken->id
            ]);
        }

        // Create new token
        $fcmToken = FcmToken::create([
            'user_id' => $user->id,
            'token' => $request->token,
            'device_type' => $request->device_type ?? 'web',
            'device_info' => $request->device_info ?? $this->getDeviceInfo($request),
            'is_active' => true,
            'last_used_at' => now(),
        ]);

        Log::info('FCM token created to ' . $fcmToken->token . 'user_id : ' . $fcmToken->user_id);

        return response()->json([
            'success' => true,
            'message' => 'FCM token registered successfully',
            'token_id' => $fcmToken->id
        ], 201);
    }

    /**
     * Remove FCM token for the authenticated user
     */
    public function destroy(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Token is required',
            ], 422);
        }

        $user = $request->user();

        $deleted = FcmToken::where('user_id', $user->id)
            ->where('token', $request->token)
            ->delete();

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'FCM token removed successfully'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'FCM token not found'
        ], 404);
    }

    /**
     * Get device information from request
     */
    private function getDeviceInfo(Request $request): string
    {
        $userAgent = $request->header('User-Agent');
        $browser = 'Unknown';
        $os = 'Unknown';

        // Simple browser detection
        if (strpos($userAgent, 'Chrome') !== false) {
            $browser = 'Chrome';
        } elseif (strpos($userAgent, 'Firefox') !== false) {
            $browser = 'Firefox';
        } elseif (strpos($userAgent, 'Safari') !== false) {
            $browser = 'Safari';
        } elseif (strpos($userAgent, 'Edge') !== false) {
            $browser = 'Edge';
        }

        // Simple OS detection
        if (strpos($userAgent, 'Windows') !== false) {
            $os = 'Windows';
        } elseif (strpos($userAgent, 'Mac') !== false) {
            $os = 'macOS';
        } elseif (strpos($userAgent, 'Linux') !== false) {
            $os = 'Linux';
        } elseif (strpos($userAgent, 'Android') !== false) {
            $os = 'Android';
        } elseif (strpos($userAgent, 'iOS') !== false) {
            $os = 'iOS';
        }

        return $browser . ' on ' . $os;
    }
}
