<?php

namespace App\Traits;

use App\Models\Notification;
use App\Models\User;

trait NotificationService
{
    /**
     * Create a welcome notification
     */
    public function createWelcomeNotification(User $user): Notification
    {
        return $this->createNotification($user, [
            'type' => Notification::TYPE_WELCOME,
            'title' => 'Welcome To ' . $user->first_name,
            'message' => 'Hello ' . $user->first_name . ', Welcome. Please Complete Your Personal Information So That You Can Use The Transaction Features.',
            'action_buttons' => [
                [
                    'text' => 'Personal Information',
                    'action' => 'navigate',
                    'route' => 'profile.personal-information',
                    'style' => 'primary'
                ]
            ]
        ]);
    }

    /**
     * Create a support notification
     */
    public function createSupportNotification(User $user): Notification
    {
        return $this->createNotification($user, [
            'type' => Notification::TYPE_SUPPORT,
            'title' => 'Safepocket Support',
            'message' => 'Buyers Must Record Videos Of Receiving And Unboxing The Package, Including The Shipping Label And Details. These Videos Can Serve As Evidence If Needed Later. Missing Videos May Result In Liability For Disputes',
        ]);
    }

    /**
     * Create a transaction request notification
     */
    public function createTransactionRequestNotification(User $user, array $metadata = []): Notification
    {
        $referenceCode = $metadata['reference_code'] ?? '';
        $otherPartyRole = $metadata['other_party_role'] ?? 'buyer';
        $confirmationDeadline = $metadata['confirmation_deadline'] ?? null;
        
        // If other party is buyer, then this user is seller (receiving a buy request)
        if ($otherPartyRole === 'buyer') {
            $deadlineText = $confirmationDeadline ? $confirmationDeadline->diffForHumans() : '48 hours';
            $message = 'You Have Received A Buy Request From ' . ($metadata['seller_name'] ?? 'User') . '. You Have Up To ' . $deadlineText . ' To Confirm.';
        } else {
            // If other party is seller, then this user is buyer (receiving a sell request)
            $deadlineText = $confirmationDeadline ? $confirmationDeadline->diffForHumans() : '48 hours';
            $message = 'You Have Received A Sell Request From ' . ($metadata['buyer_name'] ?? 'User') . '. You Have Up To ' . $deadlineText . ' To Confirm.';
        }
        
        if ($referenceCode) {
            $message = 'Transaction #' . $referenceCode . ' - ' . $message;
        }
        
        return $this->createNotification($user, [
            'type' => Notification::TYPE_TRANSACTION_REQUEST,
            'title' => 'Transaction Request',
            'message' => $message,
            'action_buttons' => [
                [
                    'text' => 'Confirm',
                    'action' => 'transaction_confirm',
                    'transaction_id' => $metadata['transaction_id'] ?? null,
                    'style' => 'primary'
                ],
                [
                    'text' => 'Cancel',
                    'action' => 'transaction_cancel',
                    'transaction_id' => $metadata['transaction_id'] ?? null,
                    'style' => 'danger'
                ]
            ],
            'metadata' => $metadata
        ]);
    }

    /**
     * Create a buy request notification
     */
    public function createBuyRequestNotification(User $user, array $metadata = []): Notification
    {
        $amount = $metadata['amount'] ?? 0;
        $referenceCode = $metadata['reference_code'] ?? '';
        $otherPartyRole = $metadata['other_party_role'] ?? 'seller';
        $confirmationDeadline = $metadata['confirmation_deadline'] ?? null;
        
        // If other party is seller, then this user is buyer (receiving a sell request)
        if ($otherPartyRole === 'seller') {
            $deadlineText = $confirmationDeadline ? $confirmationDeadline->diffForHumans() : '48 hours';
            $message = 'A Sell Request Has Been Sent To You From ' . ($metadata['buyer_name'] ?? 'User') . '. You Have Up To ' . $deadlineText . ' To Pay.';
        } else {
            $deadlineText = $confirmationDeadline ? $confirmationDeadline->diffForHumans() : '48 hours';
            $message = 'A Buy Request Has Been Sent To You From ' . ($metadata['seller_name'] ?? 'User') . '. You Have Up To ' . $deadlineText . ' To Pay.';
        }
        
        if ($referenceCode) {
            $message = 'Transaction #' . $referenceCode . ' - ' . $message;
        }
        
        return $this->createNotification($user, [
            'type' => Notification::TYPE_BUY_REQUEST,
            'title' => 'Buy Request',
            'message' => $message,
            'action_buttons' => [
                [
                    'text' => 'Pay €' . number_format($amount, 2),
                    'action' => 'payment',
                    'transaction_id' => $metadata['transaction_id'] ?? null,
                    'style' => 'primary'
                ],
                [
                    'text' => 'Cancel',
                    'action' => 'transaction_cancel',
                    'transaction_id' => $metadata['transaction_id'] ?? null,
                    'style' => 'danger'
                ]
            ],
            'metadata' => $metadata
        ]);
    }

