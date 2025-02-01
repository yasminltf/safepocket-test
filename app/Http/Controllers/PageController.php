<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

class PageController extends Controller
{
    public function agreement()
    {
        return Inertia::render('Agreement');
    }

    public function privacy()
    {
        return Inertia::render('Privacy');
    }
} 