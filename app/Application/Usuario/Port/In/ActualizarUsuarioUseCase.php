<?php

namespace App\Application\Usuario\Port\In;

use App\Application\Usuario\Command\ActualizarUsuarioCommand;
use App\Application\Usuario\Response\UsuarioResponse;

interface ActualizarUsuarioUseCase
{
    public function actualizar(ActualizarUsuarioCommand $comando): UsuarioResponse;
}
