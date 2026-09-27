<?php

/**
 * This is NOT a standalone file — it shows the two lines to add to the
 * `withMiddleware()` block that `laravel new` already generates in
 * bootstrap/app.php. PayWay's callback is a plain server-to-server POST
 * with no Laravel session, so it cannot carry a CSRF token; every other
 * route in this app keeps CSRF protection as normal.
 *
 * bootstrap/app.php should end up looking like:
 */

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
        $middleware->validateCsrfTokens(except: [
            'pay/callback',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
