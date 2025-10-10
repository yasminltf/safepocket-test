<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\DiscountService;
use App\Models\User;
use App\Traits\MessageHelper;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class DiscountCodeController extends Controller
{
    use MessageHelper;
    
    protected $discountService;

    public function __construct(DiscountService $discountService)
    {
        $this->discountService = $discountService;
    }

    /**
     * Validate and claim a discount code
     */
    public function validateCode(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string|max:50'
        ]);

        $user = Auth::user();
        $code = $request->input('code');

        $result = $this->discountService->claimDiscountCode($code, $user);

        return response()->json($result);
    }

    /**
     * Get user's discount code history
     */
    public function getUserHistory(): JsonResponse
    {
        $user = Auth::user();
        $history = $this->discountService->getUserDiscountHistory($user);

        return response()->json($history);
    }

    /**
     * Get active discount codes for user
     */
    public function getActiveCodes(): JsonResponse
    {
        $user = Auth::user();
        $activeCodes = $this->discountService->getUserDiscountHistory($user)['active_codes'];

        return response()->json([
            'active_codes' => $activeCodes
        ]);
    }

    /**
     * Get user's own discount codes
     */
    public function getMyCodes(): JsonResponse
    {
        $user = Auth::user();
        $codes = $this->discountService->getUserDiscountHistory($user)['my_codes'];

        return response()->json([
            'codes' => $codes
        ]);
    }

    /**
     * Get usages for a specific discount code
     */
    public function getCodeUsages($codeId): JsonResponse
    {
        $user = Auth::user();
        
        // Verify the user has access to this code
        $code = \App\Models\DiscountCode::where('id', $codeId)
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                      ->orWhereJsonContains('assigned_user_ids', $user->id);
            })
            ->first();

        if (!$code) {
            return $this->jsonMessage(Auth::user(), 'codeNotFoundOrAccessDenied', [], 404, false);
        }

        $usages = \App\Models\DiscountCodeUsage::where('discount_code_id', $codeId)
            ->where('user_id', $user->id)
            ->orderBy('used_at', 'desc')
            ->get();

        return response()->json([
            'usages' => $usages
        ]);
    }
}
