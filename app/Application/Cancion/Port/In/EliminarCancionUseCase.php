<?php

namespace App\Application\Cancion\Port\In;

use App\Application\Cancion\Command\EliminarCancionCommand;

interface EliminarCancionUseCase
{
    public function eliminar(EliminarCancionCommand $comando): void;
}
