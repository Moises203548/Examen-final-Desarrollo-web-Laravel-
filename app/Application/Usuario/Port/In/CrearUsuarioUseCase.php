<?php

namespace App\Application\Usuario\Port\In;

use App\Application\Usuario\Command\CrearUsuarioCommand;
use App\Application\Usuario\Response\UsuarioResponse;

interface CrearUsuarioUseCase
{
    public function crear(CrearUsuarioCommand $comando): UsuarioResponse;
}
