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

        $deviceType = $request->device_type ?? 'web';
        $deviceInfo = $request->device_info ?? $this->getDeviceInfo($request);

        // Try to find an exact token match for this user
        $tokenRecord = FcmToken::where('user_id', $user->id)
            ->where('token', $request->token)
            ->first();

        $action = 'updated';

        if (! $tokenRecord) {
            // Otherwise, reuse the existing record for this device type (if any)
            $tokenRecord = FcmToken::where('user_id', $user->id)
                ->where('device_type', $deviceType)
                ->orderByDesc('last_used_at')
                ->first();
        }

        $attributes = [
            'token' => $request->token,
            'device_type' => $deviceType,
            'device_info' => $deviceInfo,
            'is_active' => true,
            'last_used_at' => now(),
        ];

        if ($tokenRecord) {
            $tokenRecord->update($attributes);
        } else {
            $tokenRecord = FcmToken::create(array_merge($attributes, [
                'user_id' => $user->id,
            ]));

            $action = 'created';
        }

        // Deactivate any other tokens for the same device type to keep one active entry
        FcmToken::where('user_id', $user->id)
            ->where('device_type', $deviceType)
            ->where('id', '!=', $tokenRecord->id)
            ->update(['is_active' => false]);

        Log::info(sprintf(
            'FCM token %s for device_type %s => %s user_id : %d',
            $action,
            $deviceType,
            $tokenRecord->token,
            $tokenRecord->user_id
        ));

        return response()->json([
            'success' => true,
            'message' => $action === 'created'
                ? 'FCM token registered successfully'
                : 'FCM token updated successfully',
            'token_id' => $tokenRecord->id
        ], $action === 'created' ? 201 : 200);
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
