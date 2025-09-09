<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionChatController extends Controller
{
    /**
     * Show the transaction chat management page
     */
    public function show($transactionId)
    {
        // Verify the transaction exists
        $transaction = Transaction::with([
            'product',
            'buyer', 
            'seller',
            'creator'
        ])->findOrFail($transactionId);

        return view('admin.transaction-chat', compact('transaction', 'transactionId'));
    }
}
