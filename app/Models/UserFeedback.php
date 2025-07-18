<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserFeedback extends Model
{
    use HasFactory;

    protected $table = 'user_feedbacks';

    protected $fillable = [
        'transaction_id',
        'reviewer_id',
        'reviewed_user_id',
        'review_subject_id',
        'rating',
        'comment'
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    /**
     * Get the transaction this feedback is for
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the user who gave the review
     */
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    /**
     * Get the user who received the review
     */
    public function reviewedUser()
    {
        return $this->belongsTo(User::class, 'reviewed_user_id');
    }

    /**
     * Get the review subject
     */
    public function reviewSubject()
    {
        return $this->belongsTo(ReviewSubject::class);
    }

    /**
     * Scope for feedbacks given by a specific user
     */
    public function scopeByReviewer($query, $userId)
    {
        return $query->where('reviewer_id', $userId);
    }

    /**
     * Scope for feedbacks received by a specific user
     */
    public function scopeForReviewedUser($query, $userId)
    {
        return $query->where('reviewed_user_id', $userId);
    }

    /**
     * Scope for feedbacks for a specific transaction
     */
    public function scopeForTransaction($query, $transactionId)
    {
        return $query->where('transaction_id', $transactionId);
    }
}
