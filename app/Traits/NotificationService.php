<?php

namespace App\Traits;

use App\Models\Notification;
use App\Models\User;
use App\Models\Transaction;
use App\Services\CommissionService;
use App\TransactionStatus;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

trait NotificationService
{

    /**
     * Create a transaction invoice approved notification for buyer (when buyer is approved via invoice)
     */
    public function createTransactionInvoiceApprovedNotificationForBuyer(Transaction $transaction, $amount): Notification
    {
        return $this->createNotification($transaction->buyer, [
            'type' => Notification::TYPE_PAYMENT_SUCCESS,
            'title' => 'Payment Approved',
            'message' => "Your invoice for transaction #{$transaction->reference_code} has been approved.",
            'icon' => 'tick-circle',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'amount' => $amount
            ]
        ]);
    }

    /**
     * Create a transaction invoice approved notification for seller (when seller is approved via invoice)
     */
    public function createTransactionInvoiceApprovedNotificationForSeller(Transaction $transaction, $amount): Notification
    {
        return $this->createNotification($transaction->seller, [
            'type' => Notification::TYPE_PAYMENT_SUCCESS,
            'title' => 'Payment Received',
            'message' => "Buyer has paid for transaction #{$transaction->reference_code}.",
            'icon' => 'tick-circle',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'amount' => $amount
            ]
        ]);
    }
    /**
     * Create a transaction invoice refund notification (when buyer is refunded via invoice)
     */
    public function createTransactionInvoiceRefundNotification(User $buyer, Transaction $transaction, $refundAmount): Notification
    {   
        $message = "Your transaction #{$transaction->reference_code} has been refunded via invoice. Please check your wallet.";
        
        return $this->createNotification($buyer, [
            'type' => Notification::TYPE_TRANSACTION_REFUND,
            'title' => 'Transaction Invoice Refunded',
            'message' => $message,
            'icon' => 'refresh-ccw',
            'target_link' => route('wallet.index'),
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'refund_amount' => $refundAmount
            ]
        ]);
    }
    /**
     * Create a transaction request notification (when transaction is created)
     */
    public function createTransactionRequestNotification(User $recipient, Transaction $transaction, $confirmation_deadline = null): Notification
    {
        $creator = $transaction->creator;
        $deadlineText = $confirmation_deadline ? $confirmation_deadline->diffForHumans() : '48 hours';

        return $this->createNotification($recipient, [
            'type' => Notification::TYPE_TRANSACTION_REQUEST,
            'title' => 'New Transaction Request',
            'message' => "{$creator->name} has created a transaction for {$transaction->product->name}. Please confirm within {$deadlineText}.",
            'icon' => 'box-tick',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'creator_name' => $creator->name,
                'creator_id' => $creator->id,
                'creator_avatar' => $creator->avatar,
                'product_name' => $transaction->product->name,
                'amount' => $transaction->price,
                'confirmation_deadline' => $confirmation_deadline
            ]
        ]);
    }

    /**
     * Create a transaction confirmation notification (when other party confirms)
     */
    public function createTransactionConfirmationNotification(User $creator, Transaction $transaction): Notification
    {
        $confirmer = $transaction->buyer_id === $creator->id ? $transaction->seller : $transaction->buyer; // The one who confirmed
        $creatorRole = $transaction->buyer_id === $creator->id ? 'buyer' : 'seller';

        // Different messages based on creator role
        if ($creatorRole === 'buyer') {
            // Creator is buyer - they need to make payment
            $message = "{$confirmer->name} has confirmed the transaction. Please make the payment to proceed.";
        } else {
            // Creator is seller - they need to wait for payment or just acknowledge confirmation
            $message = "{$confirmer->name} has confirmed the transaction. Transaction is now active.";
        }

        // Determine action buttons based on transaction status and creator role
        $actionButtons = [];

        if ($transaction->status === \App\TransactionStatus::ACCEPTED->value) {
            if ($creatorRole === 'buyer') {
                // Creator is buyer - they need to make payment
                $actionButtons[] = [
                    'text' => 'Make Payment',
                    'action' => 'payment',
                    'style' => 'primary',
                    'icon' => 'wallet'
                ];
            }
        }

        // Always add view transaction button
        $actionButtons[] = [
            'text' => 'View Transaction',
            'action' => 'navigate',
            'route' => 'transaction.show',
            'params' => ['referenceCode' => $transaction->reference_code],
            'style' => 'secondary',
            'icon' => 'eye'
        ];

        return $this->createNotification($creator, [
            'type' => Notification::TYPE_TRANSACTION_REQUEST,
            'title' => 'Transaction Confirmed',
            'message' => $message,
            'icon' => 'tick-circle',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => $actionButtons,
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'confirmer_name' => $confirmer->name,
                'confirmer_id' => $confirmer->id,
                'confirmer_avatar' => $confirmer->avatar,
                'creator_name' => $creator->name,
                'creator_id' => $creator->id,
                'creator_avatar' => $creator->avatar,
                'creator_role' => $creatorRole,
                'product_name' => $transaction->product->name,
                'amount' => $transaction->price,
                'payment_completed' => false
            ]
        ]);
    }

    /**
     * Create an invoice issued notification (when buyer pays via invoice)
     */
    public function createInvoiceIssuedNotification(User $buyer, Transaction $transaction, $invoiceNumber): Notification
    {
        return $this->createNotification($buyer, [
            'type' => Notification::TYPE_PAYMENT_SUCCESS,
            'title' => 'Invoice Issued',
            'message' => "An invoice has been issued for transaction #{$transaction->reference_code}. Please check your email for payment instructions.",
            'icon' => 'document',
            'target_link' => route('wallet.index'),
            'action_buttons' => [
                [
                    'text' => 'View Transaction',
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'eye'
                ]
            ],
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'invoice_number' => $invoiceNumber,
                'amount' => $transaction->price,
                'payment_completed' => false
            ]
        ]);
    }

    /**
     * Create a wallet payment notification (when buyer pays via wallet)
     */
    public function createWalletPaymentNotification(User $buyer, Transaction $transaction, $paymentBreakdown = null): Notification
    {
        $seller = $transaction->seller;

        // Use payment breakdown if provided, otherwise calculate it
        if (!$paymentBreakdown) {
            $commissionService = new CommissionService();
            $paymentBreakdown = $commissionService->calculatePaymentBreakdown($transaction, $buyer);
        }

        $totalAmount = number_format($paymentBreakdown['total'], 2);

        $message = $transaction->isServiceTransaction() ? "€{$totalAmount} has been deducted from your wallet for transaction #{$transaction->reference_code}. Please wait for the service provider to start the service." : "€{$totalAmount} has been deducted from your wallet for transaction #{$transaction->reference_code}. Please wait for the seller to ship the item.";


        return $this->createNotification($buyer, [
            'type' => Notification::TYPE_PAYMENT_SUCCESS,
            'title' => 'Wallet Payment',
            'message' => $message,
            'icon' => 'Wallet',
            'target_link' => route('wallet.index'),
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'seller_name' => $seller->name,
                'seller_id' => $seller->id,
                'seller_avatar' => $seller->avatar,
                'amount' => $totalAmount,
                'payment_method' => 'wallet',
                'payment_breakdown' => $paymentBreakdown,
                'payment_completed' => true
            ]
        ]);
    }

    /**
     * Create a payment received notification for seller (when buyer pays via wallet)
     */
    public function createPaymentReceivedNotification(User $seller, Transaction $transaction, $paymentBreakdown = null): Notification
    {
        $buyer = $transaction->buyer;

        // Use payment breakdown if provided, otherwise calculate it
        if (!$paymentBreakdown) {
            $commissionService = new CommissionService();
            $paymentBreakdown = $commissionService->calculatePaymentBreakdown($transaction, $buyer);
        }

        $totalPaid = number_format($paymentBreakdown['total'], 2);
        $sellerAmount = number_format($paymentBreakdown['productPrice'] - $paymentBreakdown['sellerCommission'], 2);

        $message = $transaction->isServiceTransaction() ? "{$buyer->name} has paid €{$totalPaid} for service transaction #{$transaction->reference_code}. You can now start working on the service. Payment will be released after client confirmation." : "{$buyer->name} has paid €{$totalPaid} for transaction #{$transaction->reference_code}. Please ship the item.";

        return $this->createNotification($seller, [
            'type' => Notification::TYPE_PAYMENT_SUCCESS,
            'title' => 'Payment Received',
            'message' => $message,
            'icon' => 'Wallet',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'buyer_name' => $buyer->name,
                'buyer_id' => $buyer->id,
                'buyer_avatar' => $buyer->avatar,
                'amount' => $totalPaid,
                'seller_amount' => $sellerAmount,
                'payment_method' => 'wallet',
                'payment_breakdown' => $paymentBreakdown,
                'payment_completed' => true
            ]
        ]);
    }

    /**
     * Create a shipping notification (when seller ships the item)
     */
    public function createShippingNotification(User $buyer, Transaction $transaction): Notification
    {
        $seller = $transaction->seller;

        return $this->createNotification($buyer, [
            'type' => Notification::TYPE_TRANSACTION_SUCCESS,
            'title' => 'Item Shipped',
            'message' => "{$seller->name} has shipped your item for transaction #{$transaction->reference_code}. Please make sure to carefully inspect the package before accepting it from the courier. If the package appears damaged or shows signs of impact, do not accept it. When receiving the package, we strongly recommend recording a video that clearly shows the shipping label, package condition, and time of delivery. Additionally, please film the unpacking process. This documentation will serve as essential evidence in case of any dispute. If no video is provided, SafePocket may not be able to assist, and the risk will lie with the buyer.",
            'icon' => 'truck-time',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'seller_name' => $seller->name,
                'seller_id' => $seller->id,
                'seller_avatar' => $seller->avatar,
                'tracking_number' => $transaction->shipping->tracking_code ?? null
            ]
        ]);
    }

    /**
     * Create a delivery confirmation notification (when buyer confirms receipt)
     */
    public function createDeliveryConfirmationNotification(User $seller, Transaction $transaction): Notification
    {
        $buyer = $transaction->buyer;

        return $this->createNotification($seller, [
            'type' => Notification::TYPE_TRANSACTION_SUCCESS,
            'title' => 'Delivery Confirmed',
            'message' => "{$buyer->name} has confirmed receipt of the item for transaction #{$transaction->reference_code}. Please leave a review.",
            'icon' => 'tick',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'buyer_name' => $buyer->name,
                'buyer_id' => $buyer->id,
                'buyer_avatar' => $buyer->avatar
            ]
        ]);
    }

    /**
     * Create a review request notification for buyer
     */
    public function createBuyerReviewRequestNotification(User $buyer, Transaction $transaction): Notification
    {
        $seller = $transaction->seller;

        return $this->createNotification($buyer, [
            'type' => Notification::TYPE_REVIEW_REQUEST,
            'title' => 'Leave a Review',
            'message' => "Your transaction with {$seller->name} has been completed. Please leave a review to help other users.",
            'icon' => 'Star',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => 'Leave Review',
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'Star'
                ]
            ],
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'other_party_name' => $seller->name,
                'other_party_id' => $seller->id,
                'other_party_avatar' => $seller->avatar,
                'seller_name' => $seller->name,
                'seller_id' => $seller->id,
                'seller_avatar' => $seller->avatar
            ]
        ]);
    }

    /**
     * Create a review request notification for seller
     */
    public function createSellerReviewRequestNotification(User $seller, Transaction $transaction): Notification
    {
        $buyer = $transaction->buyer;

        return $this->createNotification($seller, [
            'type' => Notification::TYPE_REVIEW_REQUEST,
            'title' => 'Leave a Review',
            'message' => "Your transaction with {$buyer->name} has been completed. Please leave a review to help other users.",
            'icon' => 'Star',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => 'Leave Review',
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'Star'
                ]
            ],
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'other_party_name' => $buyer->name,
                'other_party_id' => $buyer->id,
                'other_party_avatar' => $buyer->avatar,
                'buyer_name' => $buyer->name,
                'buyer_id' => $buyer->id,
                'buyer_avatar' => $buyer->avatar
            ]
        ]);
    }

    /**
     * Create a wallet credit notification for seller (when transaction is completed)
     */
    public function createWalletCreditNotification(User $seller, Transaction $transaction, $creditedAmount = null, $sellerCommission = null): Notification
    {
        $sellerPayout = CommissionService::calculateSellerPayout($transaction);
        $creditedAmount = $creditedAmount ?? $sellerPayout['sellerReceives'];
        $productPrice = $sellerPayout['productPrice'];
        $shippingCost = $sellerPayout['shippingCost'];
        $shippingPaidBy = $sellerPayout['shippingPaidBy'];
        $sellerCommission = $sellerCommission ?? CommissionService::calculateSellerCommission($productPrice);

        // Create message based on shipping responsibility and commission
        if ($shippingPaidBy === 'buyer' && $shippingCost > 0) {
            if ($sellerCommission > 0) {
                $message = "€{$creditedAmount} has been credited to your wallet for completed transaction #{$transaction->reference_code} (€{$productPrice} product + €{$shippingCost} shipping - €{$sellerCommission} platform fee).";
            } else {
                $message = "€{$creditedAmount} has been credited to your wallet for completed transaction #{$transaction->reference_code} (€{$productPrice} product + €{$shippingCost} shipping).";
            }
        } else {
            if ($sellerCommission > 0) {
                $message = "€{$creditedAmount} has been credited to your wallet for completed transaction #{$transaction->reference_code} (€{$productPrice} product - €{$sellerCommission} platform fee).";
            } else {
                $message = "€{$creditedAmount} has been credited to your wallet for completed transaction #{$transaction->reference_code}.";
            }
        }

        return $this->createNotification($seller, [
            'type' => Notification::TYPE_WALLET_CREDIT,
            'title' => 'Wallet Credited',
            'message' => $message,
            'icon' => 'Wallet',
            'target_link' => route('wallet.index'),
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'product_price' => $productPrice,
                'shipping_cost' => $shippingCost,
                'shipping_paid_by' => $shippingPaidBy,
                'seller_commission_deducted' => $sellerCommission,
                'total_credited' => $creditedAmount
            ]
        ]);
    }

    /**
     * Create a wallet credit amount notification (specific amount credited)
     */
    public function createWalletCreditAmountNotification(User $seller, Transaction $transaction, $amount): Notification
    {
        $buyer = $transaction->buyer;
        $formattedAmount = number_format($amount, 2);

        return $this->createNotification($seller, [
            'type' => Notification::TYPE_WALLET_CREDIT,
            'title' => 'Payment Received',
            'message' => "€{$formattedAmount} has been credited to your wallet for transaction #{$transaction->reference_code} with {$buyer->name}.",
            'icon' => 'Wallet',
            'target_link' => route('wallet.index'),
            'action_buttons' => [
                [
                    'text' => 'View Wallet',
                    'action' => 'navigate',
                    'route' => 'wallet.index',
                    'params' => [],
                    'style' => 'primary',
                    'icon' => 'Wallet'
                ]
            ],
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'buyer_name' => $buyer->name,
                'buyer_id' => $buyer->id,
                'buyer_avatar' => $buyer->avatar,
                'amount' => $formattedAmount,
                'transaction_completed' => true
            ]
        ]);
    }

    /**
     * Create a buy request notification (when buyer wants to buy from seller)
     */
    public function createBuyRequestNotification(User $recipient, Transaction $transaction, $confirmation_deadline = null): Notification
    {
        $creator = $transaction->creator;
        $deadlineText = $confirmation_deadline ? $confirmation_deadline->diffForHumans() : '48 hours';

        $message = $transaction->isServiceTransaction() ? "{$creator->name} wants you to do {$transaction->product->title} for them. Please confirm within {$deadlineText}." : "{$creator->name} wants to buy {$transaction->product->title} from you. Please confirm within {$deadlineText}.";

        return $this->createNotification($recipient, [
            'type' => Notification::TYPE_BUY_REQUEST,
            'title' => 'Buy Request',
            'message' => $message,
            'icon' => 'shopping-cart',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'creator_name' => $creator->name,
                'creator_id' => $creator->id,
                'creator_avatar' => $creator->avatar,
                'product_name' => $transaction->product->title,
                'amount' => $transaction->product->price,
                'confirmation_deadline' => $confirmation_deadline,
                'payment_completed' => false
            ]
        ]);
    }

    /**
     * Create a sell request notification (when seller wants to sell to buyer)
     */
    public function createSellRequestNotification(User $recipient, Transaction $transaction, $confirmation_deadline = null): Notification
    {
        $creator = $transaction->creator;
        $deadlineText = $confirmation_deadline ? $confirmation_deadline->diffForHumans() : '48 hours';

        $message = $transaction->isServiceTransaction() ? "{$creator->name} wants to do {$transaction->product->title} for you. Please confirm within {$deadlineText}." : "{$creator->name} wants to sell {$transaction->product->title} to you. Please confirm within {$deadlineText}.";

        return $this->createNotification($recipient, [
            'type' => Notification::TYPE_TRANSACTION_REQUEST,
            'title' => 'Sell Request',
            'message' => $message,
            'icon' => 'box-tick',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'creator_name' => $creator->name,
                'creator_id' => $creator->id,
                'creator_avatar' => $creator->avatar,
                'product_name' => $transaction->product->title,
                'amount' => $transaction->product->price,
                'confirmation_deadline' => $confirmation_deadline,
                'payment_completed' => false
            ]
        ]);
    }

    /**
     * Create notification when someone joins a public transaction
     */
    public function createPublicTransactionJoinNotification(User $creator, Transaction $transaction, User $joiner): Notification
    {
        $joinerRole = $transaction->buyer_id === $joiner->id ? 'buyer' : 'seller';
        $creatorRole = $transaction->buyer_id === $creator->id ? 'buyer' : 'seller';

        // Different messages based on the roles
        if ($joinerRole === 'seller' && $creatorRole === 'buyer') {
            // Seller joined, creator is buyer - needs to make payment
            $message = "{$joiner->name} has joined your public transaction as seller. Please make payment to proceed.";
        } elseif ($joinerRole === 'buyer' && $creatorRole === 'seller') {
            // Buyer joined, creator is seller - just view/wait for payment
            $message = "{$joiner->name} has joined your public transaction as buyer. The transaction is now active.";
        } else {
            // Default message
            $message = "{$joiner->name} has joined your public transaction as {$joinerRole}. The transaction is now confirmed and active.";
        }

        // Determine action buttons based on transaction status and creator role
        $actionButtons = [];

        if ($transaction->status === \App\TransactionStatus::ACCEPTED->value) {
            if ($creatorRole === 'buyer') {
                // Creator is buyer - they need to make payment
                $actionButtons[] = [
                    'text' => 'Make Payment',
                    'action' => 'payment',
                    'style' => 'primary',
                    'icon' => 'wallet'
                ];
            }
        }

        // Always add view transaction button
        $actionButtons[] = [
            'text' => 'View Transaction',
            'action' => 'navigate',
            'route' => 'transaction.show',
            'params' => ['referenceCode' => $transaction->reference_code],
            'style' => 'secondary',
            'icon' => 'eye'
        ];

        // Create the notification
        $notification = $this->createNotification($creator, [
            'type' => Notification::TYPE_TRANSACTION_REQUEST,
            'title' => 'Someone Joined Your Transaction',
            'message' => $message,
            'icon' => 'tick-circle',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'joiner_name' => $joiner->name,
                'joiner_id' => $joiner->id,
                'joiner_avatar' => $joiner->avatar,
                'joiner_role' => $joinerRole,
                'creator_name' => $creator->name,
                'creator_id' => $creator->id,
                'creator_avatar' => $creator->avatar,
                'creator_role' => $creatorRole,
                'product_name' => $transaction->product->name,
                'amount' => $transaction->price,
                'payment_completed' => false
            ]
        ]);

        // Send email notification
        try {
            Mail::to($creator->email)->send(new \App\Mail\TransactionNotificationMail(
                $transaction,
                $creator,
                $joiner, // This will be referenced as $creator in the email template, which is correct for our message
                'public_join'
            ));

            Log::info('Public transaction join email sent', [
                'creator_id' => $creator->id,
                'creator_email' => $creator->email,
                'joiner_id' => $joiner->id,
                'transaction_id' => $transaction->id
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send public transaction join email', [
                'creator_id' => $creator->id,
                'creator_email' => $creator->email,
                'joiner_id' => $joiner->id,
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage()
            ]);
        }

        return $notification;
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
            'target_link' => $metadata['transaction_reference'] ?? null ? route('transaction.show', ['referenceCode' => $metadata['transaction_reference']]) : null,
            'metadata' => $metadata
        ]);
    }

    /**
     * Create a chat message notification
     */
    public function createChatMessageNotification(User $user, array $metadata = []): Notification
    {
        $senderName = $metadata['sender_name'] ?? 'User';
        $message = $metadata['message'] ?? 'You have a new message.';
        $productName = $metadata['product_name'] ?? 'Product';

        return $this->createNotification($user, [
            'type' => Notification::TYPE_CHAT_MESSAGE,
            'title' => "New message from {$senderName}",
            'message' => "{$message} - {$productName}",
            'icon' => 'message-text-1',
            'target_link' => isset($metadata['conversation_id']) ? route('chat.show', ['transactionId' => $metadata['conversation_id']]) : null,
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
            'target_link' => isset($metadata['transaction_reference']) ? route('transaction.show', ['referenceCode' => $metadata['transaction_reference']]) : null,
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
     * Create a service completed notification (when service provider marks service as completed)
     */
    public function createServiceCompletedNotification(User $client, Transaction $transaction): Notification
    {
        $serviceProvider = $transaction->seller;

        return $this->createNotification($client, [
            'type' => Notification::TYPE_TRANSACTION_SUCCESS,
            'title' => 'Service Completed',
            'message' => "{$serviceProvider->name} has marked the service as completed for transaction #{$transaction->reference_code}. Please review the work and confirm if you're satisfied.",
            'icon' => 'tick-circle',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => 'Review & Confirm',
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'eye'
                ]
            ],
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'service_provider_name' => $serviceProvider->name,
                'service_provider_id' => $serviceProvider->id,
                'service_provider_avatar' => $serviceProvider->avatar,
                'service_title' => $transaction->product->title,
                'service_deadline' => $transaction->service_deadline
            ]
        ]);
    }

    /**
     * Create a service delivery confirmed notification (when client confirms service completion)
     */
    public function createServiceDeliveryConfirmedNotification(User $serviceProvider, Transaction $transaction): Notification
    {
        $client = $transaction->buyer;

        return $this->createNotification($serviceProvider, [
            'type' => Notification::TYPE_TRANSACTION_SUCCESS,
            'title' => 'Service Delivery Confirmed',
            'message' => "{$client->name} has confirmed the service delivery for transaction #{$transaction->reference_code}. Payment will be released to your wallet.",
            'icon' => 'tick-circle',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => 'View Transaction',
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'eye'
                ],
                [
                    'text' => 'Leave Review',
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'secondary',
                    'icon' => 'star-3'
                ]
            ],
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'client_name' => $client->name,
                'client_id' => $client->id,
                'client_avatar' => $client->avatar,
                'service_title' => $transaction->product->title
            ]
        ]);
    }

    /**
     * Create a service request notification (when service transaction is created)
     */
    public function createServiceRequestNotification(User $recipient, Transaction $transaction, $confirmation_deadline = null): Notification
    {
        $creator = $transaction->creator;
        $deadlineText = $confirmation_deadline ? $confirmation_deadline->diffForHumans() : '48 hours';
        $creatorRole = $transaction->buyer_id === $creator->id ? 'client' : 'service provider';
        $recipientRole = $transaction->buyer_id === $recipient->id ? 'client' : 'service provider';

        $message = $creatorRole === 'client'
            ? "{$creator->name} wants to hire you for {$transaction->product->title}. Please confirm within {$deadlineText}."
            : "{$creator->name} wants to provide {$transaction->product->title} service for you. Please confirm within {$deadlineText}.";

        return $this->createNotification($recipient, [
            'type' => Notification::TYPE_TRANSACTION_REQUEST,
            'title' => 'New Service Request',
            'message' => $message,
            'icon' => 'briefcase',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => 'View Details',
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'eye'
                ]
            ],
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'creator_name' => $creator->name,
                'creator_id' => $creator->id,
                'creator_avatar' => $creator->avatar,
                'service_title' => $transaction->product->title,
                'service_price' => $transaction->product->price,
                'service_start_date' => $transaction->service_start_date,
                'service_deadline' => $transaction->service_deadline,
                'confirmation_deadline' => $confirmation_deadline,
                'creator_role' => $creatorRole,
                'recipient_role' => $recipientRole
            ]
        ]);
    }

    /**
     * Create a service payment notification for service transactions
     */
    public function createServicePaymentNotification(User $client, Transaction $transaction, $paymentBreakdown = null): Notification
    {
        $serviceProvider = $transaction->seller;

        // Use payment breakdown if provided, otherwise calculate it
        if (!$paymentBreakdown) {
            $commissionService = new CommissionService();
            $paymentBreakdown = $commissionService->calculatePaymentBreakdown($transaction, $client);
        }

        $totalAmount = number_format($paymentBreakdown['total'], 2);

        return $this->createNotification($client, [
            'type' => Notification::TYPE_PAYMENT_SUCCESS,
            'title' => 'Service Payment Processed',
            'message' => "€{$totalAmount} has been deducted from your wallet for service transaction #{$transaction->reference_code}. {$serviceProvider->name} can now start working on your service.",
            'icon' => 'Wallet',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => 'View Service',
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'eye'
                ]
            ],
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'service_provider_name' => $serviceProvider->name,
                'service_provider_id' => $serviceProvider->id,
                'service_provider_avatar' => $serviceProvider->avatar,
                'service_title' => $transaction->product->title,
                'amount' => $totalAmount,
                'payment_method' => 'wallet',
                'payment_breakdown' => $paymentBreakdown,
                'payment_completed' => true,
                'service_start_date' => $transaction->service_start_date,
                'service_deadline' => $transaction->service_deadline
            ]
        ]);
    }

    /**
     * Create a service payment received notification for service provider
     */
    public function createServicePaymentReceivedNotification(User $serviceProvider, Transaction $transaction, $paymentBreakdown = null): Notification
    {
        $client = $transaction->buyer;

        // Use payment breakdown if provided, otherwise calculate it
        if (!$paymentBreakdown) {
            $commissionService = new CommissionService();
            $paymentBreakdown = $commissionService->calculatePaymentBreakdown($transaction, $client);
        }

        $totalPaid = number_format($paymentBreakdown['total'], 2);
        $serviceProviderAmount = number_format($paymentBreakdown['productPrice'] - $paymentBreakdown['sellerCommission'], 2);

        return $this->createNotification($serviceProvider, [
            'type' => Notification::TYPE_PAYMENT_SUCCESS,
            'title' => 'Service Payment Received',
            'message' => "{$client->name} has paid €{$totalPaid} for service transaction #{$transaction->reference_code}. You can now start working on the service. Payment will be released after client confirmation.",
            'icon' => 'Wallet',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => 'Start Service',
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'briefcase'
                ]
            ],
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'client_name' => $client->name,
                'client_id' => $client->id,
                'client_avatar' => $client->avatar,
                'service_title' => $transaction->product->title,
                'amount' => $totalPaid,
                'service_provider_amount' => $serviceProviderAmount,
                'payment_method' => 'wallet',
                'payment_breakdown' => $paymentBreakdown,
                'payment_completed' => true,
                'service_start_date' => $transaction->service_start_date,
                'service_deadline' => $transaction->service_deadline
            ]
        ]);
    }

    /**
     * Base method to create a notification
     */
    protected function createNotification(User $user, array $data): Notification
    {
        Log::info('=== CREATING NOTIFICATION ===');
        Log::info('Creating notification for user', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'type' => $data['type'],
            'title' => $data['title'],
            'message' => $data['message']
        ]);

        $notification = Notification::create([
            'user_id' => $user->id,
            'type' => $data['type'],
            'title' => $data['title'],
            'message' => $data['message'],
            'icon' => $data['icon'] ?? null,
            'target_link' => $data['target_link'] ?? null,
            'action_buttons' => $data['action_buttons'] ?? null,
            'metadata' => $data['metadata'] ?? null,
        ]);

        Log::info('Notification created with ID: ' . $notification->id);

        return $notification;
    }
}
