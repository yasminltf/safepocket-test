<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\TransactionStatus;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Inertia\Response;

use App\Traits\NotificationService;

class NotificationController extends Controller
{
    use NotificationService;
    /**
     * Display the notifications page
     */
    public function index(): Response
    {
        $notifications = Auth::user()->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        // mark all notifications as read
        Auth::user()->notifications()->update(['read_at' => now()]);

        return Inertia::render('Notifications/Index', [
            'notifications' => $notifications,
            'unreadCount' => Auth::user()->unreadNotificationsCount(),
        ]);
    }

    /**
     * Get notifications for API
     */
    public function getNotifications(Request $request): JsonResponse
    {
        $user = Auth::user();
        $page = $request->get('page', 1);
        $perPage = $request->get('per_page', 20);

        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'notifications' => $notifications->items(),
            'pagination' => [
                'current_page' => $notifications->currentPage(),
                'last_page' => $notifications->lastPage(),
                'per_page' => $notifications->perPage(),
                'total' => $notifications->total(),
            ],
            'unread_count' => $user->unreadNotificationsCount(),
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(Request $request): JsonResponse
    {
        $request->validate([
            'notification_id' => 'required|exists:notifications,id'
        ]);

        $notification = Notification::where('id', $request->notification_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read',
            'unread_count' => Auth::user()->unreadNotificationsCount(),
        ]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead(): JsonResponse
    {
        Auth::user()->notifications()
            ->unread()
            ->update(['read_at' => now()]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read',
            'unread_count' => 0,
        ]);
    }

    /**
     * Handle notification action
     */
    public function handleAction(Request $request): JsonResponse
    {
        $request->validate([
            'notification_id' => 'required|exists:notifications,id',
            'action' => 'required|string',
        ]);

        $notification = Notification::where('id', $request->notification_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Mark as clicked
        $notification->markAsClicked();

        // Handle different actions
        switch ($request->action) {
            case 'transaction_confirm':
                return $this->handleTransactionConfirm($notification, $request);
            
            case 'transaction_cancel':
                return $this->handleTransactionCancel($notification, $request);
            
            case 'payment':
                return $this->handlePayment($notification, $request);
            
            case 'navigate':
                return $this->handleNavigate($notification, $request);
            
            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Unknown action',
                ], 400);
        }
    }

