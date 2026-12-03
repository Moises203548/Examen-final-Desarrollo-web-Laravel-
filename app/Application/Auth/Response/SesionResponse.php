<?php

namespace App\Application\Auth\Response;

/** Quién hace la petición (resultado de validar el JWT). */
final readonly class SesionResponse
{
    public function __construct(public string $usuarioId, public string $nombre, public string $rol)
    {
    }
}
