<?php

// File: bootstrap/app.php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\CheckRole; // Import middleware Anda

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Daftarkan middleware Anda di sini
        // 'role' adalah alias yang akan Anda gunakan di routes/web.php
        $middleware->alias([
            'role' => CheckRole::class,
        ]);

        // Anda juga bisa menambahkan middleware ke grup middleware web atau api jika diperlukan
        // Misalnya, jika Anda ingin semua rute web secara default melewati middleware ini:
        // $middleware->web(append: [
        //     \App\Http\Middleware\CheckRole::class,
        // ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
