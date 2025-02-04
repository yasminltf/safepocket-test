<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class WalletController extends Controller
{
    public function index()
    {
        return Inertia::render('Wallet/Index');
    }

    public function create()
    {
        return Inertia::render('Wallet/Create');
    }

    public function store(Request $request)
    {
        // Will implement later
    }

    public function show($id)
    {
        return Inertia::render('Wallet/Show');
    }

    public function edit($id)
    {
        return Inertia::render('Wallet/Edit');
    }

    public function update(Request $request, $id)
    {
        // Will implement later
    }

    public function destroy($id)
    {
        // Will implement later
    }

    public function deposit()
    {
        return Inertia::render('Wallet/Deposit');
    }

    public function withdraw()
    {
        return Inertia::render('Wallet/Withdraw');
    }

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