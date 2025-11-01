<?php

namespace App\Http\Controllers;

use App\Models\Language;
use App\ServiceTransactionStatus;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        /**
         * @var \App\Models\User $user
         */
        $user = Auth::user();

        if ($user->level !== 'starter') {
            // Get user's transactions
            $allTransactions = $user->transactions()
                ->with(['product.category', 'buyer', 'seller', 'creator', 'deliveryDetails.shippingCompany', 'parcelMachine', 'buyerCountry', 'dispute'])
                ->orderBy('created_at', 'desc')
                ->get();

            // Calculate transaction stats - separate by transaction type to avoid conflicts
            $productTransactions = $allTransactions->where('transaction_type', '!=', 'service');
            $serviceTransactions = $allTransactions->where('transaction_type', 'service');

            $transactionStats = [
                'total' => $allTransactions->count(),
                'successful' => $productTransactions->whereIn('status', [
                    \App\TransactionStatus::DELIVERED->value,
                ])->count() + $serviceTransactions->whereIn('status', [
                    \App\ServiceTransactionStatus::SUCCESSFUL->value,
                ])->count(),
                'pending' => $productTransactions->whereIn('status', [
                    \App\TransactionStatus::PENDING->value,
                    \App\TransactionStatus::WAITING_CONFIRMATION->value,
                    \App\TransactionStatus::ACCEPTED->value,
                    \App\TransactionStatus::COMPLETED->value,
                    \App\TransactionStatus::SHIPPED->value,
                ])->count() + $serviceTransactions->whereIn('status', [
                    \App\ServiceTransactionStatus::PENDING->value,
                    \App\ServiceTransactionStatus::WAITING_CONFIRMATION->value,
                    \App\ServiceTransactionStatus::ACCEPTED->value,
                    \App\ServiceTransactionStatus::IN_PROGRESS->value,
                    \App\ServiceTransactionStatus::COMPLETED->value,
                ])->count(),
                'canceled' => $productTransactions->whereIn('status', [
                    \App\TransactionStatus::CANCELLED->value,
                    \App\TransactionStatus::CANCELLED_BY_BUYER->value,
                    \App\TransactionStatus::CANCELLED_BY_SELLER->value,
                    \App\TransactionStatus::CANCELLED_BY_ADMIN->value,
                    \App\TransactionStatus::CANCELLED_BY_SYSTEM->value,
                    \App\TransactionStatus::REJECTED->value,
                    \App\TransactionStatus::EXPIRED->value,
                    \App\TransactionStatus::REFUNDED->value,
                ])->count() + $serviceTransactions->whereIn('status', [
                    \App\ServiceTransactionStatus::CANCELLED->value,
                    \App\ServiceTransactionStatus::CANCELLED_BY_CLIENT->value,
                    \App\ServiceTransactionStatus::CANCELLED_BY_PROVIDER->value,
                    \App\ServiceTransactionStatus::CANCELLED_BY_ADMIN->value,
                    \App\ServiceTransactionStatus::CANCELLED_BY_SYSTEM->value,
                    \App\ServiceTransactionStatus::REJECTED->value,
                    \App\ServiceTransactionStatus::EXPIRED->value,
                    \App\ServiceTransactionStatus::REFUNDED->value,
                ])->count(),
            ];

            // Get latest 5 active/open transactions for display
            // Active transactions are those that are not completed, delivered, cancelled, rejected, expired, or refunded
            $activeProductTransactions = $productTransactions->whereIn('status', [
                \App\TransactionStatus::PENDING->value,
                \App\TransactionStatus::WAITING_CONFIRMATION->value,
                \App\TransactionStatus::ACCEPTED->value,
                \App\TransactionStatus::COMPLETED->value,
                \App\TransactionStatus::SHIPPED->value,
                \App\TransactionStatus::DISPUTE->value,
                \App\TransactionStatus::REPORTED->value,
            ]);

            $activeServiceTransactions = $serviceTransactions->whereIn('status', [
                \App\ServiceTransactionStatus::PENDING->value,
                \App\ServiceTransactionStatus::WAITING_CONFIRMATION->value,
                \App\ServiceTransactionStatus::ACCEPTED->value,
                \App\ServiceTransactionStatus::IN_PROGRESS->value,
                \App\ServiceTransactionStatus::COMPLETED->value,
                \App\ServiceTransactionStatus::DISPUTE->value,
                \App\ServiceTransactionStatus::REPORTED->value,
            ]);

            $activeTransactions = $activeProductTransactions->concat($activeServiceTransactions);

            $latestTransactions = $activeTransactions->map(function ($transaction) use ($user) {
                return $this->formatTransactionForFrontend($transaction, $user);
            });

            return Inertia::render('Dashboard', [
                'canCreateTransaction' => $user->canCreateTransaction(),
                'balance' => $user->balance,
                'transactions' => $latestTransactions,
                'transactionStats' => $transactionStats,
                'languages' => Language::isActive()->orderBy('order')->get(),
            ]);
        }

        return Inertia::render('Dashboard', [
            'canCreateTransaction' => $user->canCreateTransaction(),
            'balance' => $user->balance,
            'transactions' => [],
            'transactionStats' => [
                'total' => 0,
                'successful' => 0,
                'pending' => 0,
                'canceled' => 0,
            ],
            'languages' => Language::isActive()->orderBy('order')->get(),
        ]);
    }

    /**
     * Map transaction status to frontend format based on transaction type
     */
    private function mapTransactionStatus($status, $transactionType = 'product')
    {
        if ($transactionType === 'service') {
            // Handle ServiceTransactionStatus enum values
            switch ($status) {
                case \App\ServiceTransactionStatus::PENDING->value:
                    return 'pending_join';
                case \App\ServiceTransactionStatus::WAITING_CONFIRMATION->value:
                    return 'waiting_confirmation';
                case \App\ServiceTransactionStatus::ACCEPTED->value:
                    return 'waiting_payment';
                case \App\ServiceTransactionStatus::IN_PROGRESS->value:
                    return 'in_progress';
                case \App\ServiceTransactionStatus::COMPLETED->value:
                    return 'service_completed';
                case \App\ServiceTransactionStatus::SUCCESSFUL->value:
                    return 'successful';
                case \App\ServiceTransactionStatus::REJECTED->value:
                    return 'canceled';
                case \App\ServiceTransactionStatus::CANCELLED->value:
                case \App\ServiceTransactionStatus::CANCELLED_BY_CLIENT->value:
                case \App\ServiceTransactionStatus::CANCELLED_BY_PROVIDER->value:
                case \App\ServiceTransactionStatus::CANCELLED_BY_ADMIN->value:
                case \App\ServiceTransactionStatus::CANCELLED_BY_SYSTEM->value:
                    return 'canceled';
                case \App\ServiceTransactionStatus::EXPIRED->value:
                    return 'expired';
                case \App\ServiceTransactionStatus::DISPUTE->value:
                    return 'dispute';
                case \App\ServiceTransactionStatus::REFUNDED->value:
                    return 'refunded';
                case \App\ServiceTransactionStatus::REPORTED->value:
                    return 'reported';
                default:
                    return 'pending_join';
            }
        } else {
            // Handle regular TransactionStatus enum values
            switch ($status) {
                case \App\TransactionStatus::PENDING->value:
                    return 'pending_join';
                case \App\TransactionStatus::WAITING_CONFIRMATION->value:
                    return 'waiting_confirmation';
                case \App\TransactionStatus::ACCEPTED->value:
                    return 'waiting_payment';
                case \App\TransactionStatus::COMPLETED->value:
                    return 'waiting_shipping'; // Payment completed, waiting for seller to ship
                case \App\TransactionStatus::CANCELLED->value:
                case \App\TransactionStatus::CANCELLED_BY_BUYER->value:
                case \App\TransactionStatus::CANCELLED_BY_SELLER->value:
                case \App\TransactionStatus::CANCELLED_BY_ADMIN->value:
                case \App\TransactionStatus::CANCELLED_BY_SYSTEM->value:
                    return 'canceled';
                case \App\TransactionStatus::SHIPPED->value:
                    return 'shipped';
                case \App\TransactionStatus::DELIVERED->value:
                    return 'delivered';
                case \App\TransactionStatus::EXPIRED->value:
                    return 'expired';
                case \App\TransactionStatus::DISPUTE->value:
                    return 'dispute';
                case \App\TransactionStatus::REFUNDED->value:
                    return 'refunded';
                case \App\TransactionStatus::REJECTED->value:
                    return 'canceled';
                default:
                    return 'pending_join';
            }
        }
    }

    private function formatTransactionForFrontend($transaction, $user)
    {
        $isBuyer = $transaction->buyer_id === $user->id;

        return [
            'id' => $transaction->id,
            'reference_code' => $transaction->reference_code,
            'buyer_id' => $transaction->buyer_id,
            'seller_id' => $transaction->seller_id,
            'type' => $transaction->type === 'public' ? 'public' : ($isBuyer ? 'buy' : 'sell'),
            'transaction_type' => $transaction->transaction_type ?? 'product',
            'status' => $this->mapTransactionStatus($transaction->status, $transaction->transaction_type ?? 'product'),
            'price' => number_format($transaction->product->price, 2),
            'created_at' => $transaction->created_at->format('Y-m-d H:i'),
            'createdBy' => $transaction->created_by_user_id,
            'currentUserId' => $user->id,
            'deadlines' => \App\TransactionDeadlineService::getDeadlineStatus($transaction),
            'confirmation_deadline' => $transaction->confirmation_deadline?->format('Y-m-d H:i:s'),
            'payment_deadline' => $transaction->payment_deadline?->format('Y-m-d H:i:s'),
            'buyer_confirmed_at' => $transaction->buyer_confirmed_at?->format('Y-m-d H:i:s'),
            'seller_confirmed_at' => $transaction->seller_confirmed_at?->format('Y-m-d H:i:s'),
            'payment_completed_at' => $transaction->payment_completed_at?->format('Y-m-d H:i:s'),
            'service_executed_at' => $transaction->service_executed_at?->format('Y-m-d H:i:s'),
            'service_confirmed_at' => $transaction->service_confirmed_at?->format('Y-m-d H:i:s'),
            'confirmedUsers' => array_filter([
                $transaction->buyer_confirmed_at ? $transaction->buyer_id : null,
                $transaction->seller_confirmed_at ? $transaction->seller_id : null,
            ]),
            'buyer' => $transaction->buyer ? [
                'id' => $transaction->buyer_id,
                'name' => $transaction->buyer->name(),
                'phone' => $transaction->buyer->phone_number ?? 'N/A',
                'avatar' => $transaction->buyer->avatar ?? 'https://i.pravatar.cc/150?img='.($transaction->buyer->id % 10),
                'verified' => $transaction->buyer->verified ?? false,
                'isMe' => $transaction->buyer_id === $user->id,
            ] : ($transaction->buyer_id ? [
                'id' => $transaction->buyer_id,
                'name' => 'Inactive User',
                'phone' => 'N/A',
                'avatar' => 'https://i.pravatar.cc/150?img=0',
                'verified' => false,
                'isMe' => false,
            ] : null),
            'seller' => $transaction->seller ? [
                'id' => $transaction->seller_id,
                'name' => $transaction->seller->name(),
                'phone' => $transaction->seller->phone_number ?? 'N/A',
                'avatar' => $transaction->seller->avatar ?? 'https://i.pravatar.cc/150?img='.($transaction->seller->id % 10),
                'verified' => $transaction->seller->verified ?? false,
                'isMe' => $transaction->seller_id === $user->id,
            ] : ($transaction->seller_id ? [
                'id' => $transaction->seller_id,
                'name' => 'Inactive User',
                'phone' => 'N/A',
                'avatar' => 'https://i.pravatar.cc/150?img=0',
                'verified' => false,
                'isMe' => false,
            ] : null),
            'delivery_address' => $transaction->delivery_address,
            'delivery_details' => $transaction->deliveryDetails ? [
                'recipient_name' => $transaction->deliveryDetails->recipient_name,
                'recipient_phone' => $transaction->deliveryDetails->recipient_phone,
                'address_title' => $transaction->deliveryDetails->address_title,
                'street_line' => $transaction->deliveryDetails->street_line,
                'city' => $transaction->deliveryDetails->city,
                'state' => $transaction->deliveryDetails->state,
                'zip_code' => $transaction->deliveryDetails->zip_code,
                'country' => $transaction->deliveryDetails->country,
                'formatted_address' => $transaction->deliveryDetails->formatted_address,
                'shipping_company' => $transaction->deliveryDetails->shippingCompany ? [
                    'id' => $transaction->deliveryDetails->shippingCompany->id,
                    'name' => $transaction->deliveryDetails->shippingCompany->name,
                    'image' => $transaction->deliveryDetails->shippingCompany->image,
                    'price' => $transaction->deliveryDetails->shippingCompany->price,
                    'phone' => $transaction->deliveryDetails->shippingCompany->phone,
                    'email' => $transaction->deliveryDetails->shippingCompany->email,
                    'website' => $transaction->deliveryDetails->shippingCompany->website,
                ] : null,
                'shipping_cost_on' => $transaction->deliveryDetails->shipping_cost_on,
                'shipping_time_hours' => $transaction->deliveryDetails->shipping_time_hours,
            ] : null,
            'product' => [
                'name' => $transaction->product->title,
                'category' => $transaction->product->category->name,
                'url' => $transaction->product->link ? $this->shortenUrl($transaction->product->link) : 'N/A',
                'fullUrl' => $transaction->product->link,
                'condition' => $transaction->product->condition,
            ],
            'shipping' => $transaction->shipping ? [
                'tracking_code' => $transaction->shipping->tracking_code,
                'website' => $transaction->shipping->website,
                'description' => $transaction->shipping->description,
                'receipt_path' => $transaction->shipping->receipt_path,
                'shipped_at' => $transaction->shipping->shipped_at?->format('Y-m-d H:i:s'),
                'delivered_at' => $transaction->shipping->delivered_at?->format('Y-m-d H:i:s'),
            ] : null,
            // Add dispute information
            'dispute' => $transaction->dispute ? [
                'id' => $transaction->dispute->id,
                'status' => $transaction->dispute->status,
                'reason' => $transaction->dispute->reason,
                'previous_status' => $transaction->dispute->previous_status,
                'resolved' => $transaction->dispute->resolved,
                'created_at' => $transaction->dispute->created_at->format('Y-m-d H:i'),
                'initiated_by' => $transaction->dispute->initiated_by === $user->id ? 'me' : 'other_party',
            ] : null,
        ];
    }

    /**
     * Shorten URL for display
     */
    private function shortenUrl($url, $maxLength = 40)
    {
        if (strlen($url) <= $maxLength) {
            return $url;
        }

        $parsed = parse_url($url);
        $domain = $parsed['host'] ?? '';
        $path = $parsed['path'] ?? '';

        // Remove www. prefix for cleaner display
        $domain = preg_replace('/^www\./', '', $domain);

        // If domain alone is too long, truncate it
        if (strlen($domain) > $maxLength) {
            return substr($domain, 0, $maxLength - 3).'...';
        }

        // Try to include some path if there's room
        $availableSpace = $maxLength - strlen($domain);
        if ($availableSpace > 5 && ! empty($path)) { // Need at least 5 chars for meaningful path
            $shortenedPath = strlen($path) > $availableSpace - 3
                ? substr($path, 0, $availableSpace - 3).'...'
                : $path;

            return $domain.$shortenedPath;
        }

        return $domain;
    }
}
