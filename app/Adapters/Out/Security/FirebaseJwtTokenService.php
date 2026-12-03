<?php

namespace App\Adapters\Out\Security;

use App\Domain\Auth\Exception\TokenInvalidoException;
use App\Domain\Auth\Model\TokenEmitido;
use App\Domain\Auth\Port\Out\TokenService;
use App\Domain\Shared\Exception\ValidacionDominioException;
use App\Domain\Usuario\Model\Usuario;
use App\Domain\Usuario\ValueObject\UsuarioId;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

/** Adaptador de salida: JWT firmado con HS256 usando la librería firebase/php-jwt. */
final class FirebaseJwtTokenService implements TokenService
{
    private const ALGORITMO = 'HS256';

    public function __construct(
        private readonly string $secreto,
        private readonly int $ttlSegundos,
        private readonly string $emisor,
    ) {
    }

    public function generar(Usuario $usuario): TokenEmitido
    {
        $ahora = time();
        $payload = [
            'iss' => $this->emisor,
            'sub' => $usuario->id()->valor(),
            'iat' => $ahora,
            'exp' => $ahora + $this->ttlSegundos,
            'nombre' => $usuario->nombre()->valor(),
            'rol' => $usuario->rol()->value,
        ];

        return new TokenEmitido(JWT::encode($payload, $this->secreto, self::ALGORITMO), $this->ttlSegundos);
    }

    public function validar(string $token): UsuarioId
    {
        try {
            $datos = JWT::decode($token, new Key($this->secreto, self::ALGORITMO));
        } catch (ExpiredException) {
            throw new TokenInvalidoException('El token ha expirado. Inicia sesión de nuevo.');
        } catch (\Throwable) {
            throw new TokenInvalidoException('Token inválido.');
        }

        if (($datos->iss ?? null) !== $this->emisor || empty($datos->sub)) {
            throw new TokenInvalidoException('Token inválido.');
        }

        try {
            return UsuarioId::de((string) $datos->sub);
        } catch (ValidacionDominioException) {
            throw new TokenInvalidoException('Token inválido.');
        }
    }
}
