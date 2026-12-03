<?php

namespace App\Domain\Cancion\ValueObject;

use App\Domain\Cancion\Constants\CancionConstants;
use App\Domain\Shared\Exception\ValidacionDominioException;

/** Duración de la canción en segundos. */
final class Duracion
{
    private function __construct(private readonly int $segundos)
    {
    }

    public static function enSegundos(int $segundos): self
    {
        if ($segundos < CancionConstants::DURACION_MIN_SEGUNDOS || $segundos > CancionConstants::DURACION_MAX_SEGUNDOS) {
            throw new ValidacionDominioException(sprintf(
                'La duración debe estar entre %d y %d segundos.',
                CancionConstants::DURACION_MIN_SEGUNDOS,
                CancionConstants::DURACION_MAX_SEGUNDOS
            ));
        }

        return new self($segundos);
    }

    public function segundos(): int
    {
        return $this->segundos;
    }
}
