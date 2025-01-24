<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class TransactionController extends Controller
{
    public function index()
    {
        return Inertia::render('Transaction/Index');
    }

    public function create()
    {
        return Inertia::render('Transaction/Create');
    }

    public function store(Request $request)
    {
        // Will implement later
    }

    public function show($id)
    {
        return Inertia::render('Transaction/Show');
    }

    public function edit($id)
    {
        return Inertia::render('Transaction/Edit');
    }

    public function update(Request $request, $id)
    {
        // Will implement later
    }

    public function destroy($id)
    {
        // Will implement later
    }
} 