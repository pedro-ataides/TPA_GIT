<?php

use App\Http\Middleware\Authenticate;
use App\Http\Middleware\RedirectIfAuthenticated; // <-- Adicionado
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
        $middleware->alias([
            'auth'  => Authenticate::class, // <-- O Laravel já gerencia o 'auth' nativo, mas mantemos o seu customizado para redirecionar pro 'login.create'
            'guest' => RedirectIfAuthenticated::class, // <-- Registra o guest
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();