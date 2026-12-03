<?php

namespace App\Application\Usuario\Query;

final readonly class ObtenerUsuarioQuery
{
    public function __construct(public string $id)
    {
    }
}
