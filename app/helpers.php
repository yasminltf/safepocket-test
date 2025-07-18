<?php

use App\Models\User;

if (!function_exists('create_notification')) {
    /**
     * Create a notification for a user
     */
    function create_notification(User $user, array $data)
    {
        return app('notification.service')->createCustomNotification($user, $data);
    }
}

if (!function_exists('create_welcome_notification')) {
    /**
     * Create a welcome notification for a user
     */
    function create_welcome_notification(User $user)
    {
        return app('notification.service')->createWelcomeNotification($user);
    }
}

if (!function_exists('create_support_notification')) {
    /**
     * Create a support notification for a user
     */
    function create_support_notification(User $user)
    {
        return app('notification.service')->createSupportNotification($user);
    }
}

if (!function_exists('create_transaction_request_notification')) {
    /**
     * Create a transaction request notification for a user
     */
    function create_transaction_request_notification(User $user, array $metadata = [])
    {
        return app('notification.service')->createTransactionRequestNotification($user, $metadata);
    }
}

if (!function_exists('create_buy_request_notification')) {
    /**
     * Create a buy request notification for a user
     */
    function create_buy_request_notification(User $user, array $metadata = [])
    {
        return app('notification.service')->createBuyRequestNotification($user, $metadata);
    }
}

if (!function_exists('create_payment_success_notification')) {
    /**
     * Create a payment success notification for a user
     */
    function create_payment_success_notification(User $user, array $metadata = [])
    {
        return app('notification.service')->createPaymentSuccessNotification($user, $metadata);
    }
}

if (!function_exists('create_transaction_success_notification')) {
    /**
     * Create a transaction success notification for a user
     */
    function create_transaction_success_notification(User $user, array $metadata = [])
    {
        return app('notification.service')->createTransactionSuccessNotification($user, $metadata);
    }
}

if (!function_exists('create_review_request_notification')) {
    /**
     * Create a review request notification for a user
     */
    function create_review_request_notification(User $user, array $metadata = [])
    {
        return app('notification.service')->createReviewRequestNotification($user, $metadata);
    }
}

if (!function_exists('create_chat_message_notification')) {
    /**
     * Create a chat message notification for a user
     */
    function create_chat_message_notification(User $user, array $metadata = [])
    {
        return app('notification.service')->createChatMessageNotification($user, $metadata);
    }
} 