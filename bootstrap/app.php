<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Alias middleware route
        $middleware->alias([
            'admin'      => \App\Http\Middleware\AdminOnly::class,
            'superadmin' => \App\Http\Middleware\SuperadminOnly::class,
        ]);
    })
    ->withExceptions(function ($exceptions) {
        //
    })->create();
