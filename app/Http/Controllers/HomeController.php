<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
            // $transactions = $user->transactions()->orderBy('created_at', 'desc')->get();
            // $transactionStats = [
            //     'total' => $transactions->count(),
            //     'successful' => $transactions->where('status', 'successful')->count(),
            //     'pending' => $transactions->where('status', 'pending')->count(),
            //     'canceled' => $transactions->where('status', 'canceled')->count(),
            // ];

            $transactions = [];
            $transactionStats = [
                'total' => 0,
                'successful' => 0,
                'pending' => 0,
                'canceled' => 0,
            ];
            return Inertia::render('Dashboard', [
                'canCreateTransaction' => $user->canCreateTransaction(),
                'balance' => $user->balance,
                'transactions' => $transactions,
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
} 