<?php

namespace App\Domain\Cancion\Exception;

use App\Domain\Shared\Exception\ConflictoException;

final class PosicionEnAlbumOcupadaException extends ConflictoException
{
    public static function en(string $album, int $posicion): self
    {
        return new self("El álbum '{$album}' ya tiene una canción en la posición {$posicion}.");
    }
}
