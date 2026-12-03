<?php

namespace App\Application\Cancion\Query;

final readonly class ObtenerCancionQuery
{
    public function __construct(public string $id)
    {
    }
}
