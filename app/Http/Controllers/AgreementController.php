<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;

class AgreementController extends Controller
{
    public function index()
    {
        return Inertia::render('Agreement/Index');
    }
} 