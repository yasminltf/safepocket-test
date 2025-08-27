<?php

namespace App\Services;

use App\Mail\AdminTwoFactorCodeMail;
use App\Models\AdminTwoFactorCode;
use Illuminate\Support\Facades\Mail;

class AdminTwoFactorService
{
    /**
     * Generate and send a 2FA code for an admin action
     */
    public function generateAndSendCode(
        string $actionType,
        string $targetType,
        int $targetId,
        array $actionData = []
    ): AdminTwoFactorCode {
        $adminEmail = config('app.admin_2fa.email');
        
        // Generate the code
        $twoFactorCode = AdminTwoFactorCode::generateCode(
            $adminEmail,
            $actionType,
            $targetType,
            $targetId,
            $actionData
        );

        // Generate action description for email
        $actionDescription = $this->getActionDescription($actionType, $targetType);

        // Send the email
        Mail::to($adminEmail)->send(
            new AdminTwoFactorCodeMail($twoFactorCode, $actionDescription)
        );

        return $twoFactorCode;
    }

    /**
     * Verify a 2FA code
     */
    public function verifyCode(
        string $code,
        string $actionType,
        string $targetType,
        int $targetId
    ): array {
        $adminEmail = config('app.admin_2fa.email');
        
        $codeRecord = AdminTwoFactorCode::verifyCode(
            $code,
            $adminEmail,
            $actionType,
            $targetType,
            $targetId
        );

        if (!$codeRecord) {
            return [
                'success' => false,
                'message' => 'Invalid or expired code. Please request a new code.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Code verified successfully.',
            'code_record' => $codeRecord
        ];
    }

    /**
     * Get a human-readable description for an action
     */
    private function getActionDescription(string $actionType, string $targetType): string
    {
        $descriptions = [
            'approve_verification' => 'Approve User Identity Verification',
            'reject_verification' => 'Reject User Identity Verification',
            'approve_address' => 'Approve User Address Verification',
            'reject_address' => 'Reject User Address Verification',
        ];

        return $descriptions[$actionType] ?? 'Admin Action Verification';
    }

    /**
     * Check if a pending code exists for an action
     */
    public function hasPendingCode(
        string $actionType,
        string $targetType,
        int $targetId
    ): bool {
        $adminEmail = config('app.admin_2fa.email');
        
        return AdminTwoFactorCode::where('admin_email', $adminEmail)
            ->where('action_type', $actionType)
            ->where('target_type', $targetType)
            ->where('target_id', $targetId)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->exists();
    }

    /**
     * Get time remaining for the most recent code
     */
    public function getCodeTimeRemaining(
        string $actionType,
        string $targetType,
        int $targetId
    ): ?int {
        $adminEmail = config('app.admin_2fa.email');
        
        $code = AdminTwoFactorCode::where('admin_email', $adminEmail)
            ->where('action_type', $actionType)
            ->where('target_type', $targetType)
            ->where('target_id', $targetId)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$code) {
            return null;
        }

        return $code->expires_at->diffInSeconds(now());
    }
}
