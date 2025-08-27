<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AdminTwoFactorCode extends Model
{
    protected $fillable = [
        'admin_email',
        'code',
        'action_type',
        'target_type',
        'target_id',
        'expires_at',
        'used_at',
        'action_data',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at' => 'datetime',
        'action_data' => 'array',
    ];

    /**
     * Generate a new 2FA code for an admin action
     */
    public static function generateCode(
        string $adminEmail,
        string $actionType,
        string $targetType,
        int $targetId,
        array $actionData = []
    ): self {
        // Clean up expired codes
        static::cleanupExpiredCodes();

        // Invalidate any existing codes for the same action
        static::where('admin_email', $adminEmail)
            ->where('action_type', $actionType)
            ->where('target_type', $targetType)
            ->where('target_id', $targetId)
            ->whereNull('used_at')
            ->update(['used_at' => now()]);

        // Generate new code
        $code = Str::upper(Str::random(config('app.admin_2fa.code_length', 6)));
        $expiryMinutes = config('app.admin_2fa.code_expiry_minutes', 10);

        return static::create([
            'admin_email' => $adminEmail,
            'code' => $code,
            'action_type' => $actionType,
            'target_type' => $targetType,
            'target_id' => $targetId,
            'expires_at' => now()->addMinutes($expiryMinutes),
            'action_data' => $actionData,
        ]);
    }

    /**
     * Verify a 2FA code
     */
    public static function verifyCode(
        string $code,
        string $adminEmail,
        string $actionType,
        string $targetType,
        int $targetId
    ): ?self {
        $codeRecord = static::where('code', $code)
            ->where('admin_email', $adminEmail)
            ->where('action_type', $actionType)
            ->where('target_type', $targetType)
            ->where('target_id', $targetId)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();

        if ($codeRecord) {
            $codeRecord->update(['used_at' => now()]);
        }

        return $codeRecord;
    }

    /**
     * Check if code is expired
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }

    /**
     * Check if code is used
     */
    public function isUsed(): bool
    {
        return !is_null($this->used_at);
    }

    /**
     * Clean up expired codes
     */
    public static function cleanupExpiredCodes(): void
    {
        static::where('expires_at', '<', now()->subHours(24))->delete();
    }
}
