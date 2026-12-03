<?php

namespace App\Application\Usuario\Command;

/** Actualización parcial: los campos null no se modifican. */
final readonly class ActualizarUsuarioCommand
{
    public function __construct(
        public string $id,
        public ?string $nombre = null,
        public ?string $clave = null,
        public ?string $rol = null,
    ) {
    }
}
