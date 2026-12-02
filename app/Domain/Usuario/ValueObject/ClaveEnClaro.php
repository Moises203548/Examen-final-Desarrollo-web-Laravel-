<?php

namespace App\Domain\Usuario\ValueObject;

use App\Domain\Shared\Exception\ValidacionDominioException;
use App\Domain\Usuario\Constants\UsuarioConstants;

/** Clave sin hashear. Solo vive el tiempo necesario para validarla y pasarla al PasswordHasher. */
final class ClaveEnClaro
{
    private function __construct(private readonly string $valor)
    {
    }

    public static function de(string $valor): self
    {
        $largo = strlen($valor);

        if ($largo < UsuarioConstants::CLAVE_MIN || $largo > UsuarioConstants::CLAVE_MAX) {
            throw new ValidacionDominioException(sprintf(
                'La clave debe tener entre %d y %d caracteres.',
                UsuarioConstants::CLAVE_MIN,
                UsuarioConstants::CLAVE_MAX
            ));
        }

        return new self($valor);
    }

    public function valor(): string
    {
        return $this->valor;
    }
}
