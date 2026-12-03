<?php

namespace App\Adapters\Out\Security;

use App\Domain\Shared\Port\Out\PasswordHasher;

/** Las claves se guardan como hash bcrypt; nunca en texto plano. */
final class BcryptPasswordHasher implements PasswordHasher
{
    public function hash(string $claveEnClaro): string
    {
        return password_hash($claveEnClaro, PASSWORD_BCRYPT);
    }

    public function verificar(string $claveEnClaro, string $hash): bool
    {
        return password_verify($claveEnClaro, $hash);
    }
}
