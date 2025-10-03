<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OtpSendLog extends Model
{
    protected $fillable = [
        'user_id',
        'phone_number',
        'country_code',
        'ip_address',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns the OTP send log.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if user has exceeded daily OTP limit
     */
    public static function hasExceededDailyLimit(int $userId, int $limit = 3): bool
    {
        $count = self::where('user_id', $userId)
            ->whereDate('sent_at', today())
            ->count();

        return $count >= $limit;
    }

    /**
     * Get the count of OTPs sent today for a user
     */
    public static function getTodayCount(int $userId): int
    {
        return self::where('user_id', $userId)
            ->whereDate('sent_at', today())
            ->count();
    }
}
