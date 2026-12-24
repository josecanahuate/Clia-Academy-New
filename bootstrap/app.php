<?php

use App\Http\Middleware\CabecerasSeguridad;
use App\Http\Middleware\EnsurePasswordCambiada;
use App\Http\Middleware\EnsureUsuarioActivo;
use App\Http\Middleware\RespuestaFormulario;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->redirectGuestsTo('/');
        $middleware->authenticateSessions();
        $middleware->appendToGroup('web', [RespuestaFormulario::class, CabecerasSeguridad::class]);
        $middleware->redirectUsersTo('/dashboard');

        $middleware->alias([
            'activo' => EnsureUsuarioActivo::class,
            'password.changed' => EnsurePasswordCambiada::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
