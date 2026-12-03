<?php

namespace App\EntryPoints\Rest\V1\Middleware;

use App\Application\Auth\Response\SesionResponse;
use App\Domain\Shared\Exception\AccesoDenegadoException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** AQUÍ SE APLICAN LOS PERMISOS POR ROL. Uso en rutas: ->middleware('role:ADMIN'). */
final class RequireRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        /** @var SesionResponse|null $sesion */
        $sesion = $request->attributes->get(JwtAuthenticate::ATRIBUTO_SESION);

        if ($sesion === null || !in_array($sesion->rol, array_map('strtoupper', $roles), true)) {
            throw new AccesoDenegadoException('No tienes permisos para realizar esta operación.');
        }

        return $next($request);
    }
}
