<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    protected $middleware = [
        // middleware global (optional)
    ];

    protected $middlewareGroups = [
        'web' => [  
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            // Tambahkan lainnya jika perlu
        ],
    ];

    protected $routeMiddleware = [
        // middleware bawaan Laravel...
        'auth' => \App\Http\Middleware\Authenticate::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class, 
        'AuthLogin' => \App\Http\Middleware\AuthLogin::class,
    ];
}
