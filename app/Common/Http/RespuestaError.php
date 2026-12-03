<?php

namespace App\Common\Http;

/** Formato único de error de la API. */
final class RespuestaError
{
    /** @return array{status: int, error: string, message: string} */
    public static function crear(int $status, string $mensaje): array
    {
        return [
            'status' => $status,
            'error' => match ($status) {
                401 => 'No autenticado',
                403 => 'Acceso denegado',
                404 => 'No encontrado',
                409 => 'Conflicto',
                422 => 'Datos inválidos',
                default => 'Error',
            },
            'message' => $mensaje,
        ];
    }
}
