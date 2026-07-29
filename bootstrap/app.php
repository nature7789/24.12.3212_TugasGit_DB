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
        // Alias Middleware
        $middleware->alias([
            'admin'    => \App\Http\Middleware\AdminMiddleware::class,
            'organizer' => \App\Http\Middleware\OrganizerMiddleware::class,
        ]);

        // Pengecualian CSRF Token
        $middleware->validateCsrfTokens(except: [
            '/midtrans/callback', // Webhook Midtrans
            '/checkin/validate',  // Route validasi QR Scanner (Fitur UAS)
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();