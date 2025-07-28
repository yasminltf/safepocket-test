<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use App\Services\DeviceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
            'intended' => session('url.intended'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request, DeviceService $deviceService): RedirectResponse
    {
        if(
            !User::where('email', $request->email)->exists()
        ) {
            return back()->withErrors([
                'email' => 'Email is not registered.',
            ]);
        }

        if(
            $foundUser = User::where('email', $request->email)->first()
        ) {
            if (!\Hash::check($request->password, $foundUser->password)) {
                return back()->withErrors([
                    'password' => 'Password is incorrect. Please try again.',
                ]);
            }
        }

        $request->authenticate();

        // Store old session ID before regeneration
        $oldSessionId = $request->session()->getId();
        
        $request->session()->regenerate();

        // Track user device after successful login
        $deviceService->trackUserDevice(Auth::user(), $request);

        if (session()->has('saved_form_data')) 
        {
            return redirect()->route('transaction.create')
                            ->with('form_data', session()->pull('saved_form_data'));
        }

        return redirect()->intended(RouteServiceProvider::HOME);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return Inertia::location(route('login'));
    }
}
