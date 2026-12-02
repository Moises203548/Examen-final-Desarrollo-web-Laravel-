<?php

namespace App\Domain\Auth\Model;

final readonly class TokenEmitido
{
    public function __construct(public string $valor, public int $expiraEnSegundos)
    {
    }
}
