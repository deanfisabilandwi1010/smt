<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'erp.header.validate' => \App\Http\Middlewares\ValidationERPToken::class,
        ]);

        // ERP consumes these routes server-to-server via signed headers,
        // so browser-oriented CSRF protection would incorrectly block them.
        $middleware->validateCsrfTokens(except: [
            'erp/e-arsip',
            'erp/e-arsip/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
