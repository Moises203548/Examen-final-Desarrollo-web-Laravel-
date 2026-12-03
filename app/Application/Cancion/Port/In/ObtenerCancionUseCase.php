<?php

namespace App\Application\Cancion\Port\In;

use App\Application\Cancion\Query\ObtenerCancionQuery;
use App\Application\Cancion\Response\CancionResponse;

interface ObtenerCancionUseCase
{
    public function obtener(ObtenerCancionQuery $consulta): CancionResponse;
}
