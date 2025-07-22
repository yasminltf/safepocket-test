<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class PageController extends Controller
{
    public function agreement()
    {
        return Inertia::render('Agreement/Index');
    }

    public function privacy()
    {
        return Inertia::render('Privacy/Index');
    }

    public function accountDeletionInstructions()
    {
        return Inertia::render('AccountDeletionInstructions/Index');
    }
} 