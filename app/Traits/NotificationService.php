<?php

namespace App\Traits;

use App\Models\Notification;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Translation;
use App\Services\CommissionService;
use App\TransactionStatus;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

trait NotificationService
{
    /**
     * Get translation for notification
     */
    protected function getNotificationTranslation(User $user, string $key, array $replacements = []): string
    {
        $isActionButton = str_starts_with($key, 'actionButtons.');

        $locale = $user->locale ?? 'en';
        $translation = Translation::get($locale, $isActionButton?$key:"notifications.{$key}");

        if (!$translation) {
            // Fallback to English if translation not found
            $translation = Translation::get('en', $isActionButton?$key:"notifications.{$key}");
        }

        if (!$translation) {
            // Final fallback to key itself
            return $key;
        }

        // Replace placeholders
        foreach ($replacements as $placeholder => $value) {
            $translation = str_replace("{{$placeholder}}", $value, $translation);
        }

        return $translation;
    }

    /**
     * Create a transaction invoice approved notification for buyer (when buyer is approved via invoice)
     */
    public function createTransactionInvoiceApprovedNotificationForBuyer(Transaction $transaction, $amount): Notification
    {
        $user = $transaction->buyer;
        return $this->createNotification($user, [
            'type' => Notification::TYPE_PAYMENT_SUCCESS,
            'title' => $this->getNotificationTranslation($user, 'paymentApproved.title'),
            'message' => $this->getNotificationTranslation($user, 'paymentApproved.message', [
                'referenceCode' => $transaction->reference_code
            ]),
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
        $user = $transaction->seller;
        return $this->createNotification($user, [
            'type' => Notification::TYPE_PAYMENT_SUCCESS,
            'title' => $this->getNotificationTranslation($user, 'paymentReceived.title'),
            'message' => $this->getNotificationTranslation($user, 'paymentReceived.message', [
                'referenceCode' => $transaction->reference_code
            ]),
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
        return $this->createNotification($buyer, [
            'type' => Notification::TYPE_TRANSACTION_REFUND,
            'title' => $this->getNotificationTranslation($buyer, 'transactionInvoiceRefunded.title'),
            'message' => $this->getNotificationTranslation($buyer, 'transactionInvoiceRefunded.message', [
                'referenceCode' => $transaction->reference_code
            ]),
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
            'title' => $this->getNotificationTranslation($recipient, 'newTransactionRequest.title'),
            'message' => $this->getNotificationTranslation($recipient, 'newTransactionRequest.message', [
                'creatorName' => $creator->name,
                'productName' => $transaction->product->name,
                'deadlineText' => $deadlineText
            ]),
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
            $message = $this->getNotificationTranslation($creator, 'transactionConfirmed.messageBuyer', [
                'confirmerName' => $confirmer->name
            ]);
        } else {
            // Creator is seller - they need to wait for payment or just acknowledge confirmation
            $message = $this->getNotificationTranslation($creator, 'transactionConfirmed.messageSeller', [
                'confirmerName' => $confirmer->name
            ]);
        }

        // Determine action buttons based on transaction status and creator role
        $actionButtons = [];

        if ($transaction->status === \App\TransactionStatus::ACCEPTED->value) {
            if ($creatorRole === 'buyer') {
                // Creator is buyer - they need to make payment
                $actionButtons[] = [
                    'text' => $this->getNotificationTranslation($creator, 'actionButtons.makePayment'),
                    'action' => 'payment',
                    'style' => 'primary',
                    'icon' => 'wallet'
                ];
            }
        }

        // Always add view transaction button
        $actionButtons[] = [
            'text' => $this->getNotificationTranslation($creator, 'actionButtons.viewTransaction'),
            'action' => 'navigate',
            'route' => 'transaction.show',
            'params' => ['referenceCode' => $transaction->reference_code],
            'style' => 'secondary',
            'icon' => 'eye'
        ];

        return $this->createNotification($creator, [
            'type' => Notification::TYPE_TRANSACTION_REQUEST,
            'title' => $this->getNotificationTranslation($creator, 'transactionConfirmed.title'),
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
            'title' => $this->getNotificationTranslation($buyer, 'invoiceIssued.title'),
            'message' => $this->getNotificationTranslation($buyer, 'invoiceIssued.message', [
                'referenceCode' => $transaction->reference_code
            ]),
            'icon' => 'document',
            'target_link' => route('wallet.index'),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($buyer, 'actionButtons.viewTransaction'),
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

        $messageKey = $transaction->isServiceTransaction() ? 'walletPayment.messageService' : 'walletPayment.messageProduct';
        $message = $this->getNotificationTranslation($buyer, $messageKey, [
            'totalAmount' => $totalAmount,
            'referenceCode' => $transaction->reference_code
        ]);

        return $this->createNotification($buyer, [
            'type' => Notification::TYPE_PAYMENT_SUCCESS,
            'title' => $this->getNotificationTranslation($buyer, 'walletPayment.title'),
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

        $messageKey = $transaction->isServiceTransaction() ? 'paymentReceivedSeller.messageService' : 'paymentReceivedSeller.messageProduct';
        $message = $this->getNotificationTranslation($seller, $messageKey, [
            'buyerName' => $buyer->name,
            'totalPaid' => $totalPaid,
            'referenceCode' => $transaction->reference_code
        ]);

        return $this->createNotification($seller, [
            'type' => Notification::TYPE_PAYMENT_SUCCESS,
            'title' => $this->getNotificationTranslation($seller, 'paymentReceivedSeller.title'),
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
            'title' => $this->getNotificationTranslation($buyer, 'itemShipped.title'),
            'message' => $this->getNotificationTranslation($buyer, 'itemShipped.message', [
                'sellerName' => $seller->name,
                'referenceCode' => $transaction->reference_code
            ]),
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
            'title' => $this->getNotificationTranslation($seller, 'deliveryConfirmed.title'),
            'message' => $this->getNotificationTranslation($seller, 'deliveryConfirmed.message', [
                'buyerName' => $buyer->name,
                'referenceCode' => $transaction->reference_code
            ]),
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
            'title' => $this->getNotificationTranslation($buyer, 'leaveReview.title'),
            'message' => $this->getNotificationTranslation($buyer, 'leaveReview.message', [
                'otherPartyName' => $seller->name
            ]),
            'icon' => 'Star',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($buyer, 'actionButtons.leaveReview'),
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
            'title' => $this->getNotificationTranslation($seller, 'leaveReview.title'),
            'message' => $this->getNotificationTranslation($seller, 'leaveReview.message', [
                'otherPartyName' => $buyer->name
            ]),
            'icon' => 'Star',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($seller, 'actionButtons.leaveReview'),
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
                $messageKey = 'walletCredited.messageWithShippingAndFee';
            } else {
                $messageKey = 'walletCredited.messageWithShipping';
            }
        } else {
            if ($sellerCommission > 0) {
                $messageKey = 'walletCredited.messageWithFee';
            } else {
                $messageKey = 'walletCredited.message';
            }
        }

        $message = $this->getNotificationTranslation($seller, $messageKey, [
            'creditedAmount' => $creditedAmount,
            'referenceCode' => $transaction->reference_code,
            'productPrice' => $productPrice,
            'shippingCost' => $shippingCost,
            'sellerCommission' => $sellerCommission
        ]);

        return $this->createNotification($seller, [
            'type' => Notification::TYPE_WALLET_CREDIT,
            'title' => $this->getNotificationTranslation($seller, 'walletCredited.title'),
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
            'title' => $this->getNotificationTranslation($seller, 'walletCreditAmount.title'),
            'message' => $this->getNotificationTranslation($seller, 'walletCreditAmount.message', [
                'formattedAmount' => $formattedAmount,
                'referenceCode' => $transaction->reference_code,
                'buyerName' => $buyer->name
            ]),
            'icon' => 'Wallet',
            'target_link' => route('wallet.index'),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($seller, 'actionButtons.viewWallet'),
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

        $messageKey = $transaction->isServiceTransaction() ? 'buyRequest.messageService' : 'buyRequest.messageProduct';
        $message = $this->getNotificationTranslation($recipient, $messageKey, [
            'creatorName' => $creator->name,
            'productTitle' => $transaction->product->title,
            'deadlineText' => $deadlineText
        ]);

        return $this->createNotification($recipient, [
            'type' => Notification::TYPE_BUY_REQUEST,
            'title' => $this->getNotificationTranslation($recipient, 'buyRequest.title'),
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

        $messageKey = $transaction->isServiceTransaction() ? 'sellRequest.messageService' : 'sellRequest.messageProduct';
        $message = $this->getNotificationTranslation($recipient, $messageKey, [
            'creatorName' => $creator->name,
            'productTitle' => $transaction->product->title,
            'deadlineText' => $deadlineText
        ]);

        return $this->createNotification($recipient, [
            'type' => Notification::TYPE_TRANSACTION_REQUEST,
            'title' => $this->getNotificationTranslation($recipient, 'sellRequest.title'),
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
            $messageKey = 'publicTransactionJoin.messageSellerJoin';
        } elseif ($joinerRole === 'buyer' && $creatorRole === 'seller') {
            // Buyer joined, creator is seller - just view/wait for payment
            $messageKey = 'publicTransactionJoin.messageBuyerJoin';
        } else {
            // Default message
            $messageKey = 'publicTransactionJoin.messageDefault';
        }

        $message = $this->getNotificationTranslation($creator, $messageKey, [
            'joinerName' => $joiner->name,
            'joinerRole' => $joinerRole
        ]);

        // Determine action buttons based on transaction status and creator role
        $actionButtons = [];

        if ($transaction->status === \App\TransactionStatus::ACCEPTED->value) {
            if ($creatorRole === 'buyer') {
                // Creator is buyer - they need to make payment
                $actionButtons[] = [
                    'text' => $this->getNotificationTranslation($creator, 'actionButtons.makePayment'),
                    'action' => 'payment',
                    'style' => 'primary',
                    'icon' => 'wallet'
                ];
            }
        }

        // Always add view transaction button
        $actionButtons[] = [
            'text' => $this->getNotificationTranslation($creator, 'actionButtons.viewTransaction'),
            'action' => 'navigate',
            'route' => 'transaction.show',
            'params' => ['referenceCode' => $transaction->reference_code],
            'style' => 'secondary',
            'icon' => 'eye'
        ];

        // Create the notification
        $notification = $this->createNotification($creator, [
            'type' => Notification::TYPE_TRANSACTION_REQUEST,
            'title' => $this->getNotificationTranslation($creator, 'publicTransactionJoin.title'),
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
            'title' => $this->getNotificationTranslation($user, 'successfulTransaction.title'),
            'message' => $this->getNotificationTranslation($user, 'successfulTransaction.message'),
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
            'title' => $this->getNotificationTranslation($user, 'chatMessage.title', [
                'senderName' => $senderName
            ]),
            'message' => $this->getNotificationTranslation($user, 'chatMessage.message', [
                'message' => $message,
                'productName' => $productName
            ]),
            'icon' => 'message-text-1',
            'target_link' => isset($metadata['conversation_id']) ? route('chat.show', ['transactionId' => $metadata['conversation_id']]) : null,
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($user, 'actionButtons.viewChat'),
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
            'title' => $this->getNotificationTranslation($user, 'reviewRequest.title'),
            'message' => $this->getNotificationTranslation($user, 'reviewRequest.message', [
                'otherPartyName' => $metadata['other_party_name'] ?? 'User'
            ]),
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
            'title' => $this->getNotificationTranslation($client, 'serviceCompleted.title'),
            'message' => $this->getNotificationTranslation($client, 'serviceCompleted.message', [
                'serviceProviderName' => $serviceProvider->name,
                'referenceCode' => $transaction->reference_code
            ]),
            'icon' => 'tick-circle',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($client, 'actionButtons.reviewConfirm'),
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
            'title' => $this->getNotificationTranslation($serviceProvider, 'serviceDeliveryConfirmed.title'),
            'message' => $this->getNotificationTranslation($serviceProvider, 'serviceDeliveryConfirmed.message', [
                'clientName' => $client->name,
                'referenceCode' => $transaction->reference_code
            ]),
            'icon' => 'tick-circle',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($serviceProvider, 'actionButtons.viewTransaction'),
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'eye'
                ],
                [
                    'text' => $this->getNotificationTranslation($serviceProvider, 'actionButtons.leaveReview'),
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

        $messageKey = $creatorRole === 'client' ? 'newServiceRequest.messageClient' : 'newServiceRequest.messageProvider';
        $message = $this->getNotificationTranslation($recipient, $messageKey, [
            'creatorName' => $creator->name,
            'serviceTitle' => $transaction->product->title,
            'deadlineText' => $deadlineText
        ]);

        return $this->createNotification($recipient, [
            'type' => Notification::TYPE_TRANSACTION_REQUEST,
            'title' => $this->getNotificationTranslation($recipient, 'newServiceRequest.title'),
            'message' => $message,
            'icon' => 'briefcase',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($recipient, 'actionButtons.viewDetails'),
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
            'title' => $this->getNotificationTranslation($client, 'servicePaymentProcessed.title'),
            'message' => $this->getNotificationTranslation($client, 'servicePaymentProcessed.message', [
                'totalAmount' => $totalAmount,
                'referenceCode' => $transaction->reference_code,
                'serviceProviderName' => $serviceProvider->name
            ]),
            'icon' => 'Wallet',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($client, 'actionButtons.viewService'),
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
            'title' => $this->getNotificationTranslation($serviceProvider, 'servicePaymentReceived.title'),
            'message' => $this->getNotificationTranslation($serviceProvider, 'servicePaymentReceived.message', [
                'clientName' => $client->name,
                'totalPaid' => $totalPaid,
                'referenceCode' => $transaction->reference_code
            ]),
            'icon' => 'Wallet',
            'target_link' => route('transaction.show', ['referenceCode' => $transaction->reference_code]),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($serviceProvider, 'actionButtons.startService'),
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
     * Create a withdrawal approved notification
     */
    public function createWithdrawalApprovedNotification(User $user, $withdrawal): Notification
    {
        return $this->createNotification($user, [
            'type' => Notification::TYPE_WITHDRAWAL_APPROVED,
            'title' => $this->getNotificationTranslation($user, 'withdrawalApproved.title'),
            'message' => $this->getNotificationTranslation($user, 'withdrawalApproved.message', [
                'amount' => number_format($withdrawal->amount, 2)
            ]),
            'icon' => 'tick-circle',
            'target_link' => route('wallet.index'),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($user, 'actionButtons.viewWallet'),
                    'action' => 'navigate',
                    'route' => 'wallet.index',
                    'params' => [],
                    'style' => 'primary',
                    'icon' => 'wallet'
                ]
            ],
            'metadata' => [
                'withdrawal_id' => $withdrawal->id,
                'amount' => $withdrawal->amount,
                'bank_name' => $withdrawal->metadata['bank_name'] ?? 'N/A',
                'iban' => $withdrawal->metadata['iban'] ?? 'N/A',
            ]
        ]);
    }

    /**
     * Create a withdrawal rejected notification
     */
    public function createWithdrawalRejectedNotification(User $user, $withdrawal, $rejectionReason): Notification
    {
        return $this->createNotification($user, [
            'type' => Notification::TYPE_WITHDRAWAL_REJECTED,
            'title' => $this->getNotificationTranslation($user, 'withdrawalRejected.title'),
            'message' => $this->getNotificationTranslation($user, 'withdrawalRejected.message', [
                'amount' => number_format($withdrawal->amount, 2)
            ]),
            'icon' => 'close-circle',
            'target_link' => route('wallet.index'),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($user, 'actionButtons.viewWallet'),
                    'action' => 'navigate',
                    'route' => 'wallet.index',
                    'params' => [],
                    'style' => 'primary',
                    'icon' => 'wallet'
                ]
            ],
            'metadata' => [
                'withdrawal_id' => $withdrawal->id,
                'amount' => $withdrawal->amount,
                'rejection_reason' => $rejectionReason,
            ]
        ]);
    }

    /**
     * Create an invoice payment confirmed notification
     */
    public function createInvoicePaymentConfirmedNotification(User $user, $invoice): Notification
    {
        return $this->createNotification($user, [
            'type' => Notification::TYPE_WALLET_CREDIT,
            'title' => $this->getNotificationTranslation($user, 'invoicePaymentConfirmed.title'),
            'message' => $this->getNotificationTranslation($user, 'invoicePaymentConfirmed.message', [
                'amount' => number_format($invoice->amount, 2)
            ]),
            'icon' => 'tick-circle',
            'target_link' => route('wallet.index'),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($user, 'actionButtons.viewWallet'),
                    'action' => 'navigate',
                    'route' => 'wallet.index',
                    'params' => [],
                    'style' => 'primary',
                    'icon' => 'wallet'
                ]
            ],
            'metadata' => [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'amount' => $invoice->amount,
                'payment_method' => 'invoice',
            ]
        ]);
    }

    /**
     * Create an invoice payment denied notification
     */
    public function createInvoicePaymentDeniedNotification(User $user, $invoice): Notification
    {
        return $this->createNotification($user, [
            'type' => 'invoice_payment_denied',
            'title' => $this->getNotificationTranslation($user, 'invoicePaymentDenied.title'),
            'message' => $this->getNotificationTranslation($user, 'invoicePaymentDenied.message', [
                'amount' => number_format($invoice->amount, 2)
            ]),
            'icon' => 'close-circle',
            'target_link' => route('wallet.index'),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($user, 'actionButtons.viewWallet'),
                    'action' => 'navigate',
                    'route' => 'wallet.index',
                    'params' => [],
                    'style' => 'primary',
                    'icon' => 'wallet'
                ]
            ],
            'metadata' => [
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'amount' => $invoice->amount,
                'status' => 'cancelled',
            ]
        ]);
    }

    /**
     * Create a verification approved notification
     */
    public function createVerificationApprovedNotification(User $user, $verification): Notification
    {
        $newLevel = $user->calculateUserLevel();
        
        // Get user-friendly level name
        $levelName = match($newLevel) {
            'starter' => 'Starter',
            'intermediate' => 'Intermediate',
            'advanced' => 'Advanced',
            'trusted_merchant' => 'Trusted Merchant',
            default => 'Starter'
        };
        
        return $this->createNotification($user, [
            'type' => 'verification_approved',
            'title' => $this->getNotificationTranslation($user, 'verificationApproved.title'),
            'message' => $this->getNotificationTranslation($user, 'verificationApproved.message', [
                'levelName' => $levelName
            ]),
            'icon' => 'tick-circle',
            'target_link' => route('profile.index'),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($user, 'actionButtons.viewProfile'),
                    'action' => 'navigate',
                    'route' => 'profile.index',
                    'params' => [],
                    'style' => 'primary',
                    'icon' => 'user'
                ]
            ],
            'metadata' => [
                'verification_id' => $verification->id,
                'new_user_level' => $newLevel,
                'verification_method' => $verification->verification_method,
                'approved_at' => now()->toISOString()
            ]
        ]);
    }

    /**
     * Create a verification rejected notification
     */
    public function createVerificationRejectedNotification(User $user, $verification, $rejectionReason = null): Notification
    {
        $messageKey = 'verificationRejected.message';
        $replacements = [];
        
        if ($rejectionReason) {
            $messageKey = 'verificationRejected.messageWithReason';
            $replacements['reason'] = $rejectionReason;
        }
        
        return $this->createNotification($user, [
            'type' => 'verification_rejected',
            'title' => $this->getNotificationTranslation($user, 'verificationRejected.title'),
            'message' => $this->getNotificationTranslation($user, $messageKey, $replacements),
            'icon' => 'close-circle',
            'target_link' => route('profile.verification'),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($user, 'actionButtons.tryAgain'),
                    'action' => 'navigate',
                    'route' => 'profile.verification',
                    'params' => [],
                    'style' => 'primary',
                    'icon' => 'refresh'
                ]
            ],
            'metadata' => [
                'verification_id' => $verification->id,
                'rejection_reason' => $rejectionReason,
                'rejected_at' => now()->toISOString()
            ]
        ]);
    }

    /**
     * Create an address verification approved notification
     */
    public function createAddressVerificationApprovedNotification(User $user, $verification, $oldLevel, $newLevel): Notification
    {
        return $this->createNotification($user, [
            'type' => 'address_verification_approved',
            'title' => $this->getNotificationTranslation($user, 'addressVerificationApproved.title'),
            'message' => $this->getNotificationTranslation($user, 'addressVerificationApproved.message'),
            'icon' => 'tick-circle',
            'target_link' => route('profile.level'),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($user, 'actionButtons.viewProfile'),
                    'action' => 'navigate',
                    'route' => 'profile.level',
                    'params' => [],
                    'style' => 'primary',
                    'icon' => 'user'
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
    }

    /**
     * Create an address verification rejected notification
     */
    public function createAddressVerificationRejectedNotification(User $user, $verification, $rejectionReason): Notification
    {
        return $this->createNotification($user, [
            'type' => 'address_verification_rejected',
            'title' => $this->getNotificationTranslation($user, 'addressVerificationRejected.title'),
            'message' => $this->getNotificationTranslation($user, 'addressVerificationRejected.message'),
            'icon' => 'close-circle',
            'target_link' => route('profile.level'),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($user, 'actionButtons.viewProfile'),
                    'action' => 'navigate',
                    'route' => 'profile.level',
                    'params' => [],
                    'style' => 'secondary',
                    'icon' => 'user'
                ]
            ],
            'metadata' => [
                'verification_type' => 'address',
                'rejection_reason' => $rejectionReason,
                'rejected_at' => now()->toISOString(),
                'admin_id' => \Illuminate\Support\Facades\Auth::id()
            ]
        ]);
    }

    /**
     * Create a support ticket reply notification
     */
    public function createSupportTicketReplyNotification(User $user, \App\Models\SupportTicket $ticket, $message, $adminName): Notification
    {
        return $this->createNotification($user, [
            'type' => Notification::TYPE_SUPPORT,
            'title' => $this->getNotificationTranslation($user, 'supportTicketReply.title'),
            'message' => $this->getNotificationTranslation($user, 'supportTicketReply.message', [
                'ticketTitle' => $ticket->title,
                'adminName' => $adminName
            ]),
            'icon' => 'info-circle',
            'target_link' => route('support.show', $ticket),
            // 'action_buttons' => [
            //     [
            //         'text' => $this->getNotificationTranslation($user, 'actionButtons.viewTicket'),
            //         'action' => 'navigate',
            //         'route' => 'support.show',
            //         'params' => ['ticket' => $ticket],
            //         'style' => 'primary',
            //         'icon' => 'eye'
            //     ]
            // ],
            'metadata' => [
                'ticket_id' => $ticket->id,
                'message_id' => $message->id,
                'admin_name' => $adminName,
                'ticket_title' => $ticket->title
            ]
        ]);
    }

    /**
     * Create a notification for the user who opened a dispute informing them an agent will join soon
     */
    public function createDisputeOpenerNotification(User $user, Transaction $transaction, \App\Models\Dispute $dispute): Notification
    {
        return $this->createNotification($user, [
            'type' => Notification::TYPE_DISPUTE_OPENED,
            'title' => $this->getNotificationTranslation($user, 'disputeOpenerAgentJoining.title'),
            'message' => $this->getNotificationTranslation($user, 'disputeOpenerAgentJoining.message'),
            'icon' => 'warning-2',
            'target_link' => route('dispute.show', $transaction->id),
            'action_buttons' => [
                [
                    'text' => $this->getNotificationTranslation($user, 'actionButtons.viewDispute'),
                    'action' => 'navigate',
                    'route' => 'dispute.show',
                    'params' => ['transactionId' => $transaction->id],
                    'style' => 'primary'
                ]
            ],
            'metadata' => [
                'transaction_id' => $transaction->id,
                'transaction_reference' => $transaction->reference_code,
                'dispute_id' => $dispute->id,
                'product_name' => $transaction->product->name ?? 'Product',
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
