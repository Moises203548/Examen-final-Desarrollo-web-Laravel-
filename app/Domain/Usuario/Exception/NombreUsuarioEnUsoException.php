<?php

namespace App\Domain\Usuario\Exception;

use App\Domain\Shared\Exception\ConflictoException;

final class NombreUsuarioEnUsoException extends ConflictoException
{
    public static function conNombre(string $nombre): self
    {
        return new self("El nombre de usuario '{$nombre}' ya está en uso.");
    }
}
