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
}