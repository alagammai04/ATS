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
    // All middleware configuration should go into this single block.
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
    'admin' => \App\Http\Middleware\IsAdmin::class,
    'prevent-back-history' => \App\Http\Middleware\PreventBackHistory::class,
    'permission' => \App\Http\Middleware\CheckPermission::class,
     'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
        
        // Add any other middleware aliases or configurations here in the future
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();