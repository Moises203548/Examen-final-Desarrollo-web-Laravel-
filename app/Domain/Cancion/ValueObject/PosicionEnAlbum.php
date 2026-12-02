<?php

namespace App\Domain\Cancion\ValueObject;

use App\Domain\Cancion\Constants\CancionConstants;
use App\Domain\Shared\Exception\ValidacionDominioException;

final class PosicionEnAlbum
{
    private function __construct(private readonly int $valor)
    {
    }

    public static function de(int $valor): self
    {
        if ($valor < CancionConstants::POSICION_MIN || $valor > CancionConstants::POSICION_MAX) {
            throw new ValidacionDominioException(sprintf(
                'La posición en el álbum debe estar entre %d y %d.',
                CancionConstants::POSICION_MIN,
                CancionConstants::POSICION_MAX
            ));
        }

        return new self($valor);
    }

    public function valor(): int
    {
        return $this->valor;
    }
}
