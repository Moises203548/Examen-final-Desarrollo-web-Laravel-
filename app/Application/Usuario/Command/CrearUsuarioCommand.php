<?php

namespace App\Application\Usuario\Command;

final readonly class CrearUsuarioCommand
{
    public function __construct(public string $nombre, public string $clave, public string $rol)
    {
    }
}
