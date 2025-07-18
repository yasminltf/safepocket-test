<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\FcmTokenController;
use App\Models\TimeOption;

Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('/transactions', [TransactionController::class, 'apiIndex'])->name('api.transactions.index');
    Route::get('/transactions/recent-users', [TransactionController::class, 'recentUsers'])->name('transactions.recent-users');
    Route::get('/transactions/address/{role}/{partiesId}', [TransactionController::class, 'getAddresses'])->name('transactions.address');
    Route::get('/transactions/{id}', [TransactionController::class, 'apiShow'])->name('api.transactions.show');
    Route::post('/transactions/{id}/ship', [TransactionController::class, 'ship'])->name('transactions.ship');
    Route::post('/transactions/{id}/confirm-delivery', [TransactionController::class, 'confirmDelivery'])->name('transaction.confirm-delivery');
    
    // FCM Token management
    Route::post('/user/fcm-token', [FcmTokenController::class, 'store'])->name('api.fcm-token.store');
    Route::delete('/user/fcm-token', [FcmTokenController::class, 'destroy'])->name('api.fcm-token.destroy');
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
