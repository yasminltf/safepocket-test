<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\UserFeedback;
use App\Models\ReviewSubject;
use App\TransactionStatus;

class ReviewController extends Controller
{
    /**
     * Submit a review for a transaction
     */
    public function submitReview(Request $request, $referenceCode)
    {
        try {
            $user = Auth::user();
            $transaction = Transaction::where('reference_code', $referenceCode)->firstOrFail();

            // Check if user is part of this transaction
            if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'You are not authorized to review this transaction.'
                ], 403);
            }

            // Check if transaction is completed (delivered)
            if ($transaction->status !== TransactionStatus::DELIVERED->value) {
                return response()->json([
                    'success' => false,
                    'message' => 'Transaction must be completed before submitting a review.'
                ], 400);
            }

            // Validate request
            $validated = $request->validate([
                'reviewed_user_id' => 'required|exists:users,id',
                'ratings' => 'required|array',
                'ratings.*' => 'required|integer|min:1|max:5',
            ]);

            // Check if the reviewed user is the other party in the transaction
            $otherParty = $transaction->getOtherParty($user->id);
            if (!$otherParty || $otherParty->id != $validated['reviewed_user_id']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid user to review.'
                ], 400);
            }

            // Check if user has already reviewed this transaction
            $existingReview = UserFeedback::where('transaction_id', $transaction->id)
                ->where('reviewer_id', $user->id)
                ->where('reviewed_user_id', $validated['reviewed_user_id'])
                ->first();

            if ($existingReview) {
                return response()->json([
                    'success' => false,
                    'message' => 'You have already reviewed this transaction.'
                ], 400);
            }

            // Get active review subjects
            $reviewSubjects = ReviewSubject::active()->ordered()->get();

            DB::beginTransaction();

            try {
                // Create feedback for each subject
                foreach ($reviewSubjects as $subject) {
                    if (isset($validated['ratings'][$subject->id])) {
                        UserFeedback::create([
                            'transaction_id' => $transaction->id,
                            'reviewer_id' => $user->id,
                            'reviewed_user_id' => $validated['reviewed_user_id'],
                            'review_subject_id' => $subject->id,
                            'rating' => $validated['ratings'][$subject->id],
                        ]);
                    }
                }

                DB::commit();

                return response()->json([
                    'success' => true,
                    'message' => 'Review submitted successfully.'
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while submitting the review: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get review subjects
     */
    public function getReviewSubjects()
    {
        try {
            $subjects = ReviewSubject::active()->ordered()->get();

            return response()->json([
                'success' => true,
                'data' => $subjects
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching review subjects.'
            ], 500);
        }
    }

    /**
     * Check if user can review a transaction
     */
    public function canReview($referenceCode)
    {
        try {
            \Log::info('canReview called for transaction: ' . $referenceCode);
            
            $user = Auth::user();
            if (!$user) {
                \Log::error('No authenticated user found');
                return response()->json([
                    'success' => false,
                    'can_review' => false,
                    'message' => 'User not authenticated.'
                ], 401);
            }
            
            \Log::info('User authenticated: ' . $user->id);
            
            $transaction = Transaction::where('reference_code', $referenceCode)->firstOrFail();
            \Log::info('Transaction found: ' . $transaction->id . ', status: ' . $transaction->status);

            // Check if user is part of this transaction
            if ($transaction->buyer_id !== $user->id && $transaction->seller_id !== $user->id) {
                \Log::warning('User not authorized for transaction', [
                    'user_id' => $user->id,
                    'buyer_id' => $transaction->buyer_id,
                    'seller_id' => $transaction->seller_id
                ]);
                return response()->json([
                    'success' => false,
                    'can_review' => false,
                    'message' => 'You are not authorized to review this transaction.'
                ]);
            }

            // Check if transaction is completed
            if ($transaction->status !== TransactionStatus::DELIVERED->value) {
                \Log::info('Transaction not delivered, status: ' . $transaction->status);
                return response()->json([
                    'success' => false,
                    'can_review' => false,
                    'message' => 'Transaction must be completed before submitting a review.'
                ]);
            }

            // Check if user has already reviewed this transaction
            $otherParty = $transaction->getOtherParty($user->id);
            \Log::info('Other party found: ' . ($otherParty ? $otherParty->id : 'null'));
            
            $existingReview = UserFeedback::where('transaction_id', $transaction->id)
                ->where('reviewer_id', $user->id)
                ->where('reviewed_user_id', $otherParty->id)
                ->first();
                
            \Log::info('Existing review found: ' . ($existingReview ? 'yes' : 'no'));

            return response()->json([
                'success' => true,
                'can_review' => !$existingReview,
                'other_party' => $otherParty,
                'message' => $existingReview ? 'You have already reviewed this transaction.' : null
            ]);

        } catch (\Exception $e) {
            \Log::error('Error in canReview method', [
                'transaction_reference_code' => $referenceCode,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'can_review' => false,
                'message' => 'An error occurred while checking review eligibility: ' . $e->getMessage()
            ], 500);
        }
    }
}
