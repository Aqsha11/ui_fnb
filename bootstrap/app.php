<?php

use App\Http\Middleware\EnsureEmailIsVerified;
use App\Http\Middleware\EnsureSuperAdmin;
use App\Http\Middleware\EnsureUserIsActive;
use App\Http\Middleware\ShareSsoSession;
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
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [ShareSsoSession::class, EnsureUserIsActive::class, EnsureEmailIsVerified::class]);
        // Dibaca aplikasi Pabalu lain di subdomain: tidak dienkripsi (isinya hanya id akun, lihat ShareSsoSession).
        $middleware->encryptCookies(except: [ShareSsoSession::COOKIE]);
        $middleware->alias(['super-admin' => EnsureSuperAdmin::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
