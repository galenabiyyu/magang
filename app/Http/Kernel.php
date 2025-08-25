<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    // ... (biarkan default)

    protected $routeMiddleware = [
        // bawaan laravel...
        'auth' => \App\Http\Middleware\Authenticate::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        // daftarkan middleware role
        'role' => \App\Http\Middleware\RoleMiddleware::class,
    ];
}
