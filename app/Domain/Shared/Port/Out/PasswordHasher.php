<?php

namespace App\Domain\Shared\Port\Out;

/** Puerto de salida: el dominio pide hashear/verificar claves sin saber con qué algoritmo. */
interface PasswordHasher
{
    public function hash(string $claveEnClaro): string;

    public function verificar(string $claveEnClaro, string $hash): bool;
}
