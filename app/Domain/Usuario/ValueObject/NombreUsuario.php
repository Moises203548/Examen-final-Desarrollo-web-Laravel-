<?php

namespace App\Domain\Usuario\ValueObject;

use App\Domain\Shared\Exception\ValidacionDominioException;
use App\Domain\Usuario\Constants\UsuarioConstants;

final class NombreUsuario
{
    private function __construct(private readonly string $valor)
    {
    }

    public static function de(string $valor): self
    {
        $limpio = trim($valor);
        $largo = mb_strlen($limpio);

        if ($largo < UsuarioConstants::NOMBRE_MIN || $largo > UsuarioConstants::NOMBRE_MAX) {
            throw new ValidacionDominioException(sprintf(
                'El nombre de usuario debe tener entre %d y %d caracteres.',
                UsuarioConstants::NOMBRE_MIN,
                UsuarioConstants::NOMBRE_MAX
            ));
        }
        if (!preg_match(UsuarioConstants::NOMBRE_PATRON, $limpio)) {
            throw new ValidacionDominioException('El nombre de usuario solo admite letras, números, punto, guion y guion bajo.');
        }

        return new self($limpio);
    }

    public function valor(): string
    {
        return $this->valor;
    }

    public function equals(self $otro): bool
    {
        return strtolower($this->valor) === strtolower($otro->valor);
    }
}
