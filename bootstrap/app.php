<?php

use App\EntryPoints\Rest\V1\Exception\ApiExceptionHandler;
use App\EntryPoints\Rest\V1\Middleware\ForceJsonResponse;
use App\EntryPoints\Rest\V1\Middleware\JwtAuthenticate;
use App\EntryPoints\Rest\V1\Middleware\RequireRole;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withCommands([__DIR__ . '/../app/EntryPoints/Cli'])
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*'); // Render termina HTTPS en su proxy
        $middleware->api(prepend: [ForceJsonResponse::class]);
        $middleware->alias([
            'jwt' => JwtAuthenticate::class,
            'role' => RequireRole::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->shouldRenderJsonWhen(fn (Request $request) => $request->is('api/*'));
        $exceptions->render(fn (Throwable $e) => ApiExceptionHandler::render($e));
    })
    ->create();
