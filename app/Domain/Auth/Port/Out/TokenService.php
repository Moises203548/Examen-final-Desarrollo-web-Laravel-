<?php

namespace App\Domain\Auth\Port\Out;

use App\Domain\Auth\Model\TokenEmitido;
use App\Domain\Usuario\Model\Usuario;
use App\Domain\Usuario\ValueObject\UsuarioId;

/** Puerto de salida: emitir y validar JWT. La librería concreta vive en un adaptador. */
interface TokenService
{
    public function generar(Usuario $usuario): TokenEmitido;

    /** @throws \App\Domain\Auth\Exception\TokenInvalidoException si el token es inválido o expiró */
    public function validar(string $token): UsuarioId;
}
