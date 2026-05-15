<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

// In production the app lives inside a 'laravel-app/' subdirectory; the web
// root one level up acts as the public directory (Vite build, .htaccess, etc).
$isProductionStructure = basename(dirname(__DIR__)) === 'laravel-app';
$publicPath = $isProductionStructure
    ? dirname(__DIR__, 2)                   // production: web root
    : dirname(__DIR__) . DIRECTORY_SEPARATOR . 'public'; // local: standard

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->validateCsrfTokens(except: [
            'api/pesapal/callback',
        ]);
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

$app->usePublicPath($publicPath);

return $app;
