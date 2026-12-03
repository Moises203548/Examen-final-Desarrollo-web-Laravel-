<?php

namespace App\Application\Auth\Command;

final readonly class LoginCommand
{
    public function __construct(public string $nombre, public string $clave)
    {
    }
}
