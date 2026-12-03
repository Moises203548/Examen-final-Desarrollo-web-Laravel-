<?php

namespace App\Domain\Cancion\Exception;

use App\Domain\Shared\Exception\RecursoNoEncontradoException;

final class CancionNoEncontradaException extends RecursoNoEncontradoException
{
    public static function conId(string $id): self
    {
        return new self("No existe una canción con id {$id}.");
    }
}
