<?php

namespace App\Application\Cancion\Port\In;

use App\Application\Cancion\Command\ActualizarCancionCommand;
use App\Application\Cancion\Response\CancionResponse;

interface ActualizarCancionUseCase
{
    public function actualizar(ActualizarCancionCommand $comando): CancionResponse;
}
