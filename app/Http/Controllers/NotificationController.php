<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class NotificationController extends Controller
{
    /**
     * Display the notifications page
     */
    public function index(): Response
    {
        $notifications = Auth::user()->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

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
        $route = $notification->action_buttons[0]['route'] ?? null;
        $params = $notification->action_buttons[0]['params'] ?? [];
        
        if (!$route) {
            return response()->json([
                'success' => false,
                'message' => 'Route not found',
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Redirecting',
            'redirect' => route($route, $params),
        ]);
    }

    /**
     * Get unread notifications count
     */
    public function getUnreadCount(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'unread_count' => Auth::user()->unreadNotificationsCount(),
        ]);
    }
}
