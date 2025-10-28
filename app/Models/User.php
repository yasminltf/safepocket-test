<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;
use Spatie\Permission\Traits\HasRoles;
use App\Models\Address;
use Stephenjude\FilamentTwoFactorAuthentication\TwoFactorAuthenticatable;
use Spatie\LaravelPasskeys\Models\Concerns\HasPasskeys;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail, HasPasskeys
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, TwoFactorAuthenticatable;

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
        'user_type',
        'company_name',
        'registration_number',
        'vat_number',
        'legal_address',
        'operational_address',
        'country_of_incorporation',
        'official_email',
        'contact_phone',
        'website_url',
        'company_logo',
        'two_factor_enabled',
        'pin',
        'pin_enabled',
        'balance',
        'email_verified_at',
        'status',
        'is_admin',
        'suspended_at',
        'suspension_reason',
        'terms_accepted_at',
        'terms_version',
        'is_trusted_merchant',
        'success_rate',
        'total_transactions',
        'successful_transactions',
        'monthly_limit',
        'trusted_merchant_approved_at',
        'trusted_merchant_approved_by',
        'discount_percent',
        'deletion_requested_at',
        'nationality_id',
        'residency_country_id',
        'completed_tours',
        'facebook_id',
        'facebook_token',
        'facebook_refresh_token',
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
            'suspended_at' => 'datetime',
            'is_admin' => 'boolean',
            'terms_accepted_at' => 'datetime',
            'is_trusted_merchant' => 'boolean',
            'success_rate' => 'decimal:2',
            'monthly_limit' => 'decimal:2',
            'trusted_merchant_approved_at' => 'datetime',
            'discount_percent' => 'decimal:2',
            'deletion_requested_at' => 'datetime',
            'completed_tours' => 'array',
        ];
    }

    /**
     * Check if user has completed a specific tour
     */
    public function hasCompletedTour(string $tourName): bool
    {
        $completedTours = $this->completed_tours ?? [];
        return in_array($tourName, $completedTours);
    }

    /**
     * Mark a tour as completed for this user
     */
    public function completeTour(string $tourName): void
    {
        $completedTours = $this->completed_tours ?? [];
        if (!in_array($tourName, $completedTours)) {
            $completedTours[] = $tourName;
            $this->update(['completed_tours' => $completedTours]);
        }
    }

    /**
     * Reset a specific tour (mark as not completed)
     */
    public function resetTour(string $tourName): void
    {
        $completedTours = $this->completed_tours ?? [];
        $completedTours = array_values(array_filter($completedTours, fn($tour) => $tour !== $tourName));
        $this->update(['completed_tours' => $completedTours]);
    }

    /**
     * Reset all tours for this user
     */
    public function resetAllTours(): void
    {
        $this->update(['completed_tours' => []]);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_admin;
    }

    public function verification()
    {
        return $this->hasOne(UserVerification::class);
    }

    public function phoneVerification()
    {
        return $this->hasOne(PhoneVerification::class)->where('phone_type', 'personal');
    }

    public function companyPhoneVerification()
    {
        return $this->hasOne(PhoneVerification::class)->where('phone_type', 'company');
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function canCreateTransaction()
    {
        // Companies can create unlimited transactions if email verified and company info complete
        if ($this->user_type === 'company') {
            $emailVerified = $this->email_verified_at !== null;
            $companyInfoComplete = $this->isCompanyInfoComplete();
            $verification = $this->verification && $this->verification->verification_status === 'approved';

            return $emailVerified && $companyInfoComplete && $verification;
        }

        $phoneVerified = $this->phoneVerification && $this->phoneVerification->verified;
        $emailVerified = $this->email_verified_at !== null;
        $personalInfoComplete = $this->isPersonalInfoComplete();

        // Get current verification config - use 'starter' as default if user_level is null
        $userLevel = $this->calculateUserLevel() ?? 'starter';
        $config = \App\Models\VerificationConfig::getByLevel($userLevel);

        if (!$config || !$config->can_create_transactions) {
            return false;
        }

        return $emailVerified && $phoneVerified && $personalInfoComplete;
    }

    public function isVerificationApproved()
    {
        return $this->verification && $this->verification->verification_status === 'approved';
    }

    public function isVerificationPending()
    {
        return $this->verification && $this->verification->verification_status === 'pending';
    }

    public function calculateUserLevel()
    {
        $emailVerified = $this->email_verified_at !== null;
        $addressVerified = $this->verificationAddress && $this->verificationAddress->isApproved();
        $biometricVerified = $this->verification && $this->verification->verification_status === 'approved';

        if ($this->user_type === 'company' && $this->isCompanyInfoComplete() && $biometricVerified) {
            return 'trusted_merchant';
        }

        $phoneVerified = $this->phoneVerification && $this->phoneVerification->verified;

        $finalLevel = 'starter';

        if ($this->user_level === 'trusted_merchant') {
            $finalLevel = 'trusted_merchant';
            return $finalLevel;
        }

        if ($phoneVerified && $emailVerified) {
            $finalLevel = 'starter';
        }

        if ($phoneVerified && $emailVerified && $biometricVerified) {
            $finalLevel = 'intermediate';
        }

        if ($phoneVerified && $emailVerified && $biometricVerified && $addressVerified) {
            $finalLevel = 'advanced';
        }

        return $finalLevel;

    }

    public function personalInfoStatus()
    {
        $personalInfoBool = $this->first_name !== null && $this->last_name !== null && $this->date_of_birth !== null && $this->gender !== null && $this->nationality_id !== null;
        $personalInfoVerified = $this->phoneVerification && $this->phoneVerification->verified;
        return $personalInfoBool && $personalInfoVerified;
    }

    public function companyInfoStatus()
    {
        $companyInfoBool = $this->isCompanyInfoComplete();
        $companyInfoVerified = $this->verification && $this->verification->verification_status === 'approved';
        return $companyInfoBool && $companyInfoVerified;
    }

    public function canJoinTransaction()
    {
        $emailVerified = $this->email_verified_at !== null;

        // Check phone verification based on user type
        if ($this->user_type === 'company') {
            $phoneVerified = $this->companyPhoneVerification && $this->companyPhoneVerification->verified;
        } else {
            $phoneVerified = $this->phoneVerification && $this->phoneVerification->verified;
        }

        // Get current verification config - use 'starter' as default if user_level is null
        $userLevel = $this->user_level ?? 'starter';
        $config = \App\Models\VerificationConfig::getByLevel($userLevel);

        if (!$config || !$config->can_join_transactions) {
            return false;
        }

        return $emailVerified && $phoneVerified;
    }

    public function canWithdrawFunds()
    {
        // Get current verification config - use 'starter' as default if user_level is null
        $userLevel = $this->calculateUserLevel() ?? 'starter';
        $config = \App\Models\VerificationConfig::getByLevel($userLevel);

        if (!$config) {
            return false;
        }

        return $config->can_withdraw_funds;
    }

    /**
     * Get detailed withdrawal requirements and missing items
     */
    public function getWithdrawalRequirements()
    {
        $requirements = [
            'can_withdraw' => false,
            'current_level' => $this->user_level ?? 'starter',
            'required_level' => 'advanced',
            'missing_requirements' => [],
            'verification_status' => [
                'email' => $this->email_verified_at !== null,
                'phone' => $this->phoneVerification && $this->phoneVerification->verified,
                'biometric' => $this->verification && $this->verification->verification_status === 'approved',
                'address' => $this->verificationAddress && $this->verificationAddress->isApproved(),
            ]
        ];

        // Check if user can withdraw at current level
        if ($this->canWithdrawFunds()) {
            $requirements['can_withdraw'] = true;
            return $requirements;
        }

        // User cannot withdraw, check what's missing for advanced level
        if (!$requirements['verification_status']['biometric']) {
            $requirements['missing_requirements'][] = 'biometric';
        }

        if (!$requirements['verification_status']['address']) {
            $requirements['missing_requirements'][] = 'address';
        }

        return $requirements;
    }

    public function getMaxTransactionAmount()
    {
        // Companies have no transaction amount limits
        if ($this->user_type === 'company') {
            return PHP_FLOAT_MAX; // Unlimited
        }

        // Personal users or users with null user_type
        $userLevel = $this->user_level ?? 'starter';
        $config = \App\Models\VerificationConfig::getByLevel($userLevel);
        return $config ? $config->max_transaction_amount : 0;
    }

    public function getMaxOpenTransactions()
    {
        // Companies have no open transaction limits
        if ($this->user_type === 'company') {
            return PHP_INT_MAX; // Unlimited
        }

        // Personal users or users with null user_type
        $userLevel = $this->user_level ?? 'starter';
        $config = \App\Models\VerificationConfig::getByLevel($userLevel);
        return $config ? $config->max_open_transactions : 1;
    }

    public function getCurrentOpenTransactionsCount()
    {
        return $this->buyerTransactions()
            ->whereIn('status', [
                \App\TransactionStatus::PENDING->value,
                \App\TransactionStatus::WAITING_CONFIRMATION->value,
                \App\TransactionStatus::ACCEPTED->value,
            ])
            ->count() +
            $this->sellerTransactions()
            ->whereIn('status', [
                \App\TransactionStatus::PENDING->value,
                \App\TransactionStatus::WAITING_CONFIRMATION->value,
                \App\TransactionStatus::ACCEPTED->value,
            ])
            ->count();
    }

    public function canCreateTransactionWithAmount($amount)
    {
        if (!$this->canCreateTransaction()) {
            return false;
        }

        $maxAmount = $this->getMaxTransactionAmount();
        return $amount <= $maxAmount;
    }

    public function canJoinTransactionWithAmount($amount)
    {
        if (!$this->canJoinTransaction()) {
            return false;
        }

        $maxAmount = $this->getMaxTransactionAmount();
        return $amount <= $maxAmount;
    }

    public function hasReachedTransactionLimit()
    {
        // Companies have no transaction limits
        if ($this->user_type === 'company') {
            return false;
        }

        // Personal users or users with null user_type
        $currentCount = $this->getCurrentOpenTransactionsCount();
        $maxAllowed = $this->getMaxOpenTransactions();

        return $currentCount >= $maxAllowed;
    }

    /**
     * Check if user can create a new transaction (considering both permissions and limits)
     */
    public function canCreateNewTransaction()
    {
        // First check basic permissions
        if (!$this->canCreateTransaction()) {
            return false;
        }

        // Then check if user has reached their open transaction limit
        if ($this->hasReachedTransactionLimit()) {
            return false;
        }

        return true;
    }

    /**
     * Check if user can create a new transaction (only considering transaction limits)
     * This is used when user already has basic permissions but we want to check limits
     */
    public function canCreateNewTransactionConsideringLimits()
    {
        // Only check transaction limits, assume basic permissions are already verified
        return !$this->hasReachedTransactionLimit();
    }

    /**
     * Get detailed information about why user cannot create a transaction
     */
    public function getTransactionCreationRequirements()
    {
        $requirements = [
            'can_create' => false,
            'current_level' => $this->calculateUserLevel() ?? 'starter',
            'max_open_transactions' => $this->getMaxOpenTransactions(),
            'current_open_transactions' => $this->getCurrentOpenTransactionsCount(),
            'missing_requirements' => [],
            'verification_status' => [
                'email' => $this->email_verified_at !== null,
                'phone' => $this->user_type === 'company' ? ($this->companyPhoneVerification && $this->companyPhoneVerification->verified) : ($this->phoneVerification && $this->phoneVerification->verified),
                'personal_info' => $this->user_type === 'company' ? true : $this->isPersonalInfoComplete(),
                'company_info' => $this->user_type === 'company' ? $this->isCompanyInfoComplete() : true,
                'biometric' => $this->isVerificationApproved(),
                'biometric_pending' => $this->isVerificationPending(),
            ]
        ];

        // Check if user can create transactions at current level
        if ($this->canCreateTransaction()) {
            // Check if user has reached transaction limit
            if (!$this->hasReachedTransactionLimit()) {
                $requirements['can_create'] = true;
                return $requirements;
            } else {
                $requirements['missing_requirements'][] = 'transaction_limit_reached';
            }
        } else {
            // Check what's missing for basic transaction creation
            if (!$requirements['verification_status']['email']) {
                $requirements['missing_requirements'][] = 'email_verification';
            }
            if (!$requirements['verification_status']['phone']) {
                $requirements['missing_requirements'][] = 'phone_verification';
            }
            if (!$requirements['verification_status']['personal_info']) {
                $requirements['missing_requirements'][] = 'personal_info';
            }
            if (!$requirements['verification_status']['company_info']) {
                $requirements['missing_requirements'][] = 'company_info';
            }

            // Check for biometric verification requirement
            $userLevel = $this->calculateUserLevel() ?? 'starter';
            $config = \App\Models\VerificationConfig::getByLevel($userLevel);

            // If the config requires biometric verification and user doesn't have it
            if ($config && $config->requires_biometric && !$this->isVerificationApproved()) {
                $requirements['missing_requirements'][] = 'biometric_verification';
            }
        }

        return $requirements;
    }

    public function getCommissionRate()
    {
        // Use the new CommissionConfig system based on transaction amount
        // This method is kept for backward compatibility but should be updated to use transaction amount
        return 0.01; // Default 1% - should be calculated based on actual transaction amount
    }

    /**
     * Check if user has accepted the current terms and conditions
     */
    public function hasAcceptedTerms(): bool
    {
        $currentTermsVersion = '2025-07-31';
        return $this->terms_accepted_at && $this->terms_version === $currentTermsVersion;
    }

    /**
     * Get the current terms version
     */
    public static function getCurrentTermsVersion(): string
    {
        return '2025-07-31';
    }

    public function updateTransactionStats()
    {
        $allTransactions = $this->buyerTransactions()->get()->merge($this->sellerTransactions()->get());

        $totalTransactions = $allTransactions->count();
        $successfulTransactions = $allTransactions->whereIn('status', [
            \App\TransactionStatus::DELIVERED->value
        ])->count();

        $successRate = $totalTransactions > 0 ? ($successfulTransactions / $totalTransactions) * 100 : 0;

        $this->update([
            'total_transactions' => $totalTransactions,
            'successful_transactions' => $successfulTransactions,
            'success_rate' => round($successRate, 2)
        ]);

        // Check for trusted merchant eligibility
        if ($this->verification) {
            $this->verification->checkTrustedMerchantEligibility();
        }
    }

    public function approveTrustedMerchantStatus($approvedBy = null)
    {
        $this->update([
            'is_trusted_merchant' => true,
            'user_level' => 'trusted_merchant',
            'trusted_merchant_approved_at' => now(),
            'trusted_merchant_approved_by' => $approvedBy
        ]);
    }

    public function revokeTrustedMerchantStatus()
    {
        $this->update([
            'is_trusted_merchant' => false,
            'trusted_merchant_approved_at' => null,
            'trusted_merchant_approved_by' => null
        ]);

        // Recalculate user level
        if ($this->verification) {
            $this->verification->updateUserLevel();
        }
    }

    public function isPersonalInfoComplete()
    {
        if ($this->user_type == 'company'){
            return $this->isCompanyInfoComplete();
        }
        return $this->first_name !== null && $this->last_name !== null && $this->date_of_birth !== null && $this->gender !== null && $this->nationality_id !== null;
    }

    public function isCompanyInfoComplete()
    {
        $companyPhoneVerified = $this->companyPhoneVerification && $this->companyPhoneVerification->verified;

        return $this->company_name !== null &&
               $this->registration_number !== null &&
               $this->legal_address !== null &&
               $this->country_of_incorporation !== null &&
               $this->official_email !== null &&
               $companyPhoneVerified;
    }

    /**
     * Automatically detect and set user type based on provided data
     */
    public function detectAndSetUserType($data = [])
    {
        // If company_name is provided, set user_type to company
        if (isset($data['company_name']) && !empty($data['company_name'])) {
            $this->user_type = 'company';
            return 'company';
        }

        // If first_name or last_name is provided, set user_type to personal
        if ((isset($data['first_name']) && !empty($data['first_name'])) ||
            (isset($data['last_name']) && !empty($data['last_name']))) {
            $this->user_type = 'personal';
            return 'personal';
        }

        // If no clear indicator, don't change user_type
        return $this->user_type;
    }

    /**
     * Check if user has personal information filled
     */
    public function hasPersonalInfo()
    {
        return !empty($this->first_name) || !empty($this->last_name);
    }

    /**
     * Check if user has company information filled
     */
    public function hasCompanyInfo()
    {
        return !empty($this->company_name);
    }

    /**
     * Check if user can use a specific verification method based on user type
     */
    public function canUseVerificationMethod($method)
    {
        // All users (personal and company) can use all verification methods
        return in_array($method, ['passport', 'national_id', 'driving_license']);
    }

    /**
     * Get available verification methods for the user based on their type
     */
    public function getAvailableVerificationMethods()
    {
        // All users (personal and company) can use all verification methods
        return ['passport', 'national_id', 'driving_license'];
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
        if ($this->user_type == 'company') {
            return trim($this->company_name);
        }
        else if ($this->first_name && $this->last_name) {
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

    public function nationality()
    {
        return $this->belongsTo(Nationality::class);
    }

    public function residencyCountry()
    {
        return $this->belongsTo(Country::class, 'residency_country_id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function verificationAddress()
    {
        return $this->hasOne(VerificationAddress::class);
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
     * @return HasOne
     * Get User Google2fa information
     */
    public function google2fa(): HasOne
    {

        return $this->hasOne(Google2faSetting::class);
    }

    /**
     * @return bool
     *
     * get google 2fa is active
     */
    public function google2faEnabled(): bool
    {

        return $this->google2fa?->is_enabled ?? false;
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

    /**
     * Check if user is suspended
     */
    public function isSuspended(): bool
    {
        return $this->status === 'suspended';
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    /**
     * Suspend the user
     */
    public function suspend(string $reason = null): void
    {
        $this->update([
            'status' => 'suspended',
            'suspended_at' => now(),
            'suspension_reason' => $reason,
        ]);

        // Send suspension notification email
        // Mail::to($this->email)->send(new \App\Mail\UserSuspendedMail($this, $reason));
    }

    /**
     * Unsuspend the user
     */
    public function unsuspend(): void
    {
        $this->update([
            'status' => 'active',
            'suspended_at' => null,
            'suspension_reason' => null,
        ]);
    }

    public function hasMissingEmail(): bool
    {
        return str_ends_with($this->email, '@facebook.local');
    }
}
