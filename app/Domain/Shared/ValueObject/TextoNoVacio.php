<?php

namespace App\Domain\Shared\ValueObject;

use App\Domain\Shared\Exception\ValidacionDominioException;

final class TextoNoVacio
{
    private function __construct(private readonly string $valor)
    {
    }

    public static function de(string $valor, string $campo, int $max): self
    {
        $limpio = trim($valor);

        if ($limpio === '') {
            throw new ValidacionDominioException("El campo '{$campo}' es obligatorio.");
        }
        if (mb_strlen($limpio) > $max) {
            throw new ValidacionDominioException("El campo '{$campo}' no puede superar {$max} caracteres.");
        }

        return new self($limpio);
    }

    public function valor(): string
    {
        return $this->valor;
    }
}
