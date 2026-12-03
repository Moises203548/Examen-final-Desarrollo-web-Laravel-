<?php

namespace App\Application\Usuario\Command;

final readonly class EliminarUsuarioCommand
{
    public function __construct(public string $id, public string $solicitanteId)
    {
    }
}
