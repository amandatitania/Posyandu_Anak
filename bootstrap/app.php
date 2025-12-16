<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        /**
         * ---------------------------------------------------------
         * Middleware Alias Custom
         * ---------------------------------------------------------
         * Kita mendaftarkan RoleMiddleware buatan sendiri
         * agar dapat digunakan di route seperti:
         *    ->middleware(['auth', 'role:admin'])
         * ---------------------------------------------------------
         */
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Di sini bisa kamu tambahkan custom handler jika nanti dibutuhkan
    })
    ->create();
