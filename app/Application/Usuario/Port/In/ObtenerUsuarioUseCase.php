<?php

namespace App\Application\Usuario\Port\In;

use App\Application\Usuario\Query\ObtenerUsuarioQuery;
use App\Application\Usuario\Response\UsuarioResponse;

interface ObtenerUsuarioUseCase
{
    public function obtener(ObtenerUsuarioQuery $consulta): UsuarioResponse;
}
