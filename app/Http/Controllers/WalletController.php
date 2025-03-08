<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class WalletController extends Controller
{
    /**
     * Index - This is the wallet index page.
     * 
     * @return \Inertia\Response
     */
    public function index()
    {
        $user = Auth::user();
        return Inertia::render('Wallet/Index', [
            'balance' => $user->balance,
            'transactions' => []
        ]);
    }

    /**
     * Deposit - This is the deposit page.
     * 
     * @return \Inertia\Response
     */
    public function deposit()
    {
        return Inertia::render('Wallet/Deposit');
    }

    /**
     * Withdraw - This is the withdrawal page.
     * 
     * @return \Inertia\Response
     */
    public function withdraw()
    {
        return Inertia::render('Wallet/Withdraw', [
            'balance' => Auth::user()->balance,
        ]);
    }

    /**
     * Pre Withdraw - This is the first step of the withdrawal process.
     * 
     * @param Request $request
     * @return \Inertia\Response
     */
    public function preWithdraw(Request $request)
    {
        $withdrawData = $request->validate([
            'amount' => 'required|numeric|min:1',
            'bankName' => 'required|string',
            'iban' => 'required|string',
            'fullName' => 'required|string',
            'fee' => 'required|numeric',
            'amountToReceive' => 'required|numeric'
        ]);

        return Inertia::render('Wallet/PreWithdraw', [
            'withdrawData' => $withdrawData
        ]);
    }

    /**
     * Withdraw Success - This is the final step of the withdrawal process.
     * 
     * @param Request $request
     * @return \Inertia\Response
     */
    public function withdrawSuccess(Request $request)
    {
        $withdrawData = $request->validate([
            'amount' => 'required|numeric|min:1',
            'bankName' => 'required|string',
            'iban' => 'required|string',
            'fullName' => 'required|string',
            'fee' => 'required|numeric',
            'amountToReceive' => 'required|numeric'
        ]);

        // Here you would typically process the withdrawal in your backend
        // For now, we'll just show the success page

        return Inertia::render('Wallet/WithdrawSuccess', [
            'withdrawData' => $withdrawData
        ]);
    }
}