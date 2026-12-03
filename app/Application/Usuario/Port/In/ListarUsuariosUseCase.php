<?php

namespace App\Application\Usuario\Port\In;

use App\Application\Usuario\Query\ListarUsuariosQuery;
use App\Application\Usuario\Response\UsuarioResponse;

interface ListarUsuariosUseCase
{
    /** @return UsuarioResponse[] */
    public function listar(ListarUsuariosQuery $consulta): array;
}
