<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->web(append: [
            \App\Http\Middleware\GeoBlockingMiddleware::class,
            \App\Http\Middleware\HandleInertiaRequests::class,
            \Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets::class,
            \App\Http\Middleware\SetLocale::class,
            \App\Http\Middleware\AddNotificationCount::class,
            \App\Http\Middleware\CaptureIntendedUrl::class,
            \App\Http\Middleware\CheckDeviceStatus::class,
            \App\Http\Middleware\SuspendedUserMiddleware::class,
        ]);

        // Register custom middleware aliases
        $middleware->alias([
            'verification.level' => \App\Http\Middleware\CheckVerificationLevel::class,
            'terms.accepted' => \App\Http\Middleware\CheckTermsAccepted::class,
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'suspended' => \App\Http\Middleware\SuspendedUserMiddleware::class,
        ]);

        $middleware->trustProxies(at: '172.19.0.0/16');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Handle 419 Page Expired (CSRF token mismatch)
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) {
            // Don't interfere with Filament admin panel routes
            if ($request->is('admin*') || $request->is('filament*')) {
                return null;
            }

            if ($request->expectsJson() || $request->header('X-Inertia')) {
                return \Inertia\Inertia::render('Errors/419')
                    ->toResponse($request)
                    ->setStatusCode(419);
            }

            return response()->view('errors.419', [], 419);
        });

        // Handle 404 Not Found
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e, \Illuminate\Http\Request $request) {
            // Don't interfere with Filament admin panel routes
            if ($request->is('admin*') || $request->is('filament*')) {
                return null;
            }

            if ($request->expectsJson() || $request->header('X-Inertia')) {
                return \Inertia\Inertia::render('Errors/404')
                    ->toResponse($request)
                    ->setStatusCode(404);
            }

            return response()->view('errors.404', [], 404);
        });

        // Handle 403 Forbidden
        $exceptions->render(function (\Illuminate\Auth\Access\AuthorizationException $e, \Illuminate\Http\Request $request) {
            // Don't interfere with Filament admin panel routes
            if ($request->is('admin*') || $request->is('filament*')) {
                return null;
            }

            if ($request->expectsJson() || $request->header('X-Inertia')) {
                return \Inertia\Inertia::render('Errors/403')
                    ->toResponse($request)
                    ->setStatusCode(403);
            }

            return response()->view('errors.403', [], 403);
        });

        // Handle 500 Server Error - only for actual HTTP exceptions with 500 status
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, \Illuminate\Http\Request $request) {
            // Don't interfere with Filament admin panel routes
            if ($request->is('admin*') || $request->is('filament*')) {
                return null;
            }

            // Only handle actual 500 status code errors
            if ($e->getStatusCode() === 500) {
                if ($request->expectsJson() || $request->header('X-Inertia')) {
                    return \Inertia\Inertia::render('Errors/500')
                        ->toResponse($request)
                        ->setStatusCode(500);
                }

                return response()->view('errors.500', [], 500);
            }

            return null;
        });
    })->create();
