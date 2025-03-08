<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $user = auth()->user();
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