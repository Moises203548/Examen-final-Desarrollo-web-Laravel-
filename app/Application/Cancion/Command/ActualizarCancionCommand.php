<?php

namespace App\Application\Cancion\Command;

/** Reemplazo completo de los datos de la canción identificada por $id. */
final readonly class ActualizarCancionCommand
{
    public function __construct(public string $id, public CrearCancionCommand $datos)
    {
    }
}
