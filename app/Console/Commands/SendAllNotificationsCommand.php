<?php

namespace App\Console\Commands;

use App\Models\Transaction;
use App\Models\User;
use App\Traits\NotificationService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class SendAllNotificationsCommand extends Command
{
    use NotificationService;

    /**
     * The name and signature of the console command.
     */
    protected $signature = 'notifications:send-all {user : User ID or email} {--transaction= : Transaction ID to use}';

    /**
     * The console command description.
     */
    protected $description = 'Send one of each notification from NotificationService to a specific user.';

    public function handle(): int
    {
        $userArg = $this->argument('user');
        $transactionId = $this->option('transaction');

        $user = is_numeric($userArg)
            ? User::query()->find($userArg)
            : User::query()->where('email', $userArg)->first();

        if (!$user) {
            $this->error('User not found. Provide a valid user ID or email.');
            return self::FAILURE;
        }

        $transaction = null;
        if ($transactionId) {
            $transaction = Transaction::query()->with(['buyer', 'seller', 'creator', 'product', 'shipping'])->find($transactionId);
        } else {
            $transaction = Transaction::query()
                ->with(['buyer', 'seller', 'creator', 'product', 'shipping'])
                ->where(function ($q) use ($user) {
                    $q->where('buyer_id', $user->id)
                        ->orWhere('seller_id', $user->id);
                })
                ->latest('id')
                ->first();
        }

        if (!$transaction) {
            $this->warn('No transaction found. Some notifications that require a transaction will be skipped.');
        }

        $this->info("Sending notifications to {$user->email} ({$user->id})...");

        $sent = 0;
        $skipped = 0;

        $sendOrSkip = function (string $label, callable $callback) use (&$sent, &$skipped) {
            try {
                $callback();
                $this->line("- Sent: {$label}");
                $sent++;
            } catch (\Throwable $e) {
                $this->line("- Skipped {$label}: " . $e->getMessage());
                $skipped++;
            }
        };

        // Helpers to infer roles
        $buyer = $transaction?->buyer;
        $seller = $transaction?->seller;
        $creator = $transaction?->creator;
        if (!$creator) {
            $creator = $buyer ?: $seller ?: $user;
        }
        $otherUser = User::query()->whereKeyNot($user->id)->latest('id')->first();

        // Transaction-based notifications
        if ($transaction && $creator && $buyer && $seller) {
            $sendOrSkip('Transaction Request', function () use ($user, $transaction) {
                $this->createTransactionRequestNotification($user, $transaction, Carbon::now()->addDays(2));
            });

            $sendOrSkip('Transaction Confirmed', function () use ($creator, $transaction) {
                $this->createTransactionConfirmationNotification($creator, $transaction);
            });

            $sendOrSkip('Invoice Issued', function () use ($buyer, $transaction) {
                $this->createInvoiceIssuedNotification($buyer, $transaction, 'INV-TEST-001');
            });

            $sendOrSkip('Wallet Payment (Buyer)', function () use ($buyer, $transaction) {
                $this->createWalletPaymentNotification($buyer, $transaction);
            });

            $sendOrSkip('Payment Received (Seller)', function () use ($seller, $transaction) {
                $this->createPaymentReceivedNotification($seller, $transaction);
            });

            $sendOrSkip('Item Shipped (Buyer)', function () use ($buyer, $transaction) {
                $this->createShippingNotification($buyer, $transaction);
            });

            $sendOrSkip('Delivery Confirmed (Seller)', function () use ($seller, $transaction) {
                $this->createDeliveryConfirmationNotification($seller, $transaction);
            });

            $sendOrSkip('Buyer Review Request', function () use ($buyer, $transaction) {
                $this->createBuyerReviewRequestNotification($buyer, $transaction);
            });

            $sendOrSkip('Seller Review Request', function () use ($seller, $transaction) {
                $this->createSellerReviewRequestNotification($seller, $transaction);
            });

            $sendOrSkip('Wallet Credited (auto)', function () use ($seller, $transaction) {
                $this->createWalletCreditNotification($seller, $transaction);
            });

            $sendOrSkip('Wallet Credited (amount)', function () use ($seller, $transaction) {
                $this->createWalletCreditAmountNotification($seller, $transaction, 12.34);
            });

            $sendOrSkip('Buy Request', function () use ($user, $transaction) {
                $this->createBuyRequestNotification($user, $transaction, Carbon::now()->addHours(48));
            });

            $sendOrSkip('Sell Request', function () use ($user, $transaction) {
                $this->createSellRequestNotification($user, $transaction, Carbon::now()->addHours(48));
            });

            if ($creator && $otherUser) {
                $sendOrSkip('Public Transaction Joined', function () use ($creator, $transaction, $otherUser) {
                    $this->createPublicTransactionJoinNotification($creator, $transaction, $otherUser);
                });
            }

            // Service-flow notifications
            $sendOrSkip('Service Completed', function () use ($buyer, $transaction) {
                $this->createServiceCompletedNotification($buyer, $transaction);
            });

            $sendOrSkip('Service Delivery Confirmed', function () use ($seller, $transaction) {
                $this->createServiceDeliveryConfirmedNotification($seller, $transaction);
            });

            $sendOrSkip('Service Request', function () use ($user, $transaction) {
                $this->createServiceRequestNotification($user, $transaction, Carbon::now()->addDays(2));
            });

            $sendOrSkip('Service Payment (Client)', function () use ($buyer, $transaction) {
                $this->createServicePaymentNotification($buyer, $transaction);
            });

            $sendOrSkip('Service Payment Received (Provider)', function () use ($seller, $transaction) {
                $this->createServicePaymentReceivedNotification($seller, $transaction);
            });
        } else {
            $this->warn('Skipping transaction-based notifications due to missing transaction/relations.');
        }

        // Generic notifications using metadata only
        $sendOrSkip('Transaction Success (generic)', function () use ($user, $transaction) {
            $this->createTransactionSuccessNotification($user, [
                'transaction_id' => $transaction?->id,
                'transaction_reference' => $transaction?->reference_code,
            ]);
        });

        $sendOrSkip('Chat Message', function () use ($user, $transaction) {
            $this->createChatMessageNotification($user, [
                'sender_name' => 'System Tester',
                'message' => 'Test message',
                'product_name' => $transaction?->product->title ?? 'Sample Product',
                'conversation_id' => $transaction?->id,
            ]);
        });

        $sendOrSkip('Review Request (generic)', function () use ($user, $transaction) {
            $this->createReviewRequestNotification($user, [
                'other_party_name' => 'Counterparty',
                'transaction_reference' => $transaction?->reference_code,
            ]);
        });

        $this->info("Done. Sent {$sent}, skipped {$skipped}.");

        return self::SUCCESS;
    }
}


