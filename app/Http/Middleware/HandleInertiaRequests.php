<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use App\Models\WalletTransaction;
use App\Models\Transaction;
use App\Models\Message;
use App\TransactionStatus;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $user,
                'missing_email' => $user ? $user->hasMissingEmail() : null,
            ],
            'ziggy' => fn () => [
                ...config('ziggy', []),
                'location' => $request->url(),
            ],
            'locale' => session('locale', config('app.locale')),
            'flash' => [
                'message' => fn () => $request->session()->get('message'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'badges' => $user ? [
                'wallet' => $this->getWalletBadgeCount($user),
                'transactions' => $this->getTransactionsBadgeCount($user),
                'chat' => $this->getChatBadgeCount($user),
            ] : [
                'wallet' => 0,
                'transactions' => 0,
                'chat' => 0,
            ],
            'unreadNotificationsCount' => $user ? $user->unreadNotificationsCount() : 0,
        ]);
    }

    /**
     * Get wallet badge count (pending wallet transactions + pending deal payments)
     */
    private function getWalletBadgeCount($user): int
    {
        // Count pending wallet transactions (withdrawals waiting for admin)
        $pendingWalletTransactions = WalletTransaction::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        // Count pending deal payments (deals where user is buyer and needs to pay)
        $pendingDealPayments = Transaction::where('buyer_id', $user->id)
            ->where('status', TransactionStatus::ACCEPTED->value)
            ->count();

        return $pendingWalletTransactions + $pendingDealPayments;
    }

    /**
     * Get transactions badge count (open transactions requiring user action)
     */
    private function getTransactionsBadgeCount($user): int
    {
        // Count transactions requiring user action
        $openTransactions = Transaction::where(function($query) use ($user) {
            $query->where('buyer_id', $user->id)
                  ->orWhere('seller_id', $user->id);
        })
        ->whereIn('status', [
            TransactionStatus::WAITING_CONFIRMATION->value, // Waiting for user to confirm
            TransactionStatus::ACCEPTED->value, // Waiting for buyer payment
            TransactionStatus::COMPLETED->value, // Waiting for seller to ship
            TransactionStatus::SHIPPED->value, // Waiting for buyer to confirm delivery
        ])
        ->where(function($query) use ($user) {
            // Only count if user hasn't taken their required action yet
            $query->where(function($subQuery) use ($user) {
                // Waiting confirmation and user hasn't confirmed yet
                $subQuery->where('status', TransactionStatus::WAITING_CONFIRMATION->value)
                         ->where('created_by_user_id', '!=', $user->id)
                         ->where(function($confirmQuery) use ($user) {
                             $confirmQuery->where('buyer_id', $user->id)->whereNull('buyer_confirmed_at')
                                         ->orWhere('seller_id', $user->id)->whereNull('seller_confirmed_at');
                         });
            })
            ->orWhere(function($subQuery) use ($user) {
                // Waiting payment and user is buyer
                $subQuery->where('status', TransactionStatus::ACCEPTED->value)
                         ->where('buyer_id', $user->id);
            })
            ->orWhere(function($subQuery) use ($user) {
                // Waiting shipping and user is seller
                $subQuery->where('status', TransactionStatus::COMPLETED->value)
                         ->where('seller_id', $user->id);
            })
            ->orWhere(function($subQuery) use ($user) {
                // Waiting delivery confirmation and user is buyer
                $subQuery->where('status', TransactionStatus::SHIPPED->value)
                         ->where('buyer_id', $user->id);
            });
        })
        ->count();

        return $openTransactions;
    }

    /**
     * Get chat badge count (unread messages)
     */
    private function getChatBadgeCount($user): int
    {
        // Count unread messages in transactions where user is participant
        $unreadMessages = Message::whereHas('transaction', function($query) use ($user) {
            $query->where('buyer_id', $user->id)
                  ->orWhere('seller_id', $user->id);
        })
        ->where('sender_id', '!=', $user->id) // Not sent by current user
        ->where('is_read', false)
        ->count();

        return $unreadMessages;
    }
}
