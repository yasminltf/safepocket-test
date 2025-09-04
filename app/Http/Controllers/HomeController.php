<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\TransactionDeadlineService;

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
                ->with(['product.category', 'buyer', 'seller', 'creator', 'deliveryDetails.shippingCompany', 'dispute'])
                ->orderBy('created_at', 'desc')
                ->get();
            
            // Calculate transaction stats
            $transactionStats = [
                'total' => $allTransactions->count(),
                'successful' => $allTransactions->whereIn('status', [
                    \App\TransactionStatus::DELIVERED->value
                ])->count(),
                'pending' => $allTransactions->whereIn('status', [
                    \App\TransactionStatus::PENDING->value,
                    \App\TransactionStatus::WAITING_CONFIRMATION->value,
                    \App\TransactionStatus::ACCEPTED->value,
                    \App\TransactionStatus::COMPLETED->value,
                    \App\TransactionStatus::SHIPPED->value
                ])->count(),
                'canceled' => $allTransactions->whereIn('status', [
                    \App\TransactionStatus::CANCELLED->value,
                    \App\TransactionStatus::CANCELLED_BY_BUYER->value,
                    \App\TransactionStatus::CANCELLED_BY_SELLER->value,
                    \App\TransactionStatus::CANCELLED_BY_ADMIN->value,
                    \App\TransactionStatus::CANCELLED_BY_SYSTEM->value,
                    \App\TransactionStatus::REJECTED->value,
                    \App\TransactionStatus::EXPIRED->value,
                    \App\TransactionStatus::REFUNDED->value
                ])->count(),
            ];
            
            // Get latest 5 active/open transactions for display
            // Active transactions are those that are not completed, delivered, cancelled, rejected, expired, or refunded
            $activeTransactions = $allTransactions->whereIn('status', [
                \App\TransactionStatus::PENDING->value,
                \App\TransactionStatus::WAITING_CONFIRMATION->value,
                \App\TransactionStatus::ACCEPTED->value,
                \App\TransactionStatus::COMPLETED->value,
                \App\TransactionStatus::SHIPPED->value,
                \App\TransactionStatus::DISPUTE->value,
                \App\TransactionStatus::REPORTED->value
            ]);
            
            $latestTransactions = $activeTransactions->take(5)->map(function($transaction) use ($user) {
                return $this->formatTransactionForFrontend($transaction, $user);
            });
            
            return Inertia::render('Dashboard', [
                'canCreateTransaction' => $user->canCreateTransaction(),
                'balance' => $user->balance,
                'transactions' => $latestTransactions,
                'transactionStats' => $transactionStats,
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
        ]);
    }
    
    /**
     * Map transaction status to frontend format
     */
    private function mapTransactionStatus($status)
    {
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


    private function formatTransactionForFrontend($transaction, $user)
    {
        $isBuyer = $transaction->buyer_id === $user->id;
        
        return [
            'id' => $transaction->id,
            'reference_code' => $transaction->reference_code,
            'buyer_id' => $transaction->buyer_id,
            'seller_id' => $transaction->seller_id,
            'type' => $transaction->type === 'public' ? 'public' : ($isBuyer ? 'buy' : 'sell'),
            'status' => $this->mapTransactionStatus($transaction->status),
            'price' => number_format($transaction->product->price, 2),
            'created_at' => $transaction->created_at->format('Y-m-d H:i'),
            'createdBy' => $transaction->created_by_user_id,
            'currentUserId' => $user->id,
            'deadlines' => \App\TransactionDeadlineService::getDeadlineStatus($transaction),
            'confirmation_deadline' => $transaction->confirmation_deadline?->format('Y-m-d H:i:s'),
            'payment_deadline' => $transaction->payment_deadline?->format('Y-m-d H:i:s'),
            'confirmedUsers' => array_filter([
                $transaction->buyer_confirmed_at ? $transaction->buyer_id : null,
                $transaction->seller_confirmed_at ? $transaction->seller_id : null,
            ]),
            'buyer' => $transaction->buyer ? [
                'id' => $transaction->buyer_id,
                'name' => $transaction->buyer->name,
                'phone' => $transaction->buyer->phone_number ?? 'N/A',
                'avatar' => $transaction->buyer->avatar ?? 'https://i.pravatar.cc/150?img=' . ($transaction->buyer->id % 10),
                'verified' => $transaction->buyer->verified ?? false,
                'isMe' => $transaction->buyer_id === $user->id
            ] : null,
            'seller' => $transaction->seller ? [
                'id' => $transaction->seller_id,
                'name' => $transaction->seller->name,
                'phone' => $transaction->seller->phone_number ?? 'N/A',
                'avatar' => $transaction->seller->avatar ?? 'https://i.pravatar.cc/150?img=' . ($transaction->seller->id % 10),
                'verified' => $transaction->seller->verified ?? false,
                'isMe' => $transaction->seller_id === $user->id
            ] : null,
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
                'condition' => $transaction->product->condition
            ],
            'shipping' => $transaction->shipping ? [
                'tracking_code' => $transaction->shipping->tracking_code,
                'website' => $transaction->shipping->website,
                'description' => $transaction->shipping->description,
                'receipt_path' => $transaction->shipping->receipt_path,
                'shipped_at' => $transaction->shipping->shipped_at?->format('Y-m-d H:i'),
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
            return substr($domain, 0, $maxLength - 3) . '...';
        }
        
        // Try to include some path if there's room
        $availableSpace = $maxLength - strlen($domain);
        if ($availableSpace > 5 && !empty($path)) { // Need at least 5 chars for meaningful path
            $shortenedPath = strlen($path) > $availableSpace - 3 
                ? substr($path, 0, $availableSpace - 3) . '...' 
                : $path;
            return $domain . $shortenedPath;
        }
        
        return $domain;
    }
} 