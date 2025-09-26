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
        //
    })->create();
