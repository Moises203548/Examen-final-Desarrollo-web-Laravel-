<?php

namespace App\Application\Auth\Response;

use App\Application\Usuario\Response\UsuarioResponse;

final readonly class TokenResponse
{
    public function __construct(
        public string $accessToken,
        public string $tokenType,
        public int $expiresIn,
        public UsuarioResponse $usuario,
    ) {
    }
}
