<?php

namespace App\Domain\Shared\ValueObject;

use App\Domain\Shared\Exception\ValidacionDominioException;

/** Identificador UUID v4 generado en el dominio (sin depender del framework ni de la base de datos). */
abstract class Identificador
{
    final protected function __construct(private readonly string $valor)
    {
    }

    public static function generar(): static
    {
        $b = random_bytes(16);
        $b[6] = chr((ord($b[6]) & 0x0f) | 0x40);
        $b[8] = chr((ord($b[8]) & 0x3f) | 0x80);

        return new static(vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($b), 4)));
    }

    public static function de(string $valor): static
    {
        if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[1-5][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i', $valor)) {
            throw new ValidacionDominioException('El identificador no tiene un formato UUID válido.');
        }

        return new static(strtolower($valor));
    }

    public function valor(): string
    {
        return $this->valor;
    }

    public function equals(self $otro): bool
    {
        return $otro instanceof static && $otro->valor === $this->valor;
    }
}
