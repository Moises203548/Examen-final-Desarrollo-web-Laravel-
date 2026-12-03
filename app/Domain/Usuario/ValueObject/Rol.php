<?php

namespace App\Domain\Usuario\ValueObject;

use App\Domain\Shared\Exception\ValidacionDominioException;

enum Rol: string
{
    case ADMIN = 'ADMIN';
    case USER = 'USER';

    public static function desde(string $valor): self
    {
        $rol = self::tryFrom(strtoupper(trim($valor)));

        if ($rol === null) {
            throw new ValidacionDominioException('Rol inválido. Valores permitidos: ADMIN, USER.');
        }

        return $rol;
    }

    public function esAdmin(): bool
    {
        return $this === self::ADMIN;
    }
}
