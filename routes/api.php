<?php

use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\TourController;
use App\Http\Controllers\Api\TranslationController;
use App\Http\Controllers\Api\ShippingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FcmTokenController;
use App\Http\Controllers\KycSentenceController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\TransactionController;
use App\Models\TimeOption;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Translation routes (public access)
Route::prefix('translations')->group(function () {
    Route::get('/{locale}', [TranslationController::class, 'getTranslations'])->name('api.translations.get');
    Route::get('/{locale}/{key}', [TranslationController::class, 'getTranslation'])->name('api.translations.get.key');
});

Route::middleware(['web', 'auth', 'suspended'])->group(function () {
    // KYC Sentences (authenticated users only)
    Route::get('/kyc-sentences', [KycSentenceController::class, 'index'])->name('api.kyc-sentences.index');
    // Translation management routes (authenticated)
    Route::prefix('translations')->group(function () {
        Route::put('/{locale}/{key}', [TranslationController::class, 'updateTranslation'])->name('api.translations.update');
        Route::delete('/{locale}/cache', [TranslationController::class, 'clearCache'])->name('api.translations.clear-cache');
    });

    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    
    // Shipping routes
    Route::prefix('shipping')->group(function () {
        Route::get('/countries', [ShippingController::class, 'getCountriesWithShippingCompanies'])->name('api.shipping.countries');
        Route::get('/countries/active', [ShippingController::class, 'getActiveCountries'])->name('api.shipping.countries.active');
        Route::get('/companies-by-country', [ShippingController::class, 'getShippingCompaniesByCountry'])->name('api.shipping.companies-by-country');
        Route::get('/parcel-machines', [ShippingController::class, 'getParcelMachines'])->name('api.shipping.parcel-machines');
        Route::get('/package-sizes', [ShippingController::class, 'getPackageSizes'])->name('api.shipping.package-sizes');
    });
    
    Route::get('/transactions', [TransactionController::class, 'apiIndex'])->name('api.transactions.index');
    Route::get('/transactions/recent-users', [TransactionController::class, 'recentUsers'])->name('transactions.recent-users');
    Route::post('/transactions/check-email', [TransactionController::class, 'checkEmail'])->name('transactions.check-email');
    Route::get('/transactions/address/{role}/{partiesId}', [TransactionController::class, 'getAddresses'])->name('transactions.address');
    Route::get('/transactions/{referenceCode}', [TransactionController::class, 'apiShow'])->name('api.transactions.show');
    Route::get('/transactions/{referenceCode}/history', [TransactionController::class, 'getHistory'])->name('api.transactions.history');
    Route::post('/transactions/{referenceCode}/ship', [TransactionController::class, 'ship'])->name('transactions.ship');

    // Service transaction routes
    Route::post('/transactions/{id}/mark-service-completed', [TransactionController::class, 'markServiceCompleted'])->name('api.transactions.mark-service-completed');
    Route::post('/transactions/{id}/confirm-service-delivery', [TransactionController::class, 'confirmServiceDelivery'])->name('api.transactions.confirm-service-delivery');

    Route::get('/transaction-files/{path}', [TransactionController::class, 'downloadFile'])->name('api.transaction-files.download')->where('path', '.*');

    // Chat routes
    Route::get('/chats', [ChatController::class, 'apiIndex'])->name('api.chats.index');
    Route::get('/chat/{transactionId}/messages', [ChatController::class, 'getMessages'])->name('api.chat.messages');

    // Support routes
    Route::get('/support/{ticket}/messages', [App\Http\Controllers\SupportController::class, 'getMessages'])->name('api.support.messages');

    // FCM Token management
    Route::post('/user/fcm-token', [FcmTokenController::class, 'store'])->name('api.fcm-token.store');
    Route::delete('/user/fcm-token', [FcmTokenController::class, 'destroy'])->name('api.fcm-token.destroy');

    // Review routes
    Route::get('/review-subjects', [ReviewController::class, 'getReviewSubjects'])->name('api.review.subjects');
    Route::get('/transactions/{referenceCode}/can-review', [ReviewController::class, 'canReview'])->name('api.transactions.can-review');
    Route::post('/transactions/{referenceCode}/review', [ReviewController::class, 'submitReview'])->name('api.transactions.review');

    // Notification routes
    Route::get('/notifications/unread-count', [NotificationController::class, 'getUnreadCount']);
    Route::post('/notifications/mark-read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    Route::post('/notifications/action', [NotificationController::class, 'handleAction']);

    // Tour routes
    Route::prefix('user')->group(function () {
        Route::get('/tour-status/{tourName}', [TourController::class, 'getTourStatus'])->name('api.user.tour-status');
        Route::post('/tour-completed', [TourController::class, 'markTourCompleted'])->name('api.user.tour-completed');
        Route::post('/tour-reset', [TourController::class, 'resetTour'])->name('api.user.tour-reset');
        Route::post('/tours-reset-all', [TourController::class, 'resetAllTours'])->name('api.user.tours-reset-all');
        Route::get('/completed-tours', [TourController::class, 'getCompletedTours'])->name('api.user.completed-tours');
    });

    // Wallet routes
    Route::get('/withdrawal-requirements', function () {
        $user = Auth::user();

        return response()->json([
            'requirements' => $user->getWithdrawalRequirements(),
        ]);
    })->name('api.withdrawal-requirements');

    // User transaction limits
    Route::get('/user/transaction-limits', function () {
        $user = Auth::user();

        return response()->json($user->getTransactionCreationRequirements());
    })->name('api.user.transaction-limits');

    // Verification config routes
    Route::get('/verification-configs/{level}', function ($level) {
        $config = \App\Models\VerificationConfig::getByLevel($level);

        if (! $config) {
            return response()->json(['error' => 'Verification level not found'], 404);
        }

        // Get user's locale for localized abilities
        $user = Auth::user();
        $userLocale = $user ? ($user->locale ?? app()->getLocale()) : app()->getLocale();

        return response()->json([
            'level' => $config->level,
            'name' => $config->name,
            'description' => $config->description,
            'max_transaction_amount' => $config->max_transaction_amount,
            'max_open_transactions' => $config->max_open_transactions,
            'can_create_transactions' => $config->can_create_transactions,
            'can_join_transactions' => $config->can_join_transactions,
            'can_withdraw_funds' => $config->can_withdraw_funds,
            'requires_biometric' => $config->requires_biometric,
            'requires_bank_account' => $config->requires_bank_account,
            'requires_address_verification' => $config->requires_address_verification,
            'requires_id_verification' => $config->requires_id_verification,
            'abilities' => $config->getLocalizedAbilities($userLocale),
        ]);
    })->name('api.verification-configs.show');

    // Financial settings routes
    Route::get('/financial-settings', function () {
        $settings = \App\Models\FinancialSettings::getActive();

        if (! $settings) {
            return response()->json(['error' => 'No active financial settings found'], 404);
        }

        return response()->json([
            'onlineBanking_fee_before' => $settings->online_banking_fee_before,
            'onlineBanking_fee_after' => $settings->online_banking_fee_after,
            'card_fee_before' => $settings->card_fee_before,
            'card_fee_after' => $settings->card_fee_after,
            'invoice_fee_before' => $settings->invoice_fee_before,
            'invoice_fee_after' => $settings->invoice_fee_after,
            'withdraw_fee_before' => $settings->withdraw_fee_before,
            'withdraw_fee_after' => $settings->withdraw_fee_after,
        ]);
    })->name('api.financial-settings');
});

Route::get('/time-options', function () {
    $options = TimeOption::all()->groupBy('type')->map(function ($group) {
        return $group->sortBy('order')->values()->map(function ($item) {
            return [
                'id' => $item->id,
                'value' => $item->value,
                'order' => $item->order,
            ];
        });
    });

    return response()->json($options);
});
