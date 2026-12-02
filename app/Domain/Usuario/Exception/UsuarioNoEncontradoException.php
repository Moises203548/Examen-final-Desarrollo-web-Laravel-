<?php

namespace App\Domain\Usuario\Exception;

use App\Domain\Shared\Exception\RecursoNoEncontradoException;

final class UsuarioNoEncontradoException extends RecursoNoEncontradoException
{
    public static function conId(string $id): self
    {
        return new self("No existe un usuario con id {$id}.");
    }
}