    /**
     * Handle transaction confirm action
     */
    private function handleTransactionConfirm(Notification $notification, Request $request): JsonResponse
    {
        $transactionId = $notification->metadata['transaction_id'] ?? null;
        
        if (!$transactionId) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction ID not found',
            ], 400);
        }

        // Get transaction to get reference code
        $transaction = \App\Models\Transaction::find($transactionId);
        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found',
            ], 404);
        }

        // Here you would implement the transaction confirmation logic
        // For now, we'll just return a success response
        return response()->json([
            'success' => true,
            'message' => 'Transaction confirmed',
            'redirect' => route('transaction.show', $transaction->reference_code),
        ]);
    }

    /**
     * Handle transaction cancel action
     */
    private function handleTransactionCancel(Notification $notification, Request $request): JsonResponse
    {
        $transactionId = $notification->metadata['transaction_id'] ?? null;
        
        if (!$transactionId) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction ID not found',
            ], 400);
        }

        // Get transaction to get reference code
        $transaction = \App\Models\Transaction::find($transactionId);
        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found',
            ], 404);
        }

        // Here you would implement the transaction cancellation logic
        return response()->json([
            'success' => true,
            'message' => 'Transaction cancelled',
            'redirect' => route('transaction.show', $transaction->reference_code),
        ]);
    }

    /**
     * Handle payment action
     */
    private function handlePayment(Notification $notification, Request $request): JsonResponse
    {
        $transactionId = $notification->metadata['transaction_id'] ?? null;
        
        if (!$transactionId) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction ID not found',
            ], 400);
        }

        // Get transaction to get reference code
        $transaction = \App\Models\Transaction::find($transactionId);
        if (!$transaction) {
            return response()->json([
                'success' => false,
                'message' => 'Transaction not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Redirecting to payment',
            'redirect' => route('transaction.payment', $transaction->reference_code),
        ]);
    }

    /**
     * Handle navigate action
     */
    private function handleNavigate(Notification $notification, Request $request): JsonResponse
    {
        Log::info('=== HANDLE NAVIGATE DEBUG ===');
        Log::info('Notification action buttons:', $notification->action_buttons ?? []);
        
        $route = $notification->action_buttons[0]['route'] ?? null;
        $params = $notification->action_buttons[0]['params'] ?? [];
        
        Log::info('Route:', ['route' => $route]);
        Log::info('Params:', ['params' => $params]);
        
        // Fallback for old notifications that might still have transaction_id
        if (!$route && isset($notification->action_buttons[0]['transaction_id'])) {
            $transactionId = $notification->action_buttons[0]['transaction_id'];
            $transaction = \App\Models\Transaction::find($transactionId);
            
            if ($transaction && $transaction->reference_code) {
                $route = 'transaction.show';
                $params = ['referenceCode' => $transaction->reference_code];
                
                Log::info('Using fallback route generation:', [
                    'transaction_id' => $transactionId,
                    'reference_code' => $transaction->reference_code,
                    'route' => $route,
                    'params' => $params
                ]);
            }
        }
        
        if (!$route) {
            Log::error('Route not found in notification action buttons');
            return response()->json([
                'success' => false,
                'message' => 'Route not found',
            ], 400);
        }

        try {
            $redirectUrl = route($route, $params);
            Log::info('Generated redirect URL:', ['url' => $redirectUrl]);
            
            return response()->json([
                'success' => true,
                'message' => 'Redirecting',
                'redirect' => $redirectUrl,
            ]);
        } catch (\Exception $e) {
            Log::error('Error generating route:', [
                'route' => $route,
                'params' => $params,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Invalid route or parameters',
            ], 400);
        }
    }

    /**
     * Get transaction details for notification action buttons
     */
    public function getTransactionDetails(Request $request): JsonResponse
    {
        $request->validate([
            'transaction_id' => 'required|exists:transactions,id',
            'notification_type' => 'nullable|string',
            'notification_title' => 'nullable|string'
        ]);

        $transaction = \App\Models\Transaction::with(['product', 'buyer', 'seller', 'creator', 'shippingCompany', 'deliveryDetails', 'parcelMachine'])
            ->findOrFail($request->transaction_id);

        // Check if user has access to this transaction
        if ($transaction->buyer_id !== Auth::id() && $transaction->seller_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Access denied',
            ], 403);
        }

        // Determine user's role in the transaction
        $userRole = $transaction->buyer_id === Auth::id() ? 'buyer' : 'seller';
        $isCreator = $transaction->created_by_user_id === Auth::id();

        // Get contextually appropriate action buttons based on notification type and transaction status
        $actionButtons = $this->getContextualActionButtons($transaction, $userRole, $isCreator, $request->notification_type, $request->notification_title);

        return response()->json([
            'success' => true,
            'transaction' => [
                'id' => $transaction->id,
                'reference_code' => $transaction->reference_code,
                'status' => $transaction->status,
                'status_text' => $this->getStatusText($transaction->status),
                'transaction_type' => $transaction->transaction_type,
                'buyer_id' => $transaction->buyer_id,
                'seller_id' => $transaction->seller_id,
                'product' => [
                    'id' => $transaction->product->id,
                    'name' => $transaction->product->name,
                    'title' => $transaction->product->title,
                    'price' => $transaction->product->price,
                    'type' => $transaction->product->type,
                ],
                'buyer' => [
                    'id' => $transaction->buyer->id,
                    'name' => $transaction->buyer->name,
                    'avatar' => $transaction->buyer->avatar,
                ],
                'seller' => [
                    'id' => $transaction->seller->id,
                    'name' => $transaction->seller->name,
                    'avatar' => $transaction->seller->avatar,
                ],
                'creator' => [
                    'id' => $transaction->creator->id,
                    'name' => $transaction->creator->name,
                    'avatar' => $transaction->creator->avatar,
                ],
                'shipping_company' => $transaction->shippingCompany ? [
                    'id' => $transaction->shippingCompany->id,
                    'name' => $transaction->shippingCompany->name,
                    'requires_address' => $transaction->shippingCompany->requires_address,
                ] : null,
                'delivery_details' => $transaction->deliveryDetails ? [
                    'street_line' => $transaction->deliveryDetails->street_line,
                    'city' => $transaction->deliveryDetails->city,
                    'state' => $transaction->deliveryDetails->state,
                    'zip' => $transaction->deliveryDetails->zip,
                    'country' => $transaction->deliveryDetails->country,
                ] : null,
                'parcel_machine' => $transaction->parcelMachine ? [
                    'id' => $transaction->parcelMachine->id,
                    'name' => $transaction->parcelMachine->name,
                ] : null,
                'delivery_address' => $transaction->delivery_address,
                'buyer_confirmed_at' => $transaction->buyer_confirmed_at,
                'seller_confirmed_at' => $transaction->seller_confirmed_at,
                'payment_completed_at' => $transaction->payment_completed_at,
                'confirmation_deadline' => $transaction->confirmation_deadline,
                'payment_deadline' => $transaction->payment_deadline,
            ],
            'user_role' => $userRole,
            'is_creator' => $isCreator,
            'action_buttons' => $actionButtons,
        ]);
    }



    /**
     * Get contextually appropriate action buttons based on notification type and transaction status
     */
    private function getContextualActionButtons($transaction, $userRole, $isCreator, $notificationType = null, $notificationTitle = null): array
    {
        // Handle specific notification types first
        if ($notificationType === 'payment_success' && $notificationTitle === 'Wallet Payment') {
            return [
                [
                    'text' => 'View Wallet',
                    'action' => 'navigate',
                    'route' => 'wallet.index',
                    'params' => [],
                    'style' => 'primary',
                    'icon' => 'Wallet'
                ]
            ];
        }
        
        if ($notificationType === 'payment_success' && $notificationTitle === 'Payment Received') {
            return [
                [
                    'text' => 'Ship Item',
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'truck-time'
                ]
            ];
        }
        
        if ($notificationType === 'transaction_success' && $notificationTitle === 'Item Shipped') {
            return [
                [
                    'text' => 'Confirm Receipt',
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'tick-circle'
                ]
            ];
        }
        
        if ($notificationType === 'wallet_credit') {
            return [
                [
                    'text' => $this->getNotificationTranslation(Auth::user(), 'actionButtons.viewWallet'),
                    'action' => 'navigate',
                    'route' => 'wallet.index',
                    'params' => [],
                    'style' => 'primary',
                    'icon' => 'Wallet'
                ]
            ];
        }
        
        if ($notificationType === 'review_request') {
            return [
                [
                    'text' => $this->getNotificationTranslation(Auth::user(), 'actionButtons.leaveReview'),
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'star-3'
                ]
            ];
        }
        
        // For transaction_request notifications, use the existing dynamic logic
        if ($notificationType === 'transaction_request') {
            return $this->getDynamicActionButtons($transaction, $userRole, $isCreator);
        }
        
        // Default: return transaction status based buttons
        return $this->getDynamicActionButtons($transaction, $userRole, $isCreator);
    }

    /**
     * Get dynamic action buttons based on transaction status and user role
     */
    private function getDynamicActionButtons($transaction, $userRole, $isCreator): array
    {
        $buttons = [];
        $user = Auth::user();

        switch ($transaction->status) {
            case \App\TransactionStatus::WAITING_CONFIRMATION->value:
                if ($userRole === 'buyer' && !$transaction->buyer_confirmed_at) {
                    $buttons[] = [
                        'text' => $this->getNotificationTranslation($user, 'actionButtons.confirm'),
                        'action' => 'transaction_confirm',
                        'style' => 'primary',
                        'icon' => 'tick-circle'
                    ];
                    $buttons[] = [
                        'text' => $this->getNotificationTranslation($user, 'actionButtons.cancel'),
                        'action' => 'transaction_cancel',
                        'style' => 'danger',
                        'icon' => 'close-circle'
                    ];
                } elseif ($userRole === 'seller' && !$transaction->seller_confirmed_at) {
                    $buttons[] = [
                        'text' => $this->getNotificationTranslation($user, 'actionButtons.confirm'),
                        'action' => 'transaction_confirm',
                        'style' => 'primary',
                        'icon' => 'tick-circle'
                    ];
                    $buttons[] = [
                        'text' => $this->getNotificationTranslation($user, 'actionButtons.cancel'),
                        'action' => 'transaction_cancel',
                        'style' => 'danger',
                        'icon' => 'close-circle'
                    ];
                } else {
                    // Both parties confirmed, show waiting message
                    $buttons[] = [
                        'text' => $this->getNotificationTranslation($user, 'actionButtons.viewTransaction'),
                        'action' => 'navigate',
                        'route' => 'transaction.show',
                        'params' => ['referenceCode' => $transaction->reference_code],
                        'style' => 'primary',
                        'icon' => 'eye'
                    ];
                }
                break;

            case \App\TransactionStatus::ACCEPTED->value:
                if ($userRole === 'buyer' && !$transaction->payment_completed_at) {
                    $buttons[] = [
                        'text' => $this->getNotificationTranslation($user, 'actionButtons.makePayment'),
                        'action' => 'payment',
                        'style' => 'primary',
                        'icon' => 'Wallet'
                    ];
                    $buttons[] = [
                        'text' => $this->getNotificationTranslation($user, 'actionButtons.cancel'),
                        'action' => 'transaction_cancel',
                        'style' => 'danger',
                        'icon' => 'close-circle'
                    ];
                } else {
                    $buttons[] = [
                        'text' => $this->getNotificationTranslation($user, 'actionButtons.viewTransaction'),
                        'action' => 'navigate',
                        'route' => 'transaction.show',
                        'params' => ['referenceCode' => $transaction->reference_code],
                        'style' => 'primary',
                        'icon' => 'eye'
                    ];
                }
                break;

            case \App\TransactionStatus::COMPLETED->value:
                if ($userRole === 'seller') {
                    $buttons[] = [
                        'text' => $this->getNotificationTranslation($user, 'actionButtons.shipItem'),
                        'action' => 'navigate',
                        'route' => 'transaction.show',
                        'params' => ['referenceCode' => $transaction->reference_code],
                        'style' => 'primary',
                        'icon' => 'truck-time'
                    ];
                } else {
                    $buttons[] = [
                        'text' => $this->getNotificationTranslation($user, 'actionButtons.viewTransaction'),
                        'action' => 'navigate',
                        'route' => 'transaction.show',
                        'params' => ['referenceCode' => $transaction->reference_code],
                        'style' => 'primary',
                        'icon' => 'eye'
                    ];
                }
                break;

            case \App\TransactionStatus::SHIPPED->value:
                if ($userRole === 'buyer') {
                    $buttons[] = [
                        'text' => $this->getNotificationTranslation($user, 'actionButtons.confirmReceipt'),
                        'action' => 'navigate',
                        'route' => 'transaction.show',
                        'params' => ['referenceCode' => $transaction->reference_code],
                        'style' => 'primary',
                        'icon' => 'tick-circle'
                    ];
                } else {
                    $buttons[] = [
                        'text' => $this->getNotificationTranslation($user, 'actionButtons.viewTransaction'),
                        'action' => 'navigate',
                        'route' => 'transaction.show',
                        'params' => ['referenceCode' => $transaction->reference_code],
                        'style' => 'primary',
                        'icon' => 'eye'
                    ];
                }
                break;

            case \App\TransactionStatus::DELIVERED->value:
                $buttons[] = [
                    'text' => $this->getNotificationTranslation($user, 'actionButtons.leaveReview'),
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'star-3'
                ];
                break;

            default:
                // For other statuses, just show view transaction button
                $buttons[] = [
                    'text' => $this->getNotificationTranslation($user, 'actionButtons.viewTransaction'),
                    'action' => 'navigate',
                    'route' => 'transaction.show',
                    'params' => ['referenceCode' => $transaction->reference_code],
                    'style' => 'primary',
                    'icon' => 'eye'
                ];
                break;
        }

        return $buttons;
    }

    /**
     * Get human-readable status text
     */
    private function getStatusText($status): string
    {
        return match($status) {
            \App\TransactionStatus::PENDING->value => 'Pending',
            \App\TransactionStatus::WAITING_CONFIRMATION->value => 'Waiting Confirmation',
            \App\TransactionStatus::ACCEPTED->value => 'Accepted',
            \App\TransactionStatus::REJECTED->value => 'Rejected',
            \App\TransactionStatus::CANCELLED->value => 'Cancelled',
            \App\TransactionStatus::COMPLETED->value => 'Completed',
            \App\TransactionStatus::SHIPPED->value => 'Shipped',
            \App\TransactionStatus::DELIVERED->value => 'Delivered',
            \App\TransactionStatus::EXPIRED->value => 'Expired',
            \App\TransactionStatus::DISPUTE->value => 'Dispute',
            \App\TransactionStatus::REFUNDED->value => 'Refunded',
            \App\TransactionStatus::CANCELLED_BY_SELLER->value => 'Cancelled by Seller',
            \App\TransactionStatus::CANCELLED_BY_BUYER->value => 'Cancelled by Buyer',
            \App\TransactionStatus::CANCELLED_BY_ADMIN->value => 'Cancelled by Admin',
            \App\TransactionStatus::CANCELLED_BY_SYSTEM->value => 'Cancelled by System',
            default => 'Unknown',
        };
    }

    /**
     * Get unread notifications count
     */
    public function getUnreadCount(): JsonResponse
    {
        // Check if this is an OAuth callback request
        $request = request();
        $currentPath = $request->path();
        $queryParams = $request->all();
        
        // If we're on an OAuth callback or have OAuth parameters, return empty response
        if (str_contains($currentPath, 'callback') || 
            isset($queryParams['code']) || 
            isset($queryParams['state']) || 
            isset($queryParams['error'])) {
            
            Log::info('Notification API called during OAuth flow, returning empty response', [
                'path' => $currentPath,
                'params' => $queryParams
            ]);
            
            return response()->json([
                'success' => true,
                'unread_count' => 0,
            ]);
        }
        
        return response()->json([
            'success' => true,
            'unread_count' => Auth::user()->unreadNotificationsCount(),
        ]);
    }


}
