<?php

namespace App\Domain\Cancion\ValueObject;

use App\Domain\Cancion\Constants\CancionConstants;
use App\Domain\Shared\Exception\ValidacionDominioException;

final class FechaLanzamiento
{
    private function __construct(private readonly \DateTimeImmutable $fecha)
    {
    }

    public static function de(string $texto): self
    {
        $fecha = \DateTimeImmutable::createFromFormat('!' . CancionConstants::FORMATO_FECHA, $texto);
        $errores = \DateTimeImmutable::getLastErrors();

        if ($fecha === false || ($errores !== false && ($errores['warning_count'] > 0 || $errores['error_count'] > 0))) {
            throw new ValidacionDominioException('La fecha de lanzamiento debe tener el formato AAAA-MM-DD.');
        }
        if ($fecha > new \DateTimeImmutable('today')) {
            throw new ValidacionDominioException('La fecha de lanzamiento no puede ser futura.');
        }

        return new self($fecha);
    }

    public function formato(): string
    {
        return $this->fecha->format(CancionConstants::FORMATO_FECHA);
    }
}
