<?php

namespace App\Application\Usuario\Response;

/** Nunca incluye la clave ni su hash. */
final readonly class UsuarioResponse
{
    public function __construct(public string $id, public string $nombre, public string $rol)
    {
    }
}
