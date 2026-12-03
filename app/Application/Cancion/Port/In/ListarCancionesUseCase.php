<?php

namespace App\Application\Cancion\Port\In;

use App\Application\Cancion\Query\ListarCancionesQuery;
use App\Application\Cancion\Response\CancionResponse;

interface ListarCancionesUseCase
{
    /** @return CancionResponse[] */
    public function listar(ListarCancionesQuery $consulta): array;
}
