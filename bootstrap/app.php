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
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([                                                                    // ← AGREGADO
            'autenticado'  => \App\Http\Middleware\Autenticado::class,  // ← AGREGADO
            'solo.admin'   => \App\Http\Middleware\SoloAdmin::class,    // ← AGREGADO
            'solo.usuario' => \App\Http\Middleware\SoloUsuario::class,  // ← AGREGADO
        ]);                                                                                    // ← AGREGADO
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();