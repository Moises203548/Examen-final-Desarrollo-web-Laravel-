<?php

namespace App\EntryPoints\Rest\V1\Exception;

use App\Common\Http\RespuestaError;
use App\Domain\Shared\Exception\AccesoDenegadoException;
use App\Domain\Shared\Exception\ConflictoException;
use App\Domain\Shared\Exception\NoAutenticadoException;
use App\Domain\Shared\Exception\RecursoNoEncontradoException;
use App\Domain\Shared\Exception\ValidacionDominioException;
use Illuminate\Http\JsonResponse;
use Throwable;

/** Traduce las excepciones del dominio a códigos HTTP. El dominio no sabe nada de HTTP. */
final class ApiExceptionHandler
{
    public static function render(Throwable $e): ?JsonResponse
    {
        $status = match (true) {
            $e instanceof NoAutenticadoException => 401,
            $e instanceof AccesoDenegadoException => 403,
            $e instanceof RecursoNoEncontradoException => 404,
            $e instanceof ConflictoException => 409,
            $e instanceof ValidacionDominioException => 422,
            default => null,
        };

        if ($status === null) {
            return null; // el resto (validación de Laravel, 404 de ruta, 500...) lo maneja el framework
        }

        return response()->json(
            RespuestaError::crear($status, $e->getMessage()),
            $status,
            $status === 401 ? ['WWW-Authenticate' => 'Bearer'] : [],
        );
    }
}
