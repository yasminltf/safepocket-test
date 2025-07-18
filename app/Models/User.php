<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Address;
class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'locale',
        'google_id',
        'avatar',
        'social_provider',
        'first_name',
        'middle_name',
        'last_name',
        'date_of_birth',
        'gender',
        'profile_image',
        'user_level',
        'two_factor_enabled',
        'pin',
        'pin_enabled',
        'balance',
        'email_verified_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'date_of_birth' => 'date',
            'two_factor_enabled' => 'boolean',
            'pin_enabled' => 'boolean',
            'balance' => 'float',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return in_array($this->email, [
            'skhammari@safepocket.eu',
            'admin@safepocket.eu'
        ]);
    }

    public function verification()
    {
        return $this->hasOne(UserVerification::class);
    }

    public function phoneVerification()
    {
        return $this->hasOne(PhoneVerification::class);
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function canCreateTransaction()
    {
        $phoneVerified = $this->phoneVerification && $this->phoneVerification->verified;
        return $this->email_verified_at !== null && $phoneVerified && $this->isPersonalInfoComplete();
    }

    public function isPersonalInfoComplete()
    {
        return $this->first_name !== null && $this->last_name !== null && $this->date_of_birth !== null && $this->gender !== null;
    }

    public function name() {
        return $this->getFullNameAttribute() ?? $this->name;
    }

    /**
     * Get the full name of the user.
     *
     * @return string
     */
    public function getFullNameAttribute()
    {
        if ($this->first_name && $this->last_name) {
            return trim(implode(' ', array_filter([$this->first_name, $this->middle_name, $this->last_name])));
        }
        return null;
    }

    public function getVerifiedAttribute()
    {
        return $this->email_verified_at !== null && $this->phoneVerification && $this->phoneVerification->verified && $this->isPersonalInfoComplete() && $this->addresses->where('status', 'verified')->count() > 0;
    }

    /**
     * Get the avatar URL for the user.
     * Prioritizes uploaded profile image over social auth avatar.
     *
     * @return string
     */
    public function getAvatarAttribute($value)
    {
        // If user has uploaded a profile image, use that
        if ($this->profile_image) {
            return '/storage/' . $this->profile_image . '?v=' . $this->updated_at->timestamp;
        }

        // Otherwise, use social auth avatar if available
        if ($value) {
            return $value;
        }

        // Fallback to generated avatar
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=22D15E';
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function devices()
    {
        return $this->hasMany(UserDevice::class);
    }

    /**
     * Get all transactions where user is either buyer or seller
     */
    public function transactions()
    {
        return Transaction::where('buyer_id', $this->id)
                          ->orWhere('seller_id', $this->id)
                          ->orderBy('created_at', 'desc');
    }

    /**
     * Get transactions where user is the buyer
     */
    public function buyerTransactions()
    {
        return $this->hasMany(Transaction::class, 'buyer_id');
    }

    /**
     * Get transactions where user is the seller
     */
    public function sellerTransactions()
    {
        return $this->hasMany(Transaction::class, 'seller_id');
    }

    /**
     * Get transactions created by this user
     */
    public function createdTransactions()
    {
        return $this->hasMany(Transaction::class, 'created_by_user_id');
    }

    /**
     * Get wallet transactions for this user
     */
    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    /**
     * Get wallet invoices for this user
     */
    public function walletInvoices()
    {
        return $this->hasMany(WalletInvoice::class);
    }

    /**
     * Get transaction invoices for this user
     */
    public function transactionInvoices()
    {
        return $this->hasMany(TransactionInvoice::class);
    }

    /**
     * Get bank accounts for this user
     */
    public function bankAccounts()
    {
        return $this->hasMany(BankAccount::class);
    }

    /**
     * Get notifications for this user
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Get unread notifications count
     */
    public function unreadNotificationsCount()
    {
        return $this->notifications()->unread()->count();
    }

    /**
     * Get FCM tokens for this user
     */
    public function fcmTokens()
    {
        return $this->hasMany(FcmToken::class);
    }

    /**
     * Get active FCM tokens for this user
     */
    public function activeFcmTokens()
    {
        return $this->fcmTokens()->active();
    }

    /**
     * Get feedbacks given by this user
     */
    public function givenFeedbacks()
    {
        return $this->hasMany(UserFeedback::class, 'reviewer_id');
    }

    /**
     * Get feedbacks received by this user
     */
    public function receivedFeedbacks()
    {
        return $this->hasMany(UserFeedback::class, 'reviewed_user_id');
    }

    /**
     * Get average rating for this user
     */
    public function getAverageRatingAttribute()
    {
        $feedbacks = $this->receivedFeedbacks()->with('reviewSubject')->get();
        
        if ($feedbacks->isEmpty()) {
            return 0;
        }

        $totalRating = $feedbacks->sum('rating');
        $totalFeedbacks = $feedbacks->count();
        
        return round($totalRating / $totalFeedbacks, 1);
    }

    /**
     * Get average rating by subject for this user
     */
    public function getAverageRatingBySubject($subjectId)
    {
        $feedbacks = $this->receivedFeedbacks()
            ->where('review_subject_id', $subjectId)
            ->get();
        
        if ($feedbacks->isEmpty()) {
            return 0;
        }

        $totalRating = $feedbacks->sum('rating');
        $totalFeedbacks = $feedbacks->count();
        
        return round($totalRating / $totalFeedbacks, 1);
    }
}