    /**
     * Create a payment success notification
     */
    public function createPaymentSuccessNotification(User $user, array $metadata = []): Notification
    {
        return $this->createNotification($user, [
            'type' => Notification::TYPE_PAYMENT_SUCCESS,
            'title' => 'Successful Payment',
            'message' => 'Your Payment Was Successful. Please Wait For The Seller To Send It.',
            'metadata' => $metadata
        ]);
    }

    /**
     * Create a transaction success notification
     */
    public function createTransactionSuccessNotification(User $user, array $metadata = []): Notification
    {
        return $this->createNotification($user, [
            'type' => Notification::TYPE_TRANSACTION_SUCCESS,
            'title' => 'Successful Transaction',
            'message' => 'Your Transaction Was Successfully Completed.',
            'metadata' => $metadata
        ]);
    }

    /**
     * Create a chat message notification
     */
    public function createChatMessageNotification(User $user, array $metadata = []): Notification
    {
        return $this->createNotification($user, [
            'type' => Notification::TYPE_CHAT_MESSAGE,
            'title' => $metadata['sender_name'] ?? 'User',
            'message' => $metadata['message'] ?? 'You have a new message.',
            'action_buttons' => [
                [
                    'text' => 'View Chat',
                    'action' => 'navigate',
                    'route' => 'chat.show',
                    'params' => ['transactionId' => $metadata['conversation_id'] ?? null],
                    'style' => 'primary'
                ]
            ],
            'metadata' => $metadata
        ]);
    }

    /**
     * Create a review request notification
     */
    public function createReviewRequestNotification(User $user, array $metadata = []): Notification
    {
        return $this->createNotification($user, [
            'type' => Notification::TYPE_REVIEW_REQUEST,
            'title' => 'Review Request',
            'message' => 'Your transaction with ' . ($metadata['other_party_name'] ?? 'User') . ' has been completed. Please leave a review to help other users.',
            'action_buttons' => [
                [
                    'text' => 'Leave Review',
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['id' => $metadata['transaction_id'] ?? null],
                    'style' => 'primary'
                ]
            ],
            'metadata' => $metadata
        ]);
    }

    /**
     * Create a custom notification
     */
    public function createCustomNotification(User $user, array $data): Notification
    {
        return $this->createNotification($user, $data);
    }

    /**
     * Base method to create a notification
     */
    protected function createNotification(User $user, array $data): Notification
    {
        $notification = Notification::create([
            'user_id' => $user->id,
            'type' => $data['type'],
            'title' => $data['title'],
            'message' => $data['message'],
            'icon' => $data['icon'] ?? null,
            'action_buttons' => $data['action_buttons'] ?? null,
            'metadata' => $data['metadata'] ?? null,
        ]);

        // Send push notification if user has devices
        $this->sendPushNotification($user, $notification);

        return $notification;
    }

    /**
     * Send push notification to user devices
     */
    protected function sendPushNotification(User $user, Notification $notification): void
    {
        try {
            $firebaseService = app(\App\Services\FirebaseService::class);
            
            // Prepare action buttons for push notification
            $actions = [];
            if ($notification->action_buttons) {
                foreach ($notification->action_buttons as $button) {
                    $actions[] = [
                        'action' => $button['action'] ?? 'view',
                        'title' => $button['text'] ?? 'View'
                    ];
                }
            }

            // Send push notification using Firebase
            $firebaseService->sendToUser(
                $user,
                $notification->title,
                $notification->message,
                [
                    'notification_id' => $notification->id,
                    'type' => $notification->type,
                    'metadata' => $notification->metadata,
                    'url' => '/notifications'
                ],
                $actions
            );

            \Log::info('Push notification sent via Firebase', [
                'user_id' => $user->id,
                'notification_id' => $notification->id,
                'title' => $notification->title
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to send push notification via Firebase', [
                'user_id' => $user->id,
                'notification_id' => $notification->id,
                'error' => $e->getMessage()
            ]);
        }
    }
} 