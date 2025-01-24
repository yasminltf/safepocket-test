<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class ChatController extends Controller
{
    public function index()
    {
        return Inertia::render('Chat/Index');
    }

    public function create()
    {
        return Inertia::render('Chat/Create');
    }

    public function store(Request $request)
    {
        // Will implement later
    }

    public function show($id)
    {
        return Inertia::render('Chat/Show');
    }

    public function edit($id)
    {
        return Inertia::render('Chat/Edit');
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