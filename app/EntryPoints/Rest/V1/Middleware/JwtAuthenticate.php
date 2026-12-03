<?php

namespace App\EntryPoints\Rest\V1\Middleware;

use App\Application\Auth\Port\In\ValidarTokenUseCase;
use App\Domain\Shared\Exception\NoAutenticadoException;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * AQUÍ SE VALIDA EL JWT. Lee "Authorization: Bearer <token>", lo valida con el caso de uso
 * ValidarTokenUseCase y deja la sesión (id, nombre, rol) en la petición.
 */
final class JwtAuthenticate
{
    public const ATRIBUTO_SESION = 'sesion';

    public function __construct(private readonly ValidarTokenUseCase $validarToken)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (!preg_match('/^Bearer\s+(\S+)$/i', (string) $request->header('Authorization', ''), $m)) {
            throw new NoAutenticadoException('Falta el encabezado Authorization: Bearer <token>.');
        }

        $request->attributes->set(self::ATRIBUTO_SESION, $this->validarToken->validar($m[1]));

        return $next($request);
    }
}
