<?php

namespace App\Application\Cancion\Command;

final readonly class EliminarCancionCommand
{
    public function __construct(public string $id)
    {
    }
}
