
<?php

// use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
// WAJIB TAMBAHKAN DUA BARIS IMPORT DI BAWAH INI
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpFoundation\Response;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
        // TANGKAP ERROR CSRF TOKEN MISMATCH DI SINI
        $exceptions->respond(function (Response $response, Throwable $exception) {
            if ($response->getStatusCode() === 419 || $exception instanceof TokenMismatchException) {
                return redirect()->route('login')->with('error', 'Sesi Anda telah berakhir, silakan login kembali.');
            }
            return $response;
        });
    })->create();
