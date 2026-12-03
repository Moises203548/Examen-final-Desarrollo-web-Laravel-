<?php

namespace App\Application\Cancion\Port\In;

use App\Application\Cancion\Command\CrearCancionCommand;
use App\Application\Cancion\Response\CancionResponse;

interface CrearCancionUseCase
{
    public function crear(CrearCancionCommand $comando): CancionResponse;
}
