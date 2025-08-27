<?php

namespace App\Traits;

use App\Services\AdminTwoFactorService;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;

trait HasAdminTwoFactorActions
{
    /**
     * Create a 2FA protected action for verification approval
     */
    protected static function makeApproveVerificationAction(): Action
    {
        return Action::make('approve_verification')
            ->label('Approve Verification')
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->form(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'approve_verification',
                    'user_verification',
                    $record->id
                );

                if ($hasPendingCode) {
                    $timeRemaining = $twoFactorService->getCodeTimeRemaining(
                        'approve_verification',
                        'user_verification',
                        $record->id
                    );
                    
                    return [
                        TextInput::make('verification_code')
                            ->label('2FA Code')
                            ->helperText($timeRemaining ? "Code expires in " . gmdate('i:s', $timeRemaining) : 'Code expired')
                            ->placeholder('Enter 6-digit code')
                            ->required()
                            ->maxLength(6)
                            ->minLength(6),
                    ];
                }

                return [];
            })
            ->modalHeading(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'approve_verification',
                    'user_verification',
                    $record->id
                );

                return $hasPendingCode ? 'Enter 2FA Code' : 'Approve Verification';
            })
            ->modalDescription(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'approve_verification',
                    'user_verification',
                    $record->id
                );

                if ($hasPendingCode) {
                    return 'A 2FA code has been sent to the admin email. Please enter the code to proceed.';
                }

                return 'Are you sure you want to approve this verification? A 2FA code will be sent to the admin email.';
            })
            ->modalSubmitActionLabel(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'approve_verification',
                    'user_verification',
                    $record->id
                );

                return $hasPendingCode ? 'Verify & Approve' : 'Send 2FA Code';
            })
            ->visible(fn ($record) => $record->verification_status !== 'approved')
            ->action(function ($record, array $data) {
                return self::handle2FAAction($record, $data, 'approve_verification', function ($record) {
                    // Original approval logic
                    $record->update([
                        'verification_status' => 'approved',
                        'admin_comment' => 'Approved by admin on ' . now()->format('Y-m-d H:i:s') . ' (2FA verified)'
                    ]);

                    $record->updateUserLevel();
                    $record->sendVerificationApprovedNotification();

                    Notification::make()
                        ->title('Verification approved successfully')
                        ->body('User has been notified and their level has been updated.')
                        ->success()
                        ->send();
                });
            });
    }

    /**
     * Create a 2FA protected action for verification rejection
     */
    protected static function makeRejectVerificationAction(): Action
    {
        return Action::make('reject_verification')
            ->label('Reject Verification')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->form(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'reject_verification',
                    'user_verification',
                    $record->id
                );

                $fields = [
                    Textarea::make('rejection_reason')
                        ->label('Rejection Reason (Optional)')
                        ->placeholder('Please provide a reason for rejection...')
                        ->rows(3)
                        ->maxLength(500)
                ];

                if ($hasPendingCode) {
                    $timeRemaining = $twoFactorService->getCodeTimeRemaining(
                        'reject_verification',
                        'user_verification',
                        $record->id
                    );
                    
                    $fields[] = TextInput::make('verification_code')
                        ->label('2FA Code')
                        ->helperText($timeRemaining ? "Code expires in " . gmdate('i:s', $timeRemaining) : 'Code expired')
                        ->placeholder('Enter 6-digit code')
                        ->required()
                        ->maxLength(6)
                        ->minLength(6);
                }

                return $fields;
            })
            ->modalHeading(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'reject_verification',
                    'user_verification',
                    $record->id
                );

                return $hasPendingCode ? 'Enter 2FA Code to Reject' : 'Reject Verification';
            })
            ->modalSubmitActionLabel(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'reject_verification',
                    'user_verification',
                    $record->id
                );

                return $hasPendingCode ? 'Verify & Reject' : 'Send 2FA Code';
            })
            ->visible(fn ($record) => $record->verification_status !== 'rejected')
            ->action(function ($record, array $data) {
                return self::handle2FAAction($record, $data, 'reject_verification', function ($record, $data) {
                    // Original rejection logic
                    $rejectionReason = $data['rejection_reason'] ?? 'Rejected by admin on ' . now()->format('Y-m-d H:i:s');

                    $record->update([
                        'verification_status' => 'rejected',
                        'admin_comment' => $rejectionReason . ' (2FA verified)'
                    ]);

                    $record->updateUserLevel();
                    $record->sendVerificationRejectedNotification($rejectionReason);

                    Notification::make()
                        ->title('Verification rejected')
                        ->body('User has been notified.')
                        ->success()
                        ->send();
                });
            });
    }

    /**
     * Handle 2FA action flow
     */
    private static function handle2FAAction($record, array $data, string $actionType, callable $originalAction)
    {
        $twoFactorService = app(AdminTwoFactorService::class);
        $hasPendingCode = $twoFactorService->hasPendingCode(
            $actionType,
            'user_verification',
            $record->id
        );

        if (!$hasPendingCode) {
            // Generate and send 2FA code
            $actionData = [];
            if (isset($data['rejection_reason'])) {
                $actionData['rejection_reason'] = $data['rejection_reason'];
            }

            $twoFactorService->generateAndSendCode(
                $actionType,
                'user_verification',
                $record->id,
                $actionData
            );

            Notification::make()
                ->title('2FA code sent')
                ->body('A verification code has been sent to the admin email. Please check your email and enter the code.')
                ->info()
                ->persistent()
                ->send();

            return;
        }

        // Verify the code and proceed with action
        $verificationResult = $twoFactorService->verifyCode(
            $data['verification_code'],
            $actionType,
            'user_verification',
            $record->id
        );

        if (!$verificationResult['success']) {
            Notification::make()
                ->title('Verification failed')
                ->body($verificationResult['message'])
                ->danger()
                ->send();

            return;
        }

        // Execute the original action
        return $originalAction($record, $data);
    }

    /**
     * Create a 2FA protected action for address approval
     */
    protected static function makeApproveAddressAction(): Action
    {
        return Action::make('approve_address')
            ->label('Approve Address')
            ->icon('heroicon-o-check-circle')
            ->color('success')
            ->form(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'approve_address',
                    'user_verification',
                    $record->id
                );

                if ($hasPendingCode) {
                    $timeRemaining = $twoFactorService->getCodeTimeRemaining(
                        'approve_address',
                        'user_verification',
                        $record->id
                    );
                    
                    return [
                        TextInput::make('verification_code')
                            ->label('2FA Code')
                            ->helperText($timeRemaining ? "Code expires in " . gmdate('i:s', $timeRemaining) : 'Code expired')
                            ->placeholder('Enter 6-digit code')
                            ->required()
                            ->maxLength(6)
                            ->minLength(6),
                    ];
                }

                return [];
            })
            ->modalHeading(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'approve_address',
                    'user_verification',
                    $record->id
                );

                return $hasPendingCode ? 'Enter 2FA Code' : 'Approve Address';
            })
            ->modalSubmitActionLabel(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'approve_address',
                    'user_verification',
                    $record->id
                );

                return $hasPendingCode ? 'Verify & Approve' : 'Send 2FA Code';
            })
            ->action(function ($record, array $data) {
                return self::handle2FAAction($record, $data, 'approve_address', function ($record) {
                    // Original address approval logic
                    if ($record->user && $record->user->verificationAddress) {
                        $record->user->verificationAddress->update([
                            'status' => 'approved',
                            'verified_at' => now(),
                            'verified_by' => \Illuminate\Support\Facades\Auth::id(),
                            'admin_comment' => 'Address approved by admin on ' . now()->format('Y-m-d H:i:s') . ' (2FA verified)'
                        ]);
                        
                        $oldLevel = $record->user->user_level;
                        $record->updateUserLevel();
                        $newLevel = $record->user->fresh()->user_level;
                        
                        $record->createCustomNotification($record->user, [
                            'type' => 'address_verification_approved',
                            'title' => 'Address Verification Approved',
                            'message' => 'Your address verification has been approved! This may unlock new features and increase your transaction limits.',
                            'icon' => 'tick-circle',
                            'action_buttons' => [
                                [
                                    'text' => 'View Profile',
                                    'action' => 'navigate',
                                    'route' => 'profile.level',
                                    'style' => 'primary'
                                ]
                            ],
                            'metadata' => [
                                'verification_type' => 'address',
                                'old_level' => $oldLevel,
                                'new_level' => $newLevel,
                                'approved_at' => now()->toISOString(),
                                'admin_id' => \Illuminate\Support\Facades\Auth::id()
                            ]
                        ]);
                        
                        Notification::make()
                            ->title('Address verification approved successfully')
                            ->success()
                            ->send();
                    }
                });
            })
            ->visible(fn ($record) => $record->user && $record->user->verificationAddress && $record->user->verificationAddress->status !== 'approved');
    }

    /**
     * Create a 2FA protected action for address rejection
     */
    protected static function makeRejectAddressAction(): Action
    {
        return Action::make('reject_address')
            ->label('Reject Address')
            ->icon('heroicon-o-x-circle')
            ->color('danger')
            ->form(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'reject_address',
                    'user_verification',
                    $record->id
                );

                $fields = [
                    Textarea::make('rejection_reason')
                        ->label('Rejection Reason')
                        ->placeholder('Please provide a reason for rejection...')
                        ->required()
                        ->rows(3)
                        ->maxLength(500)
                ];

                if ($hasPendingCode) {
                    $timeRemaining = $twoFactorService->getCodeTimeRemaining(
                        'reject_address',
                        'user_verification',
                        $record->id
                    );
                    
                    $fields[] = TextInput::make('verification_code')
                        ->label('2FA Code')
                        ->helperText($timeRemaining ? "Code expires in " . gmdate('i:s', $timeRemaining) : 'Code expired')
                        ->placeholder('Enter 6-digit code')
                        ->required()
                        ->maxLength(6)
                        ->minLength(6);
                }

                return $fields;
            })
            ->modalHeading(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'reject_address',
                    'user_verification',
                    $record->id
                );

                return $hasPendingCode ? 'Enter 2FA Code to Reject' : 'Reject Address';
            })
            ->modalSubmitActionLabel(function ($record) {
                $twoFactorService = app(AdminTwoFactorService::class);
                $hasPendingCode = $twoFactorService->hasPendingCode(
                    'reject_address',
                    'user_verification',
                    $record->id
                );

                return $hasPendingCode ? 'Verify & Reject' : 'Send 2FA Code';
            })
            ->action(function ($record, array $data) {
                return self::handle2FAAction($record, $data, 'reject_address', function ($record, $data) {
                    // Original address rejection logic
                    if ($record->user && $record->user->verificationAddress) {
                        $record->user->verificationAddress->update([
                            'status' => 'rejected',
                            'admin_comment' => $data['rejection_reason'] . ' (2FA verified)',
                            'verified_by' => \Illuminate\Support\Facades\Auth::id(),
                        ]);
                        
                        $record->updateUserLevel();
                        
                        $record->createCustomNotification($record->user, [
                            'type' => 'address_verification_rejected',
                            'title' => 'Address Verification Rejected',
                            'message' => 'Your address verification has been rejected. Please review the feedback and resubmit with correct information.',
                            'icon' => 'close-circle',
                            'action_buttons' => [
                                [
                                    'text' => 'View Profile',
                                    'action' => 'navigate',
                                    'route' => 'profile.level',
                                    'style' => 'secondary'
                                ]
                            ],
                            'metadata' => [
                                'verification_type' => 'address',
                                'rejection_reason' => $data['rejection_reason'],
                                'rejected_at' => now()->toISOString(),
                                'admin_id' => \Illuminate\Support\Facades\Auth::id()
                            ]
                        ]);
                        
                        Notification::make()
                            ->title('Address verification rejected')
                            ->body('User has been notified with the reason.')
                            ->success()
                            ->send();
                    }
                });
            })
            ->visible(fn ($record) => $record->user && $record->user->verificationAddress && $record->user->verificationAddress->status !== 'rejected');
    }
}