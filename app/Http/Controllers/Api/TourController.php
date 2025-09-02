<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TourController extends Controller
{
    /**
     * Get the completion status of a specific tour for the authenticated user
     */
    public function getTourStatus(Request $request, string $tourName): JsonResponse
    {
        $user = $request->user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $completed = $user->hasCompletedTour($tourName);

        return response()->json([
            'tour_name' => $tourName,
            'completed' => $completed
        ]);
    }

    /**
     * Mark a tour as completed for the authenticated user
     */
    public function markTourCompleted(Request $request): JsonResponse
    {
        $request->validate([
            'tour_name' => 'required|string|max:255'
        ]);

        $user = $request->user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $tourName = $request->input('tour_name');
        $user->completeTour($tourName);

        return response()->json([
            'message' => 'Tour marked as completed',
            'tour_name' => $tourName,
            'completed' => true
        ]);
    }

    /**
     * Reset a specific tour for the authenticated user
     */
    public function resetTour(Request $request): JsonResponse
    {
        $request->validate([
            'tour_name' => 'required|string|max:255'
        ]);

        $user = $request->user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $tourName = $request->input('tour_name');
        $user->resetTour($tourName);

        return response()->json([
            'message' => 'Tour reset successfully',
            'tour_name' => $tourName,
            'completed' => false
        ]);
    }

    /**
     * Reset all tours for the authenticated user
     */
    public function resetAllTours(Request $request): JsonResponse
    {
        $user = $request->user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $user->resetAllTours();

        return response()->json([
            'message' => 'All tours reset successfully'
        ]);
    }

    /**
     * Get all completed tours for the authenticated user
     */
    public function getCompletedTours(Request $request): JsonResponse
    {
        $user = $request->user();
        
        if (!$user) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return response()->json([
            'completed_tours' => $user->completed_tours ?? []
        ]);
    }
}
